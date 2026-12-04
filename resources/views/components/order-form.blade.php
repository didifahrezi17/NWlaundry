@props(['outlets' => collect(), 'isModal' => false, 'id' => 'order-form-' . uniqid()])

@php
    $defaultOutletId = $outlets->first()?->id ?? 1;
@endphp

<div id="{{ $id }}"
     x-data="{
        isModal: {{ Js::from((bool) $isModal) }},
        step: 1,
        outletId: '',
        outlets: {{ Js::from($outlets->map(fn($o) => [
            'id' => $o->id,
            'name' => $o->name,
            'whatsapp' => $o->formatted_whatsapp,
            'address' => $o->address
        ])) }},
        cart: [],
        // Service selector state
        activeTab: 'kiloan',
        selectedPackage: 'Cuci Kering Lipat',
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

        addItem() {
            if (!this.selectedPackage) return;
            this.validationError = '';
            const unit = this.activeTab === 'kiloan' ? 'kantong' : 'pcs';
            this.cart.push({
                name: this.selectedPackage,
                speed: this.selectedSpeed,
                qty: Number(this.selectedQty) || 1,
                unit: unit,
                process: this.selectedProcess,
                type: this.activeTab
            });
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        goToStep2() {
            this.validationError = '';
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
                items: this.cart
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
                    waText += `${idx+1}. ${it.name} · ${it.speed} · ${it.qty} ${it.unit} · ${it.process}\n`;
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
            this.cart = [];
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
        if ($event.detail?.outletId) outletId = $event.detail.outletId;
        if ($event.detail?.serviceName) {
            const isKiloan = $event.detail.serviceName.toLowerCase().includes('kiloan');
            cart = [{
                name: $event.detail.serviceName,
                speed: $event.detail.speed || 'Reguler (3 Hari)',
                qty: 1,
                unit: isKiloan ? 'kantong' : 'pcs',
                process: 'Gabung',
                type: isKiloan ? 'kiloan' : 'satuan'
            }];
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
                            x-model="outletId"
                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 min-h-[44px] text-sm font-medium text-[#0B1F3A] appearance-none">
                        <option value="" disabled selected>Pilih cabang outlet</option>
                        <template x-for="outlet in outlets" :key="outlet.id">
                            <option :value="outlet.id" x-text="outlet.name + ' (' + outlet.address + ')'"></option>
                        </template>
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
                                    <span class="font-mono" x-text="item.qty + ' ' + item.unit"></span> ·
                                    <span x-text="item.process"></span>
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
                </div>
            </div>

            <!-- Service Selector Box -->
            <div class="bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 space-y-3.5">
                <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-200/70 rounded-xl text-xs font-semibold">
                    <button type="button"
                            @click="activeTab = 'kiloan'; selectedPackage = 'Cuci Kering Lipat'"
                            :class="activeTab === 'kiloan' ? 'bg-[#0B1F3A] text-white' : 'bg-transparent text-slate-700 hover:text-[#0B1F3A]'"
                            class="min-h-[38px] rounded-lg text-center transition-colors">
                        Kiloan
                    </button>
                    <button type="button"
                            @click="activeTab = 'satuan'; selectedPackage = 'Bed Cover dan Linen'"
                            :class="activeTab === 'satuan' ? 'bg-[#0B1F3A] text-white' : 'bg-transparent text-slate-700 hover:text-[#0B1F3A]'"
                            class="min-h-[38px] rounded-lg text-center transition-colors">
                        Satuan
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label for="{{ $id }}-package" class="block font-semibold text-[#0B1F3A] mb-1" x-text="activeTab === 'kiloan' ? 'Paket kiloan' : 'Paket satuan'"></label>
                        <select id="{{ $id }}-package" x-model="selectedPackage" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <template x-if="activeTab === 'kiloan'">
                                <optgroup label="Layanan Kiloan">
                                    <option value="Cuci Kering Lipat">Cuci Kering Lipat</option>
                                    <option value="Cuci Kering Gosok">Cuci Kering Gosok</option>
                                    <option value="Setrika Kiloan">Setrika Kiloan</option>
                                    <option value="Cuci Komplit">Cuci Komplit</option>
                                </optgroup>
                            </template>
                            <template x-if="activeTab === 'satuan'">
                                <optgroup label="Layanan Satuan">
                                    <option value="Bed Cover dan Linen">Bed Cover dan Linen</option>
                                    <option value="Premium Satuan (Jas, Dress)">Premium Satuan (Jas, Dress)</option>
                                    <option value="Sepatu">Sepatu</option>
                                    <option value="Baby Stroller & Car Seat">Baby Stroller &amp; Car Seat</option>
                                    <option value="Tas & Koper">Tas &amp; Koper</option>
                                    <option value="Gorden">Gorden</option>
                                    <option value="Karpet">Karpet</option>
                                    <option value="Handuk">Handuk</option>
                                </optgroup>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="{{ $id }}-speed" class="block font-semibold text-[#0B1F3A] mb-1">Kecepatan layanan</label>
                        <select id="{{ $id }}-speed" x-model="selectedSpeed" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <option value="Reguler (3 Hari)">Reguler (3 Hari)</option>
                            <option value="One Day (24 Jam)">One Day (24 Jam)</option>
                            <option value="Express (6 Jam)">Express (6 Jam)</option>
                            <option value="Quick (3 Jam)">Quick (3 Jam)</option>
                        </select>
                    </div>

                    <div>
                        <label for="{{ $id }}-qty" class="block font-semibold text-[#0B1F3A] mb-1" x-text="activeTab === 'kiloan' ? 'Jumlah kantong' : 'Jumlah pcs'"></label>
                        <input id="{{ $id }}-qty" type="number" min="1" x-model="selectedQty" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-mono font-semibold text-[#0B1F3A]">
                    </div>

                    <div>
                        <label for="{{ $id }}-process" class="block font-semibold text-[#0B1F3A] mb-1">Proses cuci</label>
                        <select id="{{ $id }}-process" x-model="selectedProcess" class="w-full bg-white border border-slate-300 rounded-xl px-3 min-h-[42px] text-xs font-medium text-[#0B1F3A]">
                            <option value="Gabung">Gabung</option>
                            <option value="Pisah">Pisah</option>
                        </select>
                    </div>
                </div>

                <button type="button"
                        @click="addItem()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 min-h-[42px] rounded-xl bg-[#15803D] hover:bg-[#166534] text-white font-semibold text-xs transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Masukkan ke keranjang</span>
                </button>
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
                        <span class="font-semibold text-[#0B1F3A] text-right"
                              x-text="item.name + ' · ' + item.speed + ' · ' + item.qty + ' ' + item.unit + ' · ' + item.process"></span>
                    </div>
                </template>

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
