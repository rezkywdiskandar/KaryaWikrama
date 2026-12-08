@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' - KaryaWikrama')

@section('content')
    @php
        $payStatus = $transaksi?->status_pembayaran ?? 'pending';
        $isPending = $payStatus === 'pending';
        $isPaid = $payStatus === 'paid';
    @endphp

    <section class="mx-auto max-w-5xl px-4 pb-20 pt-28 sm:px-6">
        <a href="{{ route('client.pesanan') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-stone-600 transition-colors hover:text-orange-700">
            Kembali ke Pesanan Saya
        </a>

        @if (session('success'))
            <div role="status" class="mt-4 rounded-xl border border-orange-300 bg-orange-50 p-4 text-sm text-orange-900">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mt-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-5 grid gap-8 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-7">
                <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-stone-200 pb-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                                Invoice Pesanan
                            </p>
                            <h1 class="mt-1 text-2xl font-semibold text-stone-900">
                                {{ $order->invoice_number }}
                            </h1>
                            <p class="mt-1 text-xs text-stone-500">
                                Dibuat {{ $order->tanggal_order?->format('d M Y, H:i') }}
                            </p>
                        </div>
                        <span class="rounded-lg border border-orange-200 bg-orange-50 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-orange-700">
                            Order: {{ $order->order_status }}
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ($order->details as $detail)
                            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-stone-200 bg-stone-50 p-4">
                                <div>
                                    <p class="text-xs font-semibold text-orange-700">
                                        {{ $detail->produk?->jurusan?->kode_jurusan ?? 'TEFA' }} | {{ strtoupper($detail->produk?->tipe_produk ?? '-') }}
                                    </p>
                                    <h2 class="mt-1 text-base font-semibold text-stone-900">
                                        {{ $detail->produk?->nama_produk ?? 'Produk' }}
                                    </h2>
                                    <p class="mt-1 text-xs text-stone-600">
                                        {{ $detail->qty }} x Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-base font-semibold text-stone-900">
                                        Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </p>
                                    @if ($isPaid && $detail->produk?->tipe_produk === 'digital' && $detail->produk?->file_produk)
                                        <a href="{{ route('pesanan.download', [$order->invoice_number, $detail->id]) }}" class="mt-2 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-orange-700 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-orange-800">
                                            Unduh Karya Digital
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($order->alamat_pengiriman || $order->catatan_pembeli)
                        <div class="mt-5 space-y-2 border-t border-stone-200 pt-4 text-sm">
                            @if ($order->alamat_pengiriman)
                                <p class="text-stone-800">
                                    <span class="text-stone-500">Alamat Pengiriman:</span> {{ $order->alamat_pengiriman }}
                                </p>
                            @endif
                            @if ($order->no_hp_penerima)
                                <p class="text-stone-800">
                                    <span class="text-stone-500">Kontak Penerima:</span> {{ $order->no_hp_penerima }}
                                </p>
                            @endif
                            @if ($order->catatan_pembeli)
                                <p class="text-stone-800">
                                    <span class="text-stone-500">Catatan:</span> {{ $order->catatan_pembeli }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                @if ($customOrder)
                    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-lg font-semibold text-stone-900">Detail Permintaan Custom</h2>
                            <span class="rounded-md border border-orange-200 bg-orange-50 px-2.5 py-1 text-xs font-semibold uppercase text-orange-700">
                                {{ str_replace('_', ' ', $customOrder->status) }}
                            </span>
                        </div>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div>
                                <dt class="text-xs text-stone-500">Judul Proyek</dt>
                                <dd class="font-medium text-stone-900">{{ $customOrder->title }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-stone-500">Layanan</dt>
                                <dd class="text-stone-800">{{ $customOrder->tipe_layanan }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-stone-500">Deskripsi Kebutuhan</dt>
                                <dd class="whitespace-pre-line text-stone-700">{{ $customOrder->deskripsi_kebutuhan }}</dd>
                            </div>
                            @if ($customOrder->deadline)
                                <div>
                                    <dt class="text-xs text-stone-500">Target Selesai</dt>
                                    <dd class="text-stone-800">{{ $customOrder->deadline->format('d M Y') }}</dd>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-6 border-t border-stone-200 pt-4">
                            <h3 class="text-sm font-semibold text-stone-900">Linimasa Progres Pengerjaan</h3>
                            @if ($customOrder->statusLogs->isEmpty())
                                <p class="mt-2 text-xs text-stone-500">
                                    Belum ada pembaruan progres dari tim TEFA jurusan.
                                </p>
                            @else
                                <ul class="mt-3 space-y-3">
                                    @foreach ($customOrder->statusLogs as $log)
                                        <li class="rounded-xl border border-stone-200 bg-stone-50 p-3.5 text-sm">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-semibold text-stone-900">{{ $log->title }}</span>
                                                <span class="text-xs font-semibold uppercase text-orange-700">{{ $log->status }}</span>
                                            </div>
                                            @if ($log->catatan)
                                                <p class="mt-1 text-xs text-stone-600">{{ $log->catatan }}</p>
                                            @endif
                                            @if ($log->hasil)
                                                <p class="mt-2 text-xs font-medium text-orange-700">Hasil: {{ $log->hasil }}</p>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-5">
                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-orange-700">
                        Midtrans Payment Gateway
                    </p>
                    <h2 class="mt-1 text-xl font-semibold text-stone-900">
                        Status Pembayaran
                    </h2>

                    <div class="mt-4 space-y-3 border-b border-stone-200 pb-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Kode Transaksi</span>
                            <span class="font-mono text-xs text-stone-800">{{ $transaksi?->kode_transaksi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Status</span>
                            <span class="font-semibold uppercase {{ $isPaid ? 'text-orange-700' : 'text-stone-900' }}">
                                {{ $payStatus }}
                            </span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Metode Bayar</span>
                            <span class="uppercase text-stone-800">{{ $transaksi?->payment_type ?? 'Belum dipilih' }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-stone-600">Total Tagihan</span>
                            <span class="text-lg font-bold text-orange-600">
                                Rp {{ number_format((float) ($transaksi?->total_bayar ?? $order->total_harga), 0, ',', '.') }}
                            </span>
                        </div>
                        @if ($transaksi?->tanggal_bayar)
                            <div class="flex justify-between gap-3">
                                <span class="text-stone-600">Waktu Bayar</span>
                                <span class="text-stone-800">{{ $transaksi->tanggal_bayar->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($isPending)
                        <div class="mt-5 space-y-3">
                            @if ($transaksi?->snap_token)
                                @if ($midtransClientKey !== '')
                                    <button
                                        id="midtrans-pay-btn"
                                        type="button"
                                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                                    >
                                        Bayar Sekarang via Midtrans Snap
                                    </button>
                                @elseif ($snapRedirectUrl)
                                    <a
                                        href="{{ $snapRedirectUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800"
                                    >
                                        Lanjutkan Pembayaran
                                    </a>
                                @endif
                            @else
                                <form action="{{ route('pesanan.retry-snap', $order->invoice_number) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-orange-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-orange-800">
                                        Buat Token Pembayaran
                                    </button>
                                </form>
                            @endif

                            <form id="check-status-form" action="{{ route('pesanan.check-status', $order->invoice_number) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-stone-800 transition-colors hover:border-orange-500 hover:text-orange-700">
                                    Cek Status Pembayaran
                                </button>
                            </form>

                            <p class="text-xs leading-relaxed text-stone-600">
                                Setelah menyelesaikan simulasi di Midtrans Sandbox, klik <strong>Cek Status Pembayaran</strong> untuk sinkronisasi langsung di localhost.
                            </p>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </section>

    @if ($isPending && $transaksi?->snap_token && $midtransClientKey !== '')
        @push('scripts')
            <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}" defer></script>
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const payBtn = document.getElementById('midtrans-pay-btn');
                    const statusForm = document.getElementById('check-status-form');
                    if (!payBtn) return;

                    payBtn.addEventListener('click', () => {
                        if (typeof window.snap === 'undefined') {
                            window.location.href = @json($snapRedirectUrl);
                            return;
                        }

                        window.snap.pay(@json($transaksi->snap_token), {
                            onSuccess: () => statusForm && statusForm.submit(),
                            onPending: () => statusForm && statusForm.submit(),
                            onError: () => statusForm && statusForm.submit(),
                            onClose: () => {},
                        });
                    });
                });
            </script>
        @endpush
    @endif
@endsection
