@extends('layouts.app')

@section('title', 'Checkout - ' . $produk->nama_produk)

@section('content')
    @php
        $isFisik = $produk->tipe_produk === 'fisik';
        $isJasa = $produk->tipe_produk === 'jasa';
        $customChecked = $isJasa || (bool) old('pakai_custom');
    @endphp

    <section class="mx-auto max-w-4xl px-4 pb-20 pt-28 sm:px-6">
        <a href="{{ route('karya.show', $produk->id) }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
            Kembali ke Detail Karya
        </a>

        <div class="mt-4 grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                        Checkout Langsung
                    </p>
                    <h1 class="mt-2 text-2xl font-semibold text-stone-900">
                        Detail Pemesanan
                    </h1>

                    @if ($errors->any())
                        <div role="alert" class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="checkout-form" action="{{ route('checkout.store', $produk->id) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf

                        @if ($isFisik)
                            <div>
                                <label for="qty" class="mb-1.5 block text-sm font-medium text-stone-800">
                                    Jumlah Unit (Stok tersedia: {{ $produk->stok }})
                                </label>
                                <input
                                    id="qty"
                                    name="qty"
                                    type="number"
                                    min="1"
                                    max="{{ max(1, $produk->stok) }}"
                                    value="{{ old('qty', 1) }}"
                                    required
                                    class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
                                />
                            </div>

                            <div>
                                <label for="no_hp_penerima" class="mb-1.5 block text-sm font-medium text-stone-800">
                                    Nomor HP / WhatsApp Penerima
                                </label>
                                <input
                                    id="no_hp_penerima"
                                    name="no_hp_penerima"
                                    type="tel"
                                    value="{{ old('no_hp_penerima', $user->no_hp) }}"
                                    required
                                    class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
                                    placeholder="08xxxxxxxxxx"
                                />
                            </div>

                            <div>
                                <label for="alamat_pengiriman" class="mb-1.5 block text-sm font-medium text-stone-800">
                                    Alamat Pengiriman Lengkap
                                </label>
                                <textarea
                                    id="alamat_pengiriman"
                                    name="alamat_pengiriman"
                                    rows="3"
                                    required
                                    class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-500"
                                    placeholder="Jalan, nomor rumah, kecamatan, kota, dan patokan pengiriman"
                                >{{ old('alamat_pengiriman') }}</textarea>
                            </div>
                        @else
                            <input type="hidden" name="qty" value="1" />
                            <div>
                                <label for="no_hp_penerima" class="mb-1.5 block text-sm font-medium text-stone-800">
                                    Nomor HP / WhatsApp Kontak
                                </label>
                                <input
                                    id="no_hp_penerima"
                                    name="no_hp_penerima"
                                    type="tel"
                                    value="{{ old('no_hp_penerima', $user->no_hp) }}"
                                    class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
                                    placeholder="08xxxxxxxxxx"
                                />
                            </div>
                        @endif

                        <div>
                            <label for="catatan_pembeli" class="mb-1.5 block text-sm font-medium text-stone-800">
                                Catatan Pembeli (Opsional)
                            </label>
                            <textarea
                                id="catatan_pembeli"
                                name="catatan_pembeli"
                                rows="2"
                                class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-500"
                                placeholder="Catatan tambahan untuk tim TEFA jurusan"
                            >{{ old('catatan_pembeli') }}</textarea>
                        </div>

                        <div class="border-t border-stone-200 pt-5">
                            @if ($isJasa)
                                <input type="hidden" name="pakai_custom" value="1" />
                                <p class="text-sm font-semibold text-stone-900">
                                    Brief Layanan Custom ({{ $produk->jurusan?->kode_jurusan }})
                                </p>
                                <p class="mt-1 text-xs text-stone-600">
                                    Produk jasa menyertakan brief kebutuhan proyek dalam satu transaksi pembayaran.
                                </p>
                            @else
                                <label for="pakai_custom" class="inline-flex min-h-[44px] items-center gap-2.5 text-sm font-medium text-stone-800">
                                    <input
                                        id="pakai_custom"
                                        name="pakai_custom"
                                        type="checkbox"
                                        value="1"
                                        {{ $customChecked ? 'checked' : '' }}
                                        class="h-4 w-4 rounded border-stone-300 bg-white accent-orange-600"
                                    />
                                    <span>Tambahkan permintaan custom (opsional)</span>
                                </label>
                            @endif

                            <div id="custom-order-fields" class="{{ $customChecked ? '' : 'hidden' }} mt-4 space-y-4 rounded-xl border border-stone-200 bg-stone-50 p-4">
                                <div>
                                    <label for="title" class="mb-1.5 block text-sm font-medium text-stone-800">
                                        Judul Kebutuhan Custom
                                    </label>
                                    <input
                                        id="title"
                                        name="title"
                                        type="text"
                                        value="{{ old('title', $isJasa ? $produk->nama_produk : '') }}"
                                        {{ $customChecked ? 'required' : '' }}
                                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                                        placeholder="Contoh: Website Company Profile UMKM"
                                    />
                                </div>

                                <div>
                                    <label for="tipe_layanan" class="mb-1.5 block text-sm font-medium text-stone-800">
                                        Jenis Layanan / Kustomisasi
                                    </label>
                                    <input
                                        id="tipe_layanan"
                                        name="tipe_layanan"
                                        type="text"
                                        value="{{ old('tipe_layanan', $isJasa ? $produk->nama_produk : 'Kustomisasi Produk') }}"
                                        {{ $customChecked ? 'required' : '' }}
                                        class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900 placeholder:text-stone-500"
                                        placeholder="Contoh: Desain Kemasan / Pengembangan Web"
                                    />
                                </div>

                                <div>
                                    <label for="deskripsi_kebutuhan" class="mb-1.5 block text-sm font-medium text-stone-800">
                                        Deskripsi Kebutuhan
                                    </label>
                                    <textarea
                                        id="deskripsi_kebutuhan"
                                        name="deskripsi_kebutuhan"
                                        rows="3"
                                        {{ $customChecked ? 'required' : '' }}
                                        class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-500"
                                        placeholder="Jelaskan warna, teks, fitur, atau spesifikasi yang diinginkan"
                                    >{{ old('deskripsi_kebutuhan') }}</textarea>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="deadline" class="mb-1.5 block text-sm font-medium text-stone-800">
                                            Target Selesai (Opsional)
                                        </label>
                                        <input
                                            id="deadline"
                                            name="deadline"
                                            type="date"
                                            value="{{ old('deadline') }}"
                                            class="min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3.5 text-sm text-stone-900"
                                        />
                                    </div>
                                    <div>
                                        <label for="file_referensi" class="mb-1.5 block text-sm font-medium text-stone-800">
                                            File Referensi (Opsional, maks 5MB)
                                        </label>
                                        <input
                                            id="file_referensi"
                                            name="file_referensi"
                                            type="file"
                                            accept=".pdf,.jpg,.jpeg,.png,.zip"
                                            class="block min-h-[44px] w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs text-stone-600 file:mr-3 file:rounded-md file:border-0 file:bg-orange-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-orange-700 hover:file:bg-orange-100"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button
                            id="checkout-submit-btn"
                            type="submit"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800 disabled:opacity-60"
                        >
                            Lanjut ke Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <h2 class="text-base font-semibold text-stone-900">Ringkasan Karya</h2>
                    <div class="mt-4 space-y-3 border-b border-stone-200 pb-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Karya</span>
                            <span class="text-right font-medium text-stone-900">{{ $produk->nama_produk }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Jurusan</span>
                            <span class="font-semibold text-orange-700">{{ $produk->jurusan?->kode_jurusan }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Tipe</span>
                            <span class="font-medium uppercase text-stone-800">{{ $produk->tipe_produk }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Harga Satuan</span>
                            <span class="font-medium text-stone-900">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm font-medium text-stone-700">Total Pembayaran</span>
                        <span id="checkout-total-display" class="text-xl font-bold text-orange-600">
                            Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const customToggle = document.getElementById('pakai_custom');
                const customBox = document.getElementById('custom-order-fields');
                const customRequiredIds = ['title', 'tipe_layanan', 'deskripsi_kebutuhan'];

                if (customToggle && customBox) {
                    const syncCustomFields = () => {
                        const active = customToggle.checked;
                        customBox.classList.toggle('hidden', !active);
                        customRequiredIds.forEach((id) => {
                            const el = document.getElementById(id);
                            if (el) el.required = active;
                        });
                    };
                    customToggle.addEventListener('change', syncCustomFields);
                }

                const qtyInput = document.getElementById('qty');
                const totalDisplay = document.getElementById('checkout-total-display');
                const unitPrice = {{ (float) $produk->harga }};

                if (qtyInput && totalDisplay) {
                    qtyInput.addEventListener('input', () => {
                        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                        totalDisplay.textContent = new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            maximumFractionDigits: 0,
                        }).format(qty * unitPrice);
                    });
                }

                const form = document.getElementById('checkout-form');
                const submitBtn = document.getElementById('checkout-submit-btn');
                if (form && submitBtn) {
                    form.addEventListener('submit', () => {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Memproses Token Midtrans...';
                    });
                }
            });
        </script>
    @endpush
@endsection
