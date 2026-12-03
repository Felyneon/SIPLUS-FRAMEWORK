
@extends('layouts.app')

@section('title', 'Pemindaian QR')
@section('breadcrumb', 'Pemindaian QR')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Validasi Kehadiran
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Pindai QR Code mahasiswa untuk mencatat kehadiran peminjaman ruangan.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div id="reader" class="mx-auto max-w-lg"></div>

        <div id="result" class="mt-5 hidden rounded-xl p-4 text-sm"></div>

        <button type="button"
                id="startScanner"
                class="mt-5 w-full rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white hover:bg-blue-700">
            Mulai Pemindaian
        </button>

        <button type="button"
                id="stopScanner"
                class="mt-3 hidden w-full rounded-xl bg-slate-100 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-200">
            Hentikan Pemindaian
        </button>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    const scanner = new Html5Qrcode("reader");
    const resultBox = document.getElementById("result");
    const startButton = document.getElementById("startScanner");
    const stopButton = document.getElementById("stopScanner");

    let processing = false;

    function showResult(message, success) {
        resultBox.classList.remove(
            'hidden',
            'bg-green-50',
            'text-green-700',
            'bg-red-50',
            'text-red-700'
        );

        resultBox.classList.add(
            success ? 'bg-green-50' : 'bg-red-50',
            success ? 'text-green-700' : 'text-red-700'
        );

        resultBox.textContent = message;
    }

    async function processQr(decodedText) {
        if (processing) return;

        processing = true;

        try {
            const response = await fetch(
                @json(route('admin.qr.checkin')),
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({
                        token: decodedText.trim()
                    })
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                showResult(data.message || 'QR Code tidak valid.', false);
            } else {
                const info = data.data;

                showResult(
                    `${data.message} Mahasiswa: ${info.mahasiswa}. Ruangan: ${info.ruangan}. Waktu: ${info.waktu_check_in}.`,
                    true
                );
            }
        } catch (error) {
            showResult('Terjadi kesalahan saat menghubungi server.', false);
        } finally {
            processing = false;
        }
    }

    startButton.addEventListener('click', async () => {
        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                processQr
            );

            startButton.classList.add('hidden');
            stopButton.classList.remove('hidden');
        } catch (error) {
            showResult(
                'Kamera tidak dapat diakses. Periksa izin kamera browser.',
                false
            );
        }
    });

    stopButton.addEventListener('click', async () => {
        if (scanner.isScanning) {
            await scanner.stop();
        }

        startButton.classList.remove('hidden');
        stopButton.classList.add('hidden');
    });
</script>
@endsection
