@props(['outlets' => collect(), 'services' => null, 'isModal' => false, 'id' => 'order-form-' . uniqid()])

@php
    $availableOutlets = $outlets instanceof \Illuminate\Support\Collection ? $outlets : collect($outlets);
    if ($availableOutlets->isEmpty()) {
        $availableOutlets = \App\Models\Outlet::active()->orderBy('id')->get();
    }
    $defaultOutletId = $availableOutlets->first()?->id ?? 1;
    $availableServices = $services !== null
        ? collect($services)
        : \App\Models\Service::with(['category', 'prices'])->active()->orderBy('id')->get();

    $serviceList = $availableServices->map(function ($service) {
        $categoryName = $service->category?->name ?? '';
        $categorySlug = $service->category?->slug ?? '';
        $unit = $service->unit ?: 'kg';
        $combined = strtolower($service->name . ' ' . $categoryName . ' ' . $categorySlug . ' ' . $unit);
        $isKiloan = strtolower($unit) === 'kg' || str_contains($combined, 'kiloan') || str_contains($combined, 'daily');

        $pricesMap = [];
        foreach ($service->prices as $price) {
            $pricesMap[$price->speed_type] = [
                'price' => (float) $price->price,
                'duration' => $price->estimated_duration,
            ];
        }

        return [
            'id' => (int) $service->id,
            'name' => $service->name,
            'unit' => $unit,
            'category_name' => $categoryName,
            'category_slug' => $categorySlug,
            'type' => $isKiloan ? 'kiloan' : 'satuan',
            'prices' => $pricesMap,
        ];
    })->values();

    $defaultKiloanService = $serviceList->firstWhere('type', 'kiloan');
    $defaultSatuanService = $serviceList->firstWhere('type', 'satuan');
    $initialTab = $defaultKiloanService ? 'kiloan' : ($defaultSatuanService ? 'satuan' : 'kiloan');
    $initialServiceId = $defaultKiloanService['id'] ?? ($defaultSatuanService['id'] ?? ($serviceList->first()['id'] ?? ''));
@endphp

<div id="{{ $id }}"
     x-data="{
        isModal: {{ Js::from((bool) $isModal) }},
        step: 1,
        outletId: '',
        outlets: {{ Js::from($availableOutlets->map(fn($o) => [
            'id' => (string) $o->id,
            'name' => $o->name,
            'whatsapp' => $o->formatted_whatsapp,
            'address' => $o->address
        ])->values()) }},
        services: {{ Js::from($serviceList) }},
        speedOptions: [
            { key: 'reguler', label: 'Reguler (3 Hari)' },
            { key: 'one_day', label: 'One Day (24 Jam)' },
            { key: 'express', label: 'Express (6 Jam)' },
            { key: 'kilat', label: 'Quick (3 Jam)' }
        ],
        cart: [],
        // Service selector state
        activeTab: {{ Js::from($initialTab) }},
        selectedServiceId: {{ Js::from((string) $initialServiceId) }},
        selectedSpeed: 'Reguler (3 Hari)',
        selectedQty: 1,
        selectedProcess: 'Gabung',

        otherItems: '',
        completionAction: 'Langsung Kirim',
        notes: '',

        // Identity
        customerName: '',
        pickupAddress: '',
        customerWhatsapp: '',
        pickupTime: '',

        // Step 3 & Modal state
        agreedTerms: false,
        isSubmitting: false,
        orderSuccess: false,
        createdOrderCode: '',
        showCloseConfirm: false,
        validationError: '',

        // Helpers
        get selectedOutlet() {
            return this.outlets.find(o => String(o.id) === String(this.outletId)) || this.outlets[0] || {};
        },

        get filteredServices() {
            const list = this.services.filter(s => s.type === this.activeTab);
            return list.length > 0 ? list : this.services;
        },

        get selectedService() {
            return this.services.find(s => String(s.id) === String(this.selectedServiceId))
                || this.filteredServices[0]
                || this.services[0]
                || null;
        },

        normalizeSpeed(rawSpeed) {
            const s = String(rawSpeed || 'reguler').toLowerCase();
            if (s.includes('quick') || s.includes('kilat')) return 'kilat';
            if (s.includes('express')) return 'express';
            if (s.includes('one')) return 'one_day';
            return 'reguler';
        },

        getServicePrice(service, speedKey) {
            if (!service || !service.prices) return 0;
            const entry = service.prices[speedKey]
                || service.prices.reguler
                || Object.values(service.prices)[0];
            return entry ? Number(entry.price || 0) : 0;
        },

        get currentUnitPrice() {
            const speedKey = this.normalizeSpeed(this.selectedSpeed);
            return this.getServicePrice(this.selectedService, speedKey);
        },

        get cartTotal() {
            return this.cart.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
        },

        get hasKiloanInCart() {
            return this.cart.some(item => item.type === 'kiloan');
        },

        get satuanCartTotal() {
            return this.cart
                .filter(item => item.type !== 'kiloan')
                .reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
        },

        formatRupiah(amount) {
            const num = Math.round(Number(amount || 0));
            return 'Rp ' + num.toLocaleString('id-ID');
        },

        speedOptionText(opt) {
            const service = this.selectedService;
            if (!service) return opt.label;
            const price = this.getServicePrice(service, opt.key);
            if (price > 0) {
                return opt.label + ' — ' + this.formatRupiah(price) + '/' + (service.unit || 'kg');
            }
            return opt.label;
        },

        switchTab(tab) {
            this.activeTab = tab;
            const first = this.filteredServices[0];
            if (first) {
                this.$nextTick(() => {
                    this.selectedServiceId = String(first.id);
                });
            }
        },

        findServiceByDetail(detail) {
            if (!this.services.length) return null;
            if (detail?.serviceId) {
                const byId = this.services.find(s => String(s.id) === String(detail.serviceId));
                if (byId) return byId;
            }
            const rawName = String(detail?.serviceName || '').trim().toLowerCase();
            if (rawName) {
                const exact = this.services.find(s => s.name.toLowerCase() === rawName);
                if (exact) return exact;

                const byNameOrCat = this.services.find(s =>
                    s.name.toLowerCase().includes(rawName)
                    || rawName.includes(s.name.toLowerCase())
                    || (s.category_name && (s.category_name.toLowerCase().includes(rawName) || rawName.includes(s.category_name.toLowerCase())))
                );
                if (byNameOrCat) return byNameOrCat;

                if (/bed\s*cover|bedcover|bedding|sprei|selimut|gorden|karpet|handuk|linen|home/.test(rawName)) {
                    const home = this.services.find(s => /bed|home/.test((s.name + ' ' + s.category_name + ' ' + s.category_slug).toLowerCase()));
                    if (home) return home;
                }
                if (/kiloan|cuci kering|cuci lipat|cuci gosok|cuci komplit|setrika|daily/.test(rawName)) {
                    const kiloan = this.services.find(s => s.type === 'kiloan');
                    if (kiloan) return kiloan;
                }
                if (/satuan|premium|jas|dress|gaun|sepatu|tas|koper|stroller|car seat/.test(rawName)) {
                    const satuan = this.services.find(s => /satuan|premium/.test((s.name + ' ' + s.category_name + ' ' + s.category_slug).toLowerCase()))
                        || this.services.find(s => s.type === 'satuan');
                    if (satuan) return satuan;
                }
            }
            return this.services[0];
        },

        addItem() {
            const service = this.selectedService;
            if (!service) return;
            this.validationError = '';
            const qty = service.type === 'kiloan' ? 1 : Math.max(0.1, Number(this.selectedQty) || 1);
            const speedKey = this.normalizeSpeed(this.selectedSpeed);
            const unitPrice = this.getServicePrice(service, speedKey);
            this.cart.push({
                service_id: Number(service.id),
                name: service.name,
                speed: this.selectedSpeed,
                speed_type: speedKey,
                qty: qty,
                unit: service.unit || (service.type === 'kiloan' ? 'kg' : 'pcs'),
                process: this.selectedProcess,
                type: service.type,
                unit_price: unitPrice,
                subtotal: unitPrice * qty
            });
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        goToStep2() {
            this.validationError = '';
            if (!this.outletId && this.$refs.outletSelect && this.$refs.outletSelect.value) {
                this.outletId = String(this.$refs.outletSelect.value);
            }
            if (!this.outletId) {
                this.validationError = 'Silakan pilih cabang outlet terdekat terlebih dahulu.';
                return;
            }
            if (this.cart.length === 0 && !this.otherItems.trim()) {
                this.validationError = 'Tambahkan minimal 1 layanan ke keranjang cucian atau tulis item lain.';
                return;
            }
            this.step = 2;
        },

        goToStep3() {
            this.validationError = '';
            if (!this.customerName.trim()) {
                this.validationError = 'Nama lengkap wajib diisi.';
                return;
            }
            if (!this.pickupAddress.trim()) {
                this.validationError = 'Alamat penjemputan wajib diisi lengkap.';
                return;
            }
            if (!this.customerWhatsapp.trim()) {
                this.validationError = 'Nomor WhatsApp wajib diisi.';
                return;
            }
            if (!this.pickupTime.trim()) {
                this.validationError = 'Waktu penjemputan wajib diisi (contoh: hari ini jam 15.00).';
                return;
            }
            if (this.pickupTime.trim().length > 30) {
                this.validationError = 'Waktu penjemputan maksimal 30 karakter.';
                return;
            }
            this.step = 3;
        },

        handleCloseAttempt() {
            if (!this.isModal) return;
            if (this.orderSuccess) {
                this.resetForm();
                window.forceCloseOrderModal();
                return;
            }
            if (this.showCloseConfirm) {
                this.showCloseConfirm = false;
                return;
            }
            this.showCloseConfirm = true;
        },

        confirmCloseModal() {
            this.showCloseConfirm = false;
            this.resetForm();
            window.forceCloseOrderModal();
        },

        async submitOrder() {
            this.validationError = '';
            if (!this.agreedTerms) {
                this.validationError = 'Silakan setujui Syarat & Ketentuan terlebih dahulu.';
                return;
            }

            this.isSubmitting = true;

            const payload = {
                outlet_id: this.outletId,
                customer_name: this.customerName,
                customer_whatsapp: this.customerWhatsapp,
                pickup_address: this.pickupAddress,
                pickup_time: this.pickupTime,
                completion_action: this.completionAction,
                speed_type: this.cart[0]?.speed || 'Reguler (3 Hari)',
                notes: this.notes,
                other_items: this.otherItems,
                items: this.cart.map(it => ({
                    service_id: it.service_id,
                    name: it.name,
                    speed: it.speed,
                    qty: it.qty,
                    unit: it.unit,
                    process: it.process
                }))
            };

            try {
                const response = await fetch('{{ route('orders.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.success) {
                    this.createdOrderCode = data.order_code;
                    this.orderSuccess = true;
                    if (data.wa_url) {
                        window.open(data.wa_url, '_blank');
                    }
                } else {
                    this.validationError = data.message || 'Gagal menyimpan pesanan. Periksa kembali isian Anda.';
                }
            } catch (err) {
                console.error(err);
                const targetWa = this.selectedOutlet.whatsapp || '6285274132311';
                let waText = `Halo NW Express Laundry (${this.selectedOutlet.name}), saya ingin pesan antar jemput:\n\n`
                    + `Nama: ${this.customerName}\n`
                    + `Alamat: ${this.pickupAddress}\n`
                    + `WhatsApp: ${this.customerWhatsapp}\n`
                    + `Waktu: ${this.pickupTime}\n`
                    + `Penyelesaian: ${this.completionAction}\n\n`
                    + `Layanan:\n`;
                this.cart.forEach((it, idx) => {
                    const qtyText = it.type === 'kiloan' ? 'Ditimbang di outlet' : `${it.qty} ${it.unit}`;
                    waText += `${idx+1}. ${it.name} · ${it.speed} · ${qtyText} · ${it.process}\n`;
                });
                if (this.otherItems) waText += `Item lain: ${this.otherItems}\n`;
                if (this.notes) waText += `Catatan: ${this.notes}\n`;

                window.open(`https://wa.me/${targetWa}?text=${encodeURIComponent(waText)}`, '_blank');
            } finally {
                this.isSubmitting = false;
            }
        },

        resetForm() {
            this.step = 1;
            this.orderSuccess = false;
            this.showCloseConfirm = false;
            this.validationError = '';
            this.outletId = '';
            if (this.$refs.outletSelect) {
                this.$refs.outletSelect.value = '';
            }
            this.cart = [];
            this.activeTab = {{ Js::from($initialTab) }};
            this.selectedServiceId = {{ Js::from((string) $initialServiceId) }};
            this.selectedSpeed = 'Reguler (3 Hari)';
            this.selectedQty = 1;
            this.selectedProcess = 'Gabung';
            this.customerName = '';
            this.pickupAddress = '';
            this.customerWhatsapp = '';
            this.pickupTime = '';
            this.notes = '';
            this.otherItems = '';
            this.agreedTerms = false;
        }
     }"
     @open-order-form.window="
        if (isModal) {
            showCloseConfirm = false;
            validationError = '';
        }
        if ($event.detail?.outletId) {
            outletId = String($event.detail.outletId);
            $nextTick(() => {
                if ($refs.outletSelect) $refs.outletSelect.value = outletId;
            });
        }
        if ($event.detail?.serviceId || $event.detail?.serviceName) {
            const matched = findServiceByDetail($event.detail);
            if (matched) {
                activeTab = matched.type;
                $nextTick(() => {
                    selectedServiceId = String(matched.id);
                });
                const speedLabel = $event.detail.speed || 'Reguler (3 Hari)';
                const speedKey = normalizeSpeed(speedLabel);
                const unitPrice = getServicePrice(matched, speedKey);
                cart = [{
                    service_id: Number(matched.id),
                    name: matched.name,
                    speed: speedLabel,
                    speed_type: speedKey,
                    qty: 1,
                    unit: matched.unit || (matched.type === 'kiloan' ? 'kg' : 'pcs'),
                    process: 'Gabung',
                    type: matched.type,
                    unit_price: unitPrice,
                    subtotal: unitPrice
                }];
            }
        }
     "
     @request-close-order-modal.window="if (isModal) handleCloseAttempt()"
     class="relative bg-white text-[#0B1F3A] rounded-2xl border border-slate-200 overflow-hidden w-full max-w-xl mx-auto shadow-lg">

    <!-- Top Card Header -->
    <div class="px-6 py-4 flex items-center justify-between bg-[#0B1F3A] text-white border-b border-slate-800">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-white tracking-tight">
                Form Order Antar-Jemput
            </h2>
            <p class="text-xs text-slate-300 mt-0.5">
                Isi singkat dalam 3 langkah, konfirmasi langsung via WhatsApp cabang.
            </p>
        </div>

        @if($isModal)
            <button type="button"
                    @click="handleCloseAttempt()"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-white/20 hover:bg-white/10 text-white transition-colors shrink-0"
                    aria-label="Tutup form pesanan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        @endif
    </div>

    <!-- 3-Step Progress Indicator -->
    <div class="px-6 pt-5 pb-3 bg-[#F8FAFC] border-b border-slate-200">
        <div class="grid grid-cols-3 gap-2 text-xs font-semibold">
            <button type="button"
                    @click="if(step > 1) { validationError = ''; step = 1; }"
                    class="flex items-center gap-2 text-left"
                    :class="step > 1 ? 'cursor-pointer' : 'cursor-default'">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold font-mono transition-colors shrink-0"
                      :class="step >= 1 ? 'bg-[#0B1F3A] text-white' : 'bg-slate-200 text-slate-600'">
                    1
                </span>
                <span :class="step === 1 ? 'text-[#0B1F3A] font-bold' : 'text-slate-500'">Cucian</span>
            </button>

            <button type="button"
                    @click="if(step > 2) { validationError = ''; step = 2; }"
                    class="flex items-center justify-center gap-2"
                    :class="step > 2 ? 'cursor-pointer' : 'cursor-default'">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold font-mono transition-colors shrink-0"
                      :class="step >= 2 ? 'bg-[#0B1F3A] text-white' : 'bg-slate-200 text-slate-600'">
                    2
                </span>
                <span :class="step === 2 ? 'text-[#0B1F3A] font-bold' : 'text-slate-500'">Identitas</span>
            </button>

            <div class="flex items-center justify-end gap-2">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold font-mono transition-colors shrink-0"
                      :class="step >= 3 ? 'bg-[#0B1F3A] text-white' : 'bg-slate-200 text-slate-600'">
                    3
                </span>
                <span :class="step === 3 ? 'text-[#0B1F3A] font-bold' : 'text-slate-500'">Cek &amp; Kirim</span>
            </div>
        </div>

        <div class="w-full bg-slate-200 h-1.5 rounded-full mt-3 overflow-hidden">
            <div class="bg-[#EAB308] h-full transition-all duration-200"
                 :style="'width: ' + (step === 1 ? '33.33%' : (step === 2 ? '66.66%' : '100%'))"></div>
        </div>
    </div>

    <!-- Inline Validation Error Notice -->
    <div x-show="validationError" x-cloak role="alert" class="mx-6 mt-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium flex items-start justify-between gap-3">
        <span x-text="validationError"></span>
        <button type="button" @click="validationError = ''" aria-label="Tutup peringatan" class="text-red-700 hover:text-red-900 font-bold shrink-0">
            &times;
        </button>
    </div>

    <!-- Success Screen State -->
    <div x-show="orderSuccess" x-cloak class="p-8 text-center space-y-4">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-200 text-[#15803D] mx-auto flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-[#0B1F3A]">Pesanan Berhasil Disimpan</h3>
        <p class="text-sm text-slate-600 max-w-sm mx-auto leading-relaxed">
            Kode pesanan Anda adalah <span class="font-mono font-bold text-[#0B1F3A]" x-text="'#' + createdOrderCode"></span>. Halaman WhatsApp outlet telah dibuka untuk konfirmasi jadwal penjemputan.
        </p>
        <div class="pt-3 flex flex-col sm:flex-row gap-3 justify-center">
            <button type="button"
                    @click="resetForm()"
                    class="px-5 min-h-[44px] rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] font-bold text-sm transition-colors">
                Pesan Laundry Baru
            </button>
            @if($isModal)
                <button type="button"
                        @click="resetForm(); window.forceCloseOrderModal();"
                        class="px-5 min-h-[44px] rounded-xl bg-white border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-colors">
                    Tutup
                </button>
            @endif
        </div>
    </div>

    <!-- Order Form Steps -->
    <div x-show="!orderSuccess" class="p-6 space-y-5">

        <!-- ============================================== -->
        <!-- TAHAP 1: CUCIAN                                -->
        <!-- ============================================== -->
        <div x-show="step === 1" class="space-y-4">

            <!-- Outlet Terdekat -->
            <div>
                <label for="{{ $id }}-outlet" class="block text-xs font-semibold text-[#0B1F3A] mb-1.5">
                    Outlet terdekat
                </label>
                <div class="relative">
                    <select id="{{ $id }}-outlet"
                            x-ref="outletSelect"
                            x-model="outletId"
                            @change="outletId = String($event.target.value); validationError = ''"
                            class="w-full bg-white border border-slate-300 rounded-xl pl-3.5 pr-10 min-h-[44px] text-sm font-medium text-[#0B1F3A] appearance-none truncate">
                        <option value="" disabled>Pilih cabang outlet</option>
                        @foreach ($availableOutlets as $outlet)
                            <option value="{{ $outlet->id }}">{{ $outlet->name }} ({{ $outlet->address }})</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Keranjang Cucian Card -->
            <div class="bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#0B1F3A]">Keranjang cucian</h3>
                    <span class="text-xs font-mono font-semibold"
                          :class="cart.length === 0 ? 'text-slate-500' : 'text-[#15803D]'"
                          x-text="cart.length === 0 ? 'Kosong' : cart.length + ' item'"></span>
                </div>

                <p x-show="cart.length === 0" class="text-xs text-slate-600 leading-relaxed">
                    Belum ada layanan dipilih. Tambahkan paket kiloan atau satuan di bawah ini.
                </p>

                <div x-show="cart.length > 0" class="space-y-2">
                    <template x-for="(item, idx) in cart" :key="idx">
                        <div class="flex items-center justify-between text-xs bg-white p-3 rounded-lg border border-slate-200">
                            <div class="pr-2 min-w-0">
                                <span class="font-bold text-[#0B1F3A] block" x-text="item.name"></span>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <span x-text="item.speed"></span> ·
                                    <span x-show="item.type === 'kiloan'">Ditimbang di outlet</span>
                                    <span x-show="item.type !== 'kiloan'" class="font-mono" x-text="item.qty + ' ' + item.unit"></span> ·
                                    <span x-text="item.process"></span>
                                </div>
                                <div class="text-xs text-[#15803D] font-mono font-semibold mt-1" x-show="item.unit_price > 0">
                                    <span x-text="formatRupiah(item.unit_price) + '/' + item.unit"></span>
                                    <span x-show="item.type === 'kiloan'" class="font-sans font-normal text-slate-500"> · sesuai hasil timbangan</span>
                                    <span x-show="item.type !== 'kiloan'"> · Est. <span x-text="formatRupiah(item.subtotal)"></span></span>
                                </div>
                            </div>
                            <button type="button"
                                    @click="removeItem(idx)"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors shrink-0"
                                    aria-label="Hapus layanan dari keranjang"
                                    title="Hapus item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </template>

                    <div class="pt-2 border-t border-slate-200 text-xs">
                        <template x-if="!hasKiloanInCart">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-slate-600">Estimasi Total</span>
                                <span class="font-mono font-bold text-sm text-[#0B1F3A]" x-text="formatRupiah(cartTotal)"></span>
                            </div>
                        </template>
                        <template x-if="hasKiloanInCart">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-slate-600">Total Akhir</span>
                                <span class="text-right font-semibold text-[#0B1F3A]"
                                      x-text="satuanCartTotal > 0 ? (formatRupiah(satuanCartTotal) + ' + Kiloan (ditimbang di outlet)') : 'Dihitung setelah ditimbang di outlet'"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Service Selector Box -->
            <div class="bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 space-y-3.5">
                <template x-if="services.length === 0">
                    <div class="bg-white border border-dashed border-slate-300 rounded-xl p-4 text-center space-y-1">
                        <p class="text-xs font-bold text-[#0B1F3A]">Belum ada layanan aktif tersedia</p>
                        <p class="text-[11px] text-slate-500">Anda tetap dapat menuliskan kebutuhan cucian pada kolom "Item lain" di bawah.</p>
                    </div>
                </template>
                <div x-show="services.length > 0" class="space-y-3.5">
                <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-200/70 rounded-xl text-xs font-semibold">
                    <button type="button"
                            @click="switchTab('kiloan')"
                            :class="activeTab === 'kiloan' ? 'bg-[#0B1F3A] text-white' : 'bg-transparent text-slate-700 hover:text-[#0B1F3A]'"
                            class="min-h-[38px] rounded-lg text-center transition-colors">
                        Kiloan
                    </button>
                    <button type="button"
                            @click="switchTab('satuan')"
                            :class="activeTab === 'satuan' ? 'bg-[#0B1F3A] text-white' : 'bg-transparent text-slate-700 hover:text-[#0B1F3A]'"
                            class="min-h-[38px] rounded-lg text-center transition-colors">
                        Satuan &amp; Home
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label for="{{ $id }}-package" class="block font-semibold text-[#0B1F3A] mb-1" x-text="activeTab === 'kiloan' ? 'Paket kiloan' : 'Paket satuan &amp; home'"></label>
                        <select id="{{ $id }}-package" x-model="selectedServiceId" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <template x-for="srv in filteredServices" :key="srv.id">
                                <option :value="String(srv.id)"
                                        :selected="String(srv.id) === String(selectedServiceId)"
                                        x-text="srv.name"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="{{ $id }}-speed" class="block font-semibold text-[#0B1F3A] mb-1">Kecepatan layanan</label>
                        <select id="{{ $id }}-speed" x-model="selectedSpeed" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <template x-for="opt in speedOptions" :key="opt.key">
                                <option :value="opt.label"
                                        :selected="opt.label === selectedSpeed"
                                        x-text="speedOptionText(opt)"></option>
                            </template>
                        </select>
                    </div>

                    <div x-show="activeTab !== 'kiloan'" x-cloak>
                        <label for="{{ $id }}-qty" class="block font-semibold text-[#0B1F3A] mb-1" x-text="'Jumlah (' + (selectedService?.unit || 'pcs') + ')'"></label>
                        <input id="{{ $id }}-qty" type="number" min="1" step="any" x-model="selectedQty" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-mono font-semibold text-[#0B1F3A]">
                    </div>

                    <div :class="activeTab === 'kiloan' ? 'sm:col-span-2' : ''">
                        <label for="{{ $id }}-process" class="block font-semibold text-[#0B1F3A] mb-1">Proses cuci</label>
                        <select id="{{ $id }}-process" x-model="selectedProcess" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <option value="Gabung">Gabung</option>
                            <option value="Pisah">Pisah</option>
                        </select>
                    </div>
                </div>

                <div x-show="selectedService && currentUnitPrice > 0" class="bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">
                            <span x-text="activeTab === 'kiloan' ? 'Tarif' : 'Estimasi tarif'"></span>
                            (<span class="font-semibold text-[#0B1F3A]" x-text="selectedService?.name"></span>)
                        </span>
                        <span class="font-mono font-bold text-[#15803D]" x-text="formatRupiah(currentUnitPrice) + '/' + (selectedService?.unit || 'kg')"></span>
                    </div>
                    <p x-show="activeTab === 'kiloan'" class="text-[11px] text-slate-500">
                        Berat cucian dan total akhir akan dihitung setelah ditimbang di outlet.
                    </p>
                </div>

                <button type="button"
                        @click="addItem()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 min-h-[42px] rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-semibold text-xs transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Masukkan ke keranjang</span>
                </button>
                </div>
            </div>

            <!-- Item Lain -->
            <div>
                <label for="{{ $id }}-other" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                    Item lain <span class="text-slate-500 font-normal">(opsional)</span>
                </label>
                <input id="{{ $id }}-other"
                       type="text"
                       x-model="otherItems"
                       placeholder="Contoh: karpet, stroller"
                       class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm text-[#0B1F3A] placeholder:text-slate-400">
            </div>

            <!-- Jika Cucian Selesai -->
            <div>
                <label for="{{ $id }}-completion" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                    Jika cucian selesai
                </label>
                <div class="relative">
                    <select id="{{ $id }}-completion"
                            x-model="completionAction"
                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm font-medium text-[#0B1F3A] appearance-none">
                        <option value="Langsung Kirim">Langsung Kirim</option>
                        <option value="Ambil Sendiri di Outlet">Ambil Sendiri di Outlet</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Jika memilih Langsung Kirim, pastikan ada penerima di lokasi pengantaran.
                </p>
            </div>

            <!-- Catatan -->
            <div>
                <label for="{{ $id }}-notes" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                    Catatan <span class="text-slate-500 font-normal">(opsional)</span>
                </label>
                <textarea id="{{ $id }}-notes"
                          x-model="notes"
                          rows="2"
                          placeholder="Contoh: tanpa parfum, pisahkan baju putih"
                          class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-[#0B1F3A] placeholder:text-slate-400"></textarea>
            </div>

            <!-- Tombol Lanjut -->
            <button type="button"
                    @click="goToStep2()"
                    class="w-full min-h-[48px] rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] font-bold text-sm transition-colors flex items-center justify-center gap-2">
                <span>Lanjut ke Identitas</span>
            </button>
        </div>


        <!-- ============================================== -->
        <!-- TAHAP 2: IDENTITAS                             -->
        <!-- ============================================== -->
        <div x-show="step === 2" x-cloak class="space-y-4">
            <div>
                <label for="{{ $id }}-name" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                    Nama lengkap <span class="text-red-600">*</span>
                </label>
                <input id="{{ $id }}-name"
                       type="text"
                       x-model="customerName"
                       placeholder="Masukkan nama lengkap Anda"
                       class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm text-[#0B1F3A] placeholder:text-slate-400">
            </div>

            <div>
                <label for="{{ $id }}-address" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                    Alamat penjemputan <span class="text-red-600">*</span>
                </label>
                <textarea id="{{ $id }}-address"
                          x-model="pickupAddress"
                          rows="3"
                          placeholder="Contoh: Jl. Srikandi No. 12, Kamar Kost B3"
                          class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-[#0B1F3A] placeholder:text-slate-400"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="{{ $id }}-wa" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                        No. WhatsApp <span class="text-red-600">*</span>
                    </label>
                    <input id="{{ $id }}-wa"
                           type="tel"
                           x-model="customerWhatsapp"
                           placeholder="08xxxxxxxxxx"
                           class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm font-mono text-[#0B1F3A] placeholder:font-sans placeholder:text-slate-400">
                </div>

                <div>
                    <label for="{{ $id }}-time" class="block text-xs font-semibold text-[#0B1F3A] mb-1">
                        Waktu penjemputan <span class="text-red-600">*</span>
                    </label>
                    <input id="{{ $id }}-time"
                           type="text"
                           maxlength="30"
                           x-model="pickupTime"
                           placeholder="Contoh: hari ini jam 15.00"
                           class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm text-[#0B1F3A] placeholder:text-slate-400">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="button"
                        @click="validationError = ''; step = 1;"
                        class="px-5 min-h-[48px] rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-[#0B1F3A] font-semibold text-sm transition-colors">
                    Kembali
                </button>
                <button type="button"
                        @click="goToStep3()"
                        class="flex-1 min-h-[48px] rounded-xl bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A] font-bold text-sm transition-colors">
                    Lanjut ke Ringkasan
                </button>
            </div>
        </div>


        <!-- ============================================== -->
        <!-- TAHAP 3: CEK DAN KIRIM                         -->
        <!-- ============================================== -->
        <div x-show="step === 3" x-cloak class="space-y-5">
            <h3 class="text-lg font-bold text-[#0B1F3A]">
                Periksa ringkasan pesanan Anda
            </h3>

            <div class="bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 space-y-2.5 text-xs sm:text-sm text-slate-600">
                <template x-for="(item, idx) in cart" :key="idx">
                    <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                        <span class="text-slate-500 whitespace-nowrap" x-text="'Layanan ' + (idx + 1)"></span>
                        <div class="text-right">
                            <span class="font-semibold text-[#0B1F3A] block"
                                  x-text="item.name + ' · ' + item.speed + ' · ' + (item.type === 'kiloan' ? 'Ditimbang di outlet' : (item.qty + ' ' + item.unit)) + ' · ' + item.process"></span>
                            <span x-show="item.unit_price > 0"
                                  class="text-xs font-mono font-semibold text-[#15803D]"
                                  x-text="item.type === 'kiloan' ? (formatRupiah(item.unit_price) + '/' + item.unit + ' (sesuai timbangan)') : (formatRupiah(item.unit_price) + '/' + item.unit + ' (Est. ' + formatRupiah(item.subtotal) + ')')"></span>
                        </div>
                    </div>
                </template>

                <div x-show="cart.length > 0 && cartTotal > 0" class="pb-2.5 border-b border-slate-200 flex justify-between items-center gap-4">
                    <span class="font-semibold text-[#0B1F3A] whitespace-nowrap" x-text="hasKiloanInCart ? 'Total Akhir' : 'Estimasi Total'"></span>
                    <span class="font-bold text-[#15803D] text-right"
                          :class="!hasKiloanInCart ? 'font-mono' : ''"
                          x-text="!hasKiloanInCart ? formatRupiah(cartTotal) : (satuanCartTotal > 0 ? (formatRupiah(satuanCartTotal) + ' + Kiloan (ditimbang di outlet)') : 'Dihitung setelah ditimbang di outlet')"></span>
                </div>

                <div x-show="otherItems" class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Item lain</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="otherItems"></span>
                </div>

                <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Outlet</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="selectedOutlet.name"></span>
                </div>

                <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Penyelesaian</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="completionAction"></span>
                </div>

                <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Nama</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="customerName"></span>
                </div>

                <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Alamat jemput</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="pickupAddress"></span>
                </div>

                <div class="pb-2.5 border-b border-slate-200 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">WhatsApp</span>
                    <span class="font-mono font-semibold text-[#0B1F3A] text-right" x-text="customerWhatsapp"></span>
                </div>

                <div class="flex justify-between items-start gap-4" :class="notes ? 'pb-2.5 border-b border-slate-200' : ''">
                    <span class="text-slate-500 whitespace-nowrap">Waktu jemput</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="pickupTime"></span>
                </div>

                <div x-show="notes" class="flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Catatan</span>
                    <span class="font-semibold text-[#0B1F3A] text-right" x-text="notes"></span>
                </div>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed">
                Pesanan dikirim lewat WhatsApp ke admin cabang NW Express Laundry. Estimasi berat, tarif akhir, dan jadwal kurir dikonfirmasi langsung di sana.
            </p>

            <label class="flex items-start gap-2.5 text-xs text-[#0B1F3A]">
                <input type="checkbox"
                       x-model="agreedTerms"
                       class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#0B1F3A]">
                <span>Saya menyetujui ketentuan layanan penjemputan dan pencucian NW Express Laundry.</span>
            </label>

            <div class="pt-2 flex items-center gap-3">
                <button type="button"
                        @click="validationError = ''; step = 2;"
                        class="px-5 min-h-[48px] rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-[#0B1F3A] font-semibold text-sm transition-colors">
                    Kembali
                </button>
                <button type="button"
                        @click="submitOrder()"
                        :disabled="!agreedTerms || isSubmitting"
                        :class="!agreedTerms || isSubmitting ? 'opacity-50 bg-slate-200 text-slate-500' : 'bg-[#EAB308] hover:bg-yellow-400 text-[#0B1F3A]'"
                        class="flex-1 min-h-[48px] rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <span x-show="!isSubmitting">Kirim lewat WhatsApp</span>
                    <span x-show="isSubmitting">Menyimpan Pesanan...</span>
                </button>
            </div>
        </div>

    </div>

    @if($isModal)
        <!-- Popup Konfirmasi Keluar dari Form Pesanan -->
        <div x-show="showCloseConfirm"
             x-cloak
             role="alertdialog"
             aria-modal="true"
             aria-labelledby="{{ $id }}-confirm-title"
             aria-describedby="{{ $id }}-confirm-desc"
             class="absolute inset-0 z-30 bg-[#0B1F3A]/65 flex items-center justify-center p-4 sm:p-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 id="{{ $id }}-confirm-title" class="text-base font-bold text-[#0B1F3A]">
                            Keluar dari form pesanan?
                        </h3>
                        <p id="{{ $id }}-confirm-desc" class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Data yang sudah Anda isi akan hilang jika Anda keluar sekarang.
                        </p>
                    </div>
                </div>

                <div class="pt-2 flex flex-col-reverse sm:flex-row gap-2.5">
                    <button type="button"
                            @click="confirmCloseModal()"
                            class="flex-1 min-h-[44px] px-4 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-xs sm:text-sm transition-colors">
                        Ya, Keluar
                    </button>
                    <button type="button"
                            @click="showCloseConfirm = false"
                            class="flex-1 min-h-[44px] px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white font-semibold text-xs sm:text-sm transition-colors">
                        Lanjutkan Mengisi
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
