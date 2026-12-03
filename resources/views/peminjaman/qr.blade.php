
@extends('layouts.app')

@section('title', 'QR Code Peminjaman')
@section('breadcrumb', 'QR Code Peminjaman')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            QR Code Peminjaman
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Tunjukkan QR Code ini kepada petugas untuk melakukan check-in.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="text-center">
            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-sm font-semibold text-green-700">
                Peminjaman Disetujui
            </span>

            <h2 class="mt-4 text-xl font-bold text-slate-900">
                {{ $peminjaman->ruangan->nama_ruangan }}
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ $peminjaman->nama_matkul }}
            </p>

            <div class="my-6 flex justify-center">
                <div id="qrcode" class="rounded-xl border border-slate-200 p-4"></div>
            </div>

            <p class="text-sm text-slate-500">
                Jadwal peminjaman
            </p>

            <p class="mt-1 font-semibold text-slate-800">
                {{ $peminjaman->tanggal_mulai->format('d/m/Y H:i') }}
                –
                {{ $peminjaman->tanggal_selesai->format('H:i') }}
            </p>

            @if($peminjaman->checked_in_at)
                <div class="mt-5 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                    Check-in sudah berhasil dilakukan pada
                    <strong>
                        {{ $peminjaman->checked_in_at->format('d/m/Y H:i:s') }}
                    </strong>.
                </div>
            @else
                <p class="mt-5 text-xs text-slate-500">
                    QR Code hanya dapat digunakan satu kali pada rentang jadwal yang berlaku.
                </p>
            @endif

            <a href="{{ route('peminjaman.index') }}"
               class="mt-6 inline-flex rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                Kembali ke Riwayat Peminjaman
            </a>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    new QRCode(document.getElementById("qrcode"), {
        text: @json($peminjaman->qr_token),
        width: 220,
        height: 220,
        correctLevel: QRCode.CorrectLevel.H
    });
</script>
@endsection
