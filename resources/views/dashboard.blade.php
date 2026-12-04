@extends('layouts.app')

@section('title', 'Beranda')
@section('breadcrumb', 'Beranda')

@section('content')
@php
    $filterTersedia = function ($item) {
        $status = strtolower(trim($item->status ?? ''));
        $isPemeliharaan = str_contains($status, 'pemeliharaan') || in_array($status, ['maintenance', 'tidak tersedia', 'nonaktif'], true);
        $isTersedia = $status === '' || str_contains($status, 'tersedia') || (defined('\App\Models\Ruangan::STATUS_TERSEDIA') && $item->status === \App\Models\Ruangan::STATUS_TERSEDIA);
        return !$isPemeliharaan && $isTersedia;
    };

    $dariController = isset($ruangans) ? collect($ruangans)->filter($filterTersedia) : collect();

    // Jika data dari controller kurang dari 6 (misalnya sudah di-limit 3 di controller), ambil langsung dari model Ruangan
    $sumberRuangan = $dariController->count() >= 6
        ? $dariController
        : \App\Models\Ruangan::orderBy('id', 'asc')->get()->filter($filterTersedia);

    $ruanganTersedia = $sumberRuangan
        ->sortBy('id')
        ->take(6)
        ->values();

    $barisPertama = $ruanganTersedia->slice(0, 3);
    $barisKedua = $ruanganTersedia->slice(3, 3);
@endphp

