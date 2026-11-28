@props(['outlets' => collect(), 'isModal' => false, 'id' => 'order-form-' . uniqid()])

@php
    $defaultOutletId = $outlets->first()?->id ?? 1;
@endphp

<div id="{{ $id }}"
     x-data="{
        step: 1,
        lang: 'ID',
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

        // Step 3
        agreedTerms: false,
        isSubmitting: false,
        orderSuccess: false,
        createdOrderCode: '',

        // Helpers
        get selectedOutlet() {
            return this.outlets.find(o => String(o.id) === String(this.outletId)) || this.outlets[0] || {};
        },

        addItem() {
            if (!this.selectedPackage) return;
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
            if (!this.outletId) {
                alert('Silakan pilih cabang outlet terlebih dahulu.');
                return;
            }
            if (this.cart.length === 0 && !this.otherItems.trim()) {
                alert('Silakan tambahkan minimal 1 layanan ke keranjang cucian atau tulis item lain.');
                return;
            }
            this.step = 2;
        },

        goToStep3() {
            if (!this.customerName.trim()) {
                alert('Nama lengkap wajib diisi.');
                return;
            }
            if (!this.pickupAddress.trim()) {
                alert('Alamat penjemputan wajib diisi.');
                return;
            }
            if (!this.customerWhatsapp.trim()) {
                alert('Nomor WhatsApp wajib diisi.');
                return;
            }
            if (!this.pickupTime.trim()) {
                alert('Waktu penjemputan wajib diisi (Cth: hari ini jam 15.00).');
                return;
            }
            this.step = 3;
        },

        async submitOrder() {
            if (!this.agreedTerms) {
                alert('Silakan setujui Syarat & Ketentuan terlebih dahulu.');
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
                    // Open WhatsApp in new tab
                    if (data.wa_url) {
                        window.open(data.wa_url, '_blank');
                    }
                } else {
                    alert(data.message || 'Gagal menyimpan pesanan.');
                }
            } catch (err) {
                console.error(err);
                // Fallback direct WhatsApp format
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
     class="bg-[#FDFBF7] text-[#0B1F3A] rounded-3xl border border-slate-200 shadow-xl overflow-hidden w-full max-w-xl mx-auto transition-all">

    <!-- Top Card Header: Navy/Biru with Dashed Gold Line -->
    <div class="px-6 py-4 flex items-center justify-between bg-gradient-to-r from-[#0B1F3A] to-[#0284C7] text-white border-b-2 border-dashed border-[#EAB308]">
        <div class="flex items-center gap-2.5">
            <span class="w-3 h-3 rounded-full bg-[#EAB308] shadow-xs"></span>
            <h2 class="text-base sm:text-lg font-black text-white tracking-tight">
                Form Order Antar-Jemput
            </h2>
        </div>

        <div class="flex items-center gap-3">
            <!-- Language Switcher Pill -->
            <div class="inline-flex items-center rounded-full border border-white/20 p-0.5 text-xs font-bold bg-[#0B1F3A]/70 backdrop-blur-xs">
                <button type="button"
                        @click="lang = 'ID'"
                        :class="lang === 'ID' ? 'bg-[#EAB308] text-[#0B1F3A]' : 'text-slate-200 hover:text-white'"
                        class="px-2.5 py-0.5 rounded-full transition-colors">
                    ID
                </button>
                <button type="button"
                        @click="lang = 'EN'"
                        :class="lang === 'EN' ? 'bg-[#EAB308] text-[#0B1F3A]' : 'text-slate-200 hover:text-white'"
                        class="px-2.5 py-0.5 rounded-full transition-colors">
                    EN
                </button>
            </div>

            @if($isModal)
                <!-- Modal Close Button -->
                <button type="button"
                        onclick="closeOrderModal()"
                        class="w-8 h-8 rounded-full border border-white/30 hover:border-white bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors"
                        aria-label="Tutup Modal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <!-- 3-Step Progress Indicator -->
    <div class="px-6 pt-4 pb-2">
        <div class="grid grid-cols-3 gap-2 text-center text-xs font-bold">
            <!-- Step 1 Indicator -->
            <div class="flex items-center gap-2 cursor-pointer" @click="if(step > 1) step = 1">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition-colors"
                     :class="step >= 1 ? 'bg-[#16A34A] text-white' : 'bg-slate-200 text-slate-600'">
                    1
                </div>
                <span :class="step === 1 ? 'text-[#0B1F3A] font-extrabold' : 'text-slate-500'">Cucian</span>
            </div>

            <!-- Step 2 Indicator -->
            <div class="flex items-center gap-2 justify-center cursor-pointer" @click="if(step > 2) step = 2">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition-colors"
                     :class="step >= 2 ? 'bg-[#16A34A] text-white' : 'bg-slate-200 text-slate-600'">
                    2
                </div>
                <span :class="step === 2 ? 'text-[#0B1F3A] font-extrabold' : 'text-slate-500'">Identitas</span>
            </div>

            <!-- Step 3 Indicator -->
            <div class="flex items-center gap-2 justify-end">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-black transition-colors"
                     :class="step === 3 ? 'bg-[#16A34A] text-white' : 'bg-slate-200 text-slate-600'">
                    3
                </div>
                <span :class="step === 3 ? 'text-[#0B1F3A] font-extrabold' : 'text-slate-500'">Cek & kirim</span>
            </div>
        </div>

        <!-- Yellow Progress Bar Line -->
        <div class="w-full bg-slate-200 h-1 rounded-full mt-3 overflow-hidden">
            <div class="bg-[#EAB308] h-full transition-all duration-300"
                 :style="'width: ' + (step === 1 ? '33.33%' : (step === 2 ? '66.66%' : '100%'))"></div>
        </div>
    </div>

    <!-- Success Screen State -->
    <div x-show="orderSuccess" x-cloak class="p-8 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-emerald-100 text-[#16A34A] mx-auto flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="text-xl font-black text-[#0B1F3A]">Pesanan Berhasil Disimpan!</h3>
        <p class="text-sm text-slate-600 max-w-sm mx-auto">
            Kode pesanan Anda adalah <span class="font-extrabold text-[#0B1F3A]" x-text="'#' + createdOrderCode"></span>. Halaman WhatsApp outlet telah dibuka untuk konfirmasi jadwal penjemputan.
        </p>
        <div class="pt-4 flex flex-col sm:flex-row gap-3 justify-center">
            <button type="button"
                    @click="resetForm()"
                    class="px-6 py-3 rounded-2xl bg-[#EAB308] text-[#0B1F3A] font-extrabold text-sm shadow-md hover:bg-yellow-400">
                Pesan Laundry Baru
            </button>
            @if($isModal)
                <button type="button"
                        onclick="closeOrderModal()"
                        class="px-6 py-3 rounded-2xl bg-white border border-slate-300 text-slate-700 font-bold text-sm hover:bg-slate-50">
                    Tutup
                </button>
            @endif
        </div>
    </div>

    <!-- Order Form Steps -->
    <div x-show="!orderSuccess" class="p-6 space-y-5">

        <!-- ============================================== -->
        <!-- TAHAP 1: CUCIAN                              -->
        <!-- ============================================== -->
        <div x-show="step === 1" class="space-y-4">

            <!-- Outlet Terdekat -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1.5">
                    Outlet terdekat
                </label>
                <div class="relative">
                    <select x-model="outletId"
                            class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-semibold text-[#0B1F3A] focus:outline-hidden focus:ring-2 focus:ring-[#EAB308] focus:border-[#EAB308] appearance-none">
                        <option value="" disabled selected>Pilih outlet</option>
                        <template x-for="outlet in outlets" :key="outlet.id">
                            <option :value="outlet.id" x-text="outlet.name + ' (' + outlet.address + ')'"></option>
                        </template>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- Keranjang Cucian Card -->
            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-2xs space-y-2.5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-black text-[#0B1F3A]">Keranjang cucian</h3>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-md"
                          :class="cart.length === 0 ? 'bg-slate-100 text-slate-500' : 'bg-emerald-100 text-emerald-800'"
                          x-text="cart.length === 0 ? 'Kosong' : cart.length + ' Item'"></span>
                </div>

                <!-- Empty State -->
                <p x-show="cart.length === 0" class="text-xs text-slate-500 leading-relaxed">
                    Belum ada layanan. Pilih kiloan atau satuan di bawah. Bisa lebih dari satu layanan dengan kecepatan berbeda.
                </p>

                <!-- Cart Items List -->
                <div x-show="cart.length > 0" class="space-y-2">
                    <template x-for="(item, idx) in cart" :key="idx">
                        <div class="flex items-center justify-between text-xs bg-[#FDFBF7] p-2.5 rounded-xl border border-slate-200/80">
                            <div class="pr-2">
                                <span class="font-extrabold text-[#0B1F3A]" x-text="item.name"></span>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    <span x-text="item.speed"></span> ·
                                    <span x-text="item.qty + ' ' + item.unit"></span> ·
                                    <span x-text="item.process"></span>
                                </div>
                            </div>
                            <button type="button"
                                    @click="removeItem(idx)"
                                    class="text-slate-400 hover:text-red-500 p-1 transition-colors"
                                    title="Hapus item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Service Selector Box (Latar Hijau Lembut) -->
            <div class="bg-[#ECFDF5] border border-emerald-200/80 rounded-2xl p-4 space-y-3.5">
                <!-- Pill Toggle Tabs (Kiloan vs Satuan) -->
                <div class="grid grid-cols-2 gap-2 p-1 bg-emerald-100/70 rounded-full text-xs font-bold">
                    <button type="button"
                            @click="activeTab = 'kiloan'; selectedPackage = 'Cuci Kering Lipat'"
                            :class="activeTab === 'kiloan' ? 'bg-[#0B1F3A] text-white shadow-xs' : 'bg-transparent text-slate-700 hover:text-slate-900'"
                            class="py-1.5 rounded-full text-center transition-all">
                        Kiloan
                    </button>
                    <button type="button"
                            @click="activeTab = 'satuan'; selectedPackage = 'Bed Cover dan Linen'"
                            :class="activeTab === 'satuan' ? 'bg-[#0B1F3A] text-white shadow-xs' : 'bg-transparent text-slate-700 hover:text-slate-900'"
                            class="py-1.5 rounded-full text-center transition-all">
                        Satuan
                    </button>
                </div>

                <!-- 2-Column Grid Inputs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <!-- Paket Kiloan / Satuan -->
                    <div>
                        <label class="block font-bold text-[#0B1F3A] mb-1" x-text="activeTab === 'kiloan' ? 'Paket kiloan' : 'Paket satuan'"></label>
                        <select x-model="selectedPackage" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium text-[#0B1F3A] focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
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
                                    <option value="Baby Stroller & Car Seat">Baby Stroller & Car Seat</option>
                                    <option value="Tas & Koper">Tas & Koper</option>
                                    <option value="Gorden">Gorden</option>
                                    <option value="Karpet">Karpet</option>
                                    <option value="Handuk">Handuk</option>
                                </optgroup>
                            </template>
                        </select>
                    </div>

                    <!-- Kecepatan Layanan -->
                    <div>
                        <label class="block font-bold text-[#0B1F3A] mb-1">Kecepatan layanan</label>
                        <select x-model="selectedSpeed" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium text-[#0B1F3A] focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
                            <option value="Reguler (3 Hari)">Reguler (3 Hari)</option>
                            <option value="One Day (24 Jam)">One Day (24 Jam)</option>
                            <option value="Express (6 Jam)">Express (6 Jam)</option>
                            <option value="Quick (3 Jam)">Quick (3 Jam)</option>
                        </select>
                    </div>

                    <!-- Jumlah Kantong / Pcs -->
                    <div>
                        <label class="block font-bold text-[#0B1F3A] mb-1" x-text="activeTab === 'kiloan' ? 'Jumlah kantong' : 'Jumlah pcs'"></label>
                        <input type="number" min="1" x-model="selectedQty" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1F3A] focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
                    </div>

                    <!-- Proses Cuci -->
                    <div>
                        <label class="block font-bold text-[#0B1F3A] mb-1">Proses cuci</label>
                        <select x-model="selectedProcess" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs font-medium text-[#0B1F3A] focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
                            <option value="Gabung">Gabung</option>
                            <option value="Pisah">Pisah</option>
                        </select>
                    </div>
                </div>

                <!-- Tombol Hijau Emerald: Masukkan ke Keranjang -->
                <button type="button"
                        @click="addItem()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#16A34A] hover:bg-[#15803D] active:scale-95 text-white font-bold text-xs shadow-xs transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>Masukkan ke keranjang</span>
                </button>
            </div>

            <!-- Item Lain (tulis bebas) -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                    Item lain <span class="text-slate-400 font-normal">(tulis bebas, jika ada)</span>
                </label>
                <input type="text"
                       x-model="otherItems"
                       placeholder="Cth: karpet, stroller"
                       class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
            </div>

            <!-- Jika Cucian Selesai -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                    Jika cucian selesai
                </label>
                <div class="relative">
                    <select x-model="completionAction"
                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs font-medium text-[#0B1F3A] focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A] appearance-none">
                        <option value="Langsung Kirim">Langsung Kirim</option>
                        <option value="Ambil Sendiri di Outlet">Ambil Sendiri di Outlet</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">
                    Catatan: Jika pilih <strong>Langsung Kirim</strong>, mohon pastikan ada orang di lokasi.
                </p>
            </div>

            <!-- Catatan (opsional) -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                    Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea x-model="notes"
                          rows="2"
                          placeholder="Cth: tanpa parfum"
                          class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]"></textarea>
            </div>

            <!-- Tombol Lanjut: Isi Identitas -->
            <button type="button"
                    @click="goToStep2()"
                    class="w-full py-3.5 rounded-2xl bg-[#EAB308] hover:bg-yellow-400 active:scale-[0.99] text-[#0B1F3A] font-extrabold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                <span>Lanjut: isi identitas</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>


        <!-- ============================================== -->
        <!-- TAHAP 2: IDENTITAS                            -->
        <!-- ============================================== -->
        <div x-show="step === 2" class="space-y-4">
            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                    Nama lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       x-model="customerName"
                       placeholder="Masukkan nama lengkap Anda"
                       class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
            </div>

            <!-- Alamat Jemput -->
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                    Alamat jemput (termasuk no. kamar) <span class="text-rose-500">*</span>
                </label>
                <textarea x-model="pickupAddress"
                          rows="3"
                          placeholder="Cth: Jl. Srikandi No. 12, Kamar Kost B3"
                          class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]"></textarea>
            </div>

            <!-- 2-Col Grid: No. WhatsApp & Waktu Jemput -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                        No. WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel"
                           x-model="customerWhatsapp"
                           placeholder="08123456789"
                           class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#0B1F3A] mb-1">
                        Waktu jemput <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           x-model="pickupTime"
                           placeholder="Cth: hari ini jam 15.00"
                           class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs text-[#0B1F3A] placeholder:text-slate-400 focus:outline-hidden focus:ring-1 focus:ring-[#0B1F3A]">
                </div>
            </div>

            <!-- Baris Tombol: Kembali & Lanjut -->
            <div class="pt-2 flex items-center gap-3">
                <button type="button"
                        @click="step = 1"
                        class="px-5 py-3.5 rounded-2xl bg-white border border-slate-300 hover:bg-slate-50 text-[#0B1F3A] font-bold text-xs transition-colors">
                    Kembali
                </button>
                <button type="button"
                        @click="goToStep3()"
                        class="flex-1 py-3.5 rounded-2xl bg-[#EAB308] hover:bg-yellow-400 active:scale-[0.99] text-[#0B1F3A] font-extrabold text-sm shadow-md transition-all flex items-center justify-center gap-2">
                    <span>Lanjut: cek pesanan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>


        <!-- ============================================== -->
        <!-- TAHAP 3: CEK DAN KIRIM                       -->
        <!-- ============================================== -->
        <div x-show="step === 3" class="space-y-5">
            <h3 class="text-xl sm:text-2xl font-black font-serif text-[#0B1F3A]">
                Cek pesananmu
            </h3>

            <!-- Ringkasan Rapi Garis Putus-Putus -->
            <div class="space-y-2.5 text-xs text-slate-600">
                <!-- Rincian Layanan -->
                <template x-for="(item, idx) in cart" :key="idx">
                    <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                        <span class="text-slate-500 whitespace-nowrap" x-text="'Layanan ' + (idx + 1)"></span>
                        <span class="font-extrabold text-[#0B1F3A] text-right"
                              x-text="item.name + ' · ' + item.speed + ' · ' + item.qty + ' ' + item.unit + ' · ' + item.process"></span>
                    </div>
                </template>

                <div x-show="otherItems" class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Item lain</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="otherItems"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Outlet</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="selectedOutlet.name"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Jika cucian selesai</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="completionAction"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Nama</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="customerName"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Alamat jemput</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="pickupAddress"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">WhatsApp</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="customerWhatsapp"></span>
                </div>

                <div class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Waktu jemput</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="pickupTime"></span>
                </div>

                <div x-show="notes" class="pb-2.5 border-b border-dashed border-slate-300 flex justify-between items-start gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Catatan</span>
                    <span class="font-extrabold text-[#0B1F3A] text-right" x-text="notes"></span>
                </div>
            </div>

            <!-- Info Box -->
            <p class="text-xs text-slate-500 leading-relaxed">
                Pesanan dikirim lewat WhatsApp ke admin NW Express Laundry. Harga dan jadwal dikonfirmasi di sana.
            </p>

            <!-- Checkbox Terms -->
            <label class="flex items-start gap-2.5 cursor-pointer text-xs text-[#0B1F3A]">
                <input type="checkbox"
                       x-model="agreedTerms"
                       class="mt-0.5 rounded border-slate-300 text-[#0B1F3A] focus:ring-[#EAB308]">
                <span>Saya sudah membaca dan menyetujui <span class="font-bold underline text-[#0284C7]">Syarat & Ketentuan</span> yang berlaku.</span>
            </label>

            <!-- Baris Tombol: Kembali & Kirim lewat WhatsApp -->
            <div class="pt-2 flex items-center gap-3">
                <button type="button"
                        @click="step = 2"
                        class="px-5 py-3.5 rounded-2xl bg-white border border-slate-300 hover:bg-slate-50 text-[#0B1F3A] font-bold text-xs transition-colors">
                    Kembali
                </button>
                <button type="button"
                        @click="submitOrder()"
                        :disabled="!agreedTerms || isSubmitting"
                        :class="!agreedTerms || isSubmitting ? 'opacity-50 cursor-not-allowed bg-amber-200' : 'bg-[#EAB308] hover:bg-yellow-400 active:scale-[0.99] shadow-md'"
                        class="flex-1 py-3.5 rounded-2xl text-[#0B1F3A] font-extrabold text-sm transition-all flex items-center justify-center gap-2">
                    <span x-show="!isSubmitting">Kirim lewat WhatsApp</span>
                    <span x-show="isSubmitting">Menyimpan Pesanan...</span>
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                </button>
            </div>
        </div>

    </div>
</div>