<div class="space-y-6">
    <!-- Top Bar Link Helpdesk Vokasi -->
    <div class="flex items-center justify-end">
        <button
            type="button"
            id="openHelpdeskBtn"
            class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50/70 px-3.5 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100 transition cursor-pointer"
        >
            <span>Hubungi Helpdesk Vokasi</span>
            <span>&rarr;</span>
        </button>
    </div>

    <!-- Banner Sambutan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 px-6 py-7 sm:px-8 text-white shadow-sm">
        <div class="relative z-10 max-w-2xl">
            <div class="text-xs font-medium text-blue-200/80 mb-2">
                SIPLUS <span class="mx-1.5">&rsaquo;</span> <span class="text-white font-semibold">Beranda</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat Datang di SIPLUS</h1>
            <p class="mt-2 text-sm text-slate-200/90 leading-relaxed">
                Sistem Peminjaman Ruang Kuliah Fakultas Vokasi UNAIR Gedung A, B, &amp; C. Kelola jadwal perkuliahan dan kegiatan akademik secara terintegrasi.
            </p>
        </div>
    </div>

    <!-- Pencarian & Filter Gedung -->
    <div class="bg-white border border-slate-200 rounded-2xl p-3 shadow-sm flex flex-col md:flex-row items-stretch md:items-center gap-3">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                </svg>
            </span>
            <input
                id="searchRuangan"
                type="text"
                placeholder="Cari kode ruang, nama ruangan, lokasi, atau kapasitas..."
                class="w-full rounded-xl border border-transparent bg-slate-50/70 py-2.5 pl-10 pr-4 text-sm text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:bg-white focus:outline-none transition"
            >
        </div>

        <div class="flex flex-wrap items-center gap-1.5" id="filterGedungGroup">
            <button type="button" data-gedung="all" class="gedung-btn rounded-xl bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition cursor-pointer">
                Semua
            </button>
            <button type="button" data-gedung="a" class="gedung-btn rounded-xl bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer">
                Gedung A
            </button>
            <button type="button" data-gedung="b" class="gedung-btn rounded-xl bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer">
                Gedung B
            </button>
            <button type="button" data-gedung="c" class="gedung-btn rounded-xl bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer">
                Gedung C
            </button>
        </div>
    </div>

    <!-- Daftar Ruangan Tersedia (Maks 6, 2 Baris x 3 Kolom) -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">Ruangan Tersedia untuk Diajukan</h2>
            <a href="{{ route('ruangan.index') }}" class="text-xs sm:text-sm font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                <span>Lihat Semua Ruangan</span>
                <span>&rsaquo;</span>
            </a>
        </div>

        @if ($ruanganTersedia->isEmpty())
            <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
                <p class="text-sm font-bold text-slate-800">Belum ada ruangan berstatus tersedia.</p>
                <p class="text-xs text-slate-500 mt-1">Semua ruangan sedang dalam status pemeliharaan atau belum ditambahkan.</p>
            </div>
        @else
            <!-- Baris 1 (3 Kelas) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($barisPertama as $ruangan)
                    @php
                        $lokasiText = $ruangan->lokasi ?? 'Gedung A · Lantai 1';
                        preg_match('/gedung\s*([a-z0-9]+)/i', $lokasiText, $matchGedung);
                        $gedungKey = strtolower($matchGedung[1] ?? 'a');
                        $namaRuangan = $ruangan->nama_ruangan ?? $ruangan->nama_ruang ?? 'Ruang Kuliah';
                    @endphp
                    <div
                        data-card-ruangan
                        data-gedung="{{ $gedungKey }}"
                        data-search="{{ strtolower(($ruangan->kode_ruang ?? '') . ' ' . $namaRuangan . ' ' . $lokasiText . ' ' . ($ruangan->kapasitas ?? '')) }}"
                        class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-blue-300 transition"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="rounded-md bg-blue-50 px-2.5 py-1 text-[11px] font-bold uppercase text-blue-600">
                                    {{ $ruangan->kode_ruang ?? ('GEDUNG ' . strtoupper($gedungKey)) }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Tersedia
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900">
                                {{ $namaRuangan }}
                            </h3>
                            <p class="mt-1 text-xs font-medium text-slate-500">
                                {{ $lokasiText }}
                            </p>
                            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                                Kapasitas {{ $ruangan->kapasitas ?? '-' }} Kursi
                            </p>
                        </div>

                        <a
                            href="{{ route('peminjaman.create', ['ruangan_id' => $ruangan->id]) }}"
                            class="mt-5 w-full rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-center text-xs font-semibold text-white transition inline-flex items-center justify-center gap-1.5"
                        >
                            <span>Ajukan Pinjam</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Baris 2 (Lanjutan di Bawah: 2 Ruangan Tersisa Jika Total 5) -->
            @if ($barisKedua->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($barisKedua as $ruangan)
                        @php
                            $lokasiText = $ruangan->lokasi ?? 'Gedung A · Lantai 1';
                            preg_match('/gedung\s*([a-z0-9]+)/i', $lokasiText, $matchGedung);
                            $gedungKey = strtolower($matchGedung[1] ?? 'a');
                            $namaRuangan = $ruangan->nama_ruangan ?? $ruangan->nama_ruang ?? 'Ruang Kuliah';
                        @endphp
                        <div
                            data-card-ruangan
                            data-gedung="{{ $gedungKey }}"
                            data-search="{{ strtolower(($ruangan->kode_ruang ?? '') . ' ' . $namaRuangan . ' ' . $lokasiText . ' ' . ($ruangan->kapasitas ?? '')) }}"
                            class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-blue-300 transition"
                        >
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="rounded-md bg-blue-50 px-2.5 py-1 text-[11px] font-bold uppercase text-blue-600">
                                        {{ $ruangan->kode_ruang ?? ('GEDUNG ' . strtoupper($gedungKey)) }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-slate-900">
                                    {{ $namaRuangan }}
                                </h3>
                                <p class="mt-1 text-xs font-medium text-slate-500">
                                    {{ $lokasiText }}
                                </p>
                                <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                                    Kapasitas {{ $ruangan->kapasitas ?? '-' }} Kursi
                                </p>
                            </div>

                            <a
                                href="{{ route('peminjaman.create', ['ruangan_id' => $ruangan->id]) }}"
                                class="mt-5 w-full rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-center text-xs font-semibold text-white transition inline-flex items-center justify-center gap-1.5"
                            >
                                <span>Ajukan Pinjam</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
</div>

<!-- Modal / Chat Helpdesk Vokasi -->
<div id="helpdeskModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-[1px]">
    <div class="w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl flex flex-col max-h-[88vh]">
        <!-- Header Chat -->
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <button type="button" id="closeHelpdeskBtn" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition cursor-pointer" aria-label="Tutup">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div class="text-center">
                <p class="text-sm font-extrabold tracking-wide text-blue-700">HELPDESK VOKASI</p>
                <p class="text-[11px] text-slate-400">Asisten Peminjaman Ruang SIPLUS</p>
            </div>
            <span class="w-7"></span>
        </div>

        <!-- Isi Chat & Topik Cepat -->
        <div id="helpdeskMessages" class="flex-1 overflow-y-auto px-5 py-5 space-y-4 text-center">
            <p class="mx-auto max-w-xs text-xs leading-relaxed text-slate-600">
                Hai, aku asisten <strong class="text-slate-800">Helpdesk Vokasi</strong> untuk segala info layanan di <strong class="text-slate-800">SIPLUS</strong>. Kamu bisa tanya soal alur peminjaman ruangan, cek status pengajuan, hingga jadwal kuliah.
            </p>
            <p class="text-xs font-medium text-slate-700">Mau mulai? Tanya saja atau pilih topik berikut.</p>

            <div class="space-y-2.5 text-left" id="helpdeskQuickTopics">
                <button
                    type="button"
                    data-topic="Bagaimana cara mengajukan peminjaman ruangan?"
                    class="helpdesk-topic w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs font-medium text-slate-700 shadow-2xs hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer"
                >
                    Bagaimana cara mengajukan peminjaman ruangan?
                </button>
                <button
                    type="button"
                    data-topic="Bagaimana cara cek status peminjaman saya?"
                    class="helpdesk-topic w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs font-medium text-slate-700 shadow-2xs hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer"
                >
                    Bagaimana cara cek status peminjaman saya?
                </button>
                <button
                    type="button"
                    data-topic="Bagaimana jika jadwal bentrok atau ruangan sedang pemeliharaan?"
                    class="helpdesk-topic w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs font-medium text-slate-700 shadow-2xs hover:border-blue-300 hover:bg-blue-50/40 transition cursor-pointer"
                >
                    Bagaimana jika jadwal bentrok atau ruangan pemeliharaan?
                </button>
            </div>

            <div class="rounded-2xl bg-sky-50/90 px-4 py-3 text-left text-[11px] leading-relaxed text-slate-600">
                Layanan bantuan peminjaman ruang Fakultas Vokasi UNAIR melayani pertanyaan terkait pengajuan ruang, status verifikasi pengelola, dan ketersediaan jadwal.
            </div>
        </div>

        <!-- Input Chat -->
        <form id="helpdeskForm" class="border-t border-slate-100 bg-white p-3.5">
            <div class="flex items-center gap-2">
                <input
                    id="helpdeskInput"
                    type="text"
                    maxlength="500"
                    placeholder="Tanyakan apa saja soal peminjaman & status..."
                    class="flex-1 rounded-full bg-slate-100 px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                >
                <button
                    type="submit"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white hover:bg-blue-700 transition cursor-pointer"
                    aria-label="Kirim"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                    </svg>
                </button>
            </div>
            <div class="mt-1 px-2 text-left text-[10px] text-slate-400">
                <span id="helpdeskCharCount">0</span>/500
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const searchInput = document.getElementById('searchRuangan');
        const buttons = document.querySelectorAll('.gedung-btn');
        const cards = document.querySelectorAll('[data-card-ruangan]');
        let activeGedung = 'all';

        function filterCards() {
            const keyword = (searchInput?.value || '').trim().toLowerCase();

            cards.forEach((card) => {
                const gedung = (card.getAttribute('data-gedung') || '').toLowerCase();
                const searchText = (card.getAttribute('data-search') || '').toLowerCase();

                const matchGedung = activeGedung === 'all' || gedung === activeGedung;
                const matchKeyword = !keyword || searchText.includes(keyword);

                card.classList.toggle('hidden', !(matchGedung && matchKeyword));
            });
        }

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeGedung = btn.getAttribute('data-gedung') || 'all';

                buttons.forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('bg-blue-600', isActive);
                    b.classList.toggle('text-white', isActive);
                    b.classList.toggle('shadow-sm', isActive);
                    b.classList.toggle('bg-slate-50', !isActive);
                    b.classList.toggle('text-slate-600', !isActive);
                    b.classList.toggle('hover:bg-slate-100', !isActive);
                });

                filterCards();
            });
        });

        searchInput?.addEventListener('input', filterCards);

        // Helpdesk Modal & Chat Logic
        const modal = document.getElementById('helpdeskModal');
        const openBtn = document.getElementById('openHelpdeskBtn');
        const closeBtn = document.getElementById('closeHelpdeskBtn');
        const messagesBox = document.getElementById('helpdeskMessages');
        const form = document.getElementById('helpdeskForm');
        const input = document.getElementById('helpdeskInput');
        const charCount = document.getElementById('helpdeskCharCount');
        const topicButtons = document.querySelectorAll('.helpdesk-topic');

        function openModal() {
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
            input?.focus();
        }

        function closeModal() {
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        }

        function replyForQuestion(text) {
            const q = text.toLowerCase();
            if (q.includes('status')) {
                return 'Kamu bisa memantau status pengajuan peminjaman (menunggu verifikasi, disetujui, atau ditolak) melalui menu Status Peminjaman di sidebar kiri.';
            }
            if (q.includes('ajukan') || q.includes('peminjaman') || q.includes('pinjam')) {
                return 'Pilih ruangan yang berstatus Tersedia di beranda atau menu Ruangan, lalu klik Ajukan Pinjam dan lengkapi detail jadwal serta keperluan kegiatan.';
            }
            if (q.includes('bentrok') || q.includes('pemeliharaan') || q.includes('jadwal')) {
                return 'Cek ketersediaan waktu pada Kalender Ruangan terlebih dahulu. Ruangan berstatus pemeliharaan tidak dapat diajukan sampai proses perawatan selesai.';
            }
            return 'Pertanyaan kamu terkait peminjaman atau status ruangan sudah tercatat. Silakan cek menu Status Peminjaman atau Kalender Ruangan untuk detail jadwal terbaru.';
        }

        function appendBubble(text, sender) {
            if (!messagesBox) return;
            const wrapper = document.createElement('div');
            wrapper.className = sender === 'user' ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = sender === 'user'
                ? 'max-w-[82%] rounded-2xl rounded-br-sm bg-blue-600 px-3.5 py-2.5 text-left text-xs text-white'
                : 'max-w-[82%] rounded-2xl rounded-bl-sm bg-slate-100 px-3.5 py-2.5 text-left text-xs text-slate-700 leading-relaxed';
            bubble.textContent = text;

            wrapper.appendChild(bubble);
            messagesBox.appendChild(wrapper);
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }

        function sendQuestion(text) {
            const clean = (text || '').trim();
            if (!clean) return;

            appendBubble(clean, 'user');
            appendBubble(replyForQuestion(clean), 'bot');

            if (input) {
                input.value = '';
                if (charCount) charCount.textContent = '0';
            }
        }

        openBtn?.addEventListener('click', openModal);
        closeBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        input?.addEventListener('input', () => {
            if (charCount) charCount.textContent = String(input.value.length);
        });

        topicButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                sendQuestion(btn.getAttribute('data-topic') || btn.textContent || '');
            });
        });

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            sendQuestion(input?.value || '');
        });
    })();
</script>
@endsection