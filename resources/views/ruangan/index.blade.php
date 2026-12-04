@extends('layouts.app')

@section('title', 'Daftar Ruangan')
@section('breadcrumb', 'Ruangan')

@section('content')
@php
    $items = $ruangans ?? [];
    $collection = collect($items);

    $ekstrakGedung = function ($item, string $kodeFallback = ''): string {
        if (! is_object($item) && ! is_array($item)) {
            return 'A';
        }

        $raw = trim((string) (
            data_get($item, 'gedung')
            ?? data_get($item, 'nama_gedung')
            ?? data_get($item, 'kode_gedung')
            ?? data_get($item, 'blok')
            ?? ''
        ));

        if ($raw === '' && $kodeFallback !== '' && preg_match('/^G([ABC])/i', $kodeFallback, $m)) {
            $raw = $m[1];
        }

        $bersih = strtoupper(trim(preg_replace('/^(gedung|gd|building)[\s\-_:]*/i', '', $raw)));

        if (str_starts_with($bersih, 'A')) {
            return 'A';
        }
        if (str_starts_with($bersih, 'B')) {
            return 'B';
        }
        if (str_starts_with($bersih, 'C')) {
            return 'C';
        }

        return $bersih !== '' ? $bersih : 'A';
    };

    $cekTersedia = function ($item): bool {
        if (! is_object($item) && ! is_array($item)) {
            return false;
        }

        $statusVal = strtolower(trim((string) data_get($item, 'status', '')));
        $constTersedia = defined('\App\Models\Ruangan::STATUS_TERSEDIA')
            ? strtolower(trim((string) \App\Models\Ruangan::STATUS_TERSEDIA))
            : 'tersedia';

        return in_array($statusVal, ['tersedia', 'tersedia / aktif', 'aktif', '1', 'true', $constTersedia], true);
    };

    $totalRuangan = $collection->count();
    $tersediaCount = $collection->filter(fn ($item) => $cekTersedia($item))->count();
    $kapasitasTerbesar = (int) ($collection->max(function ($item) {
        return (is_object($item) || is_array($item)) ? (int) data_get($item, 'kapasitas', 0) : 0;
    }) ?? 0);
@endphp

<div id="ruangan-page" class="mx-auto w-full max-w-6xl space-y-5">
    <!-- Header Judul & Search Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Daftar Ruangan</h2>
            <p class="text-xs text-gray-500 mt-1">Daftar inventaris ruang kuliah, laboratorium, dan fasilitas Kampus B Dharmawangsa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            @if(isset($isPengelola) && $isPengelola)
                <a href="{{ route('ruangan.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Ruangan Baru</span>
                </a>
            @endif
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input
                    id="ruangan-search"
                    type="text"
                    placeholder="Cari ruangan atau gedung..."
                    class="w-full pl-9 pr-4 py-2 bg-white border border-gray-200 rounded-xl text-xs text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 shadow-sm"
                >
            </div>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-200/90 rounded-2xl px-5 py-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-500">Total Inventaris</p>
                <p class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $totalRuangan }} Ruangan</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-2xl px-5 py-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-500">Siap Dipinjam</p>
                <p class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $tersediaCount }} Tersedia</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white border border-gray-200/90 rounded-2xl px-5 py-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-500">Kapasitas Terbesar</p>
                <p class="text-lg font-extrabold text-gray-900 mt-0.5">{{ $kapasitasTerbesar > 0 ? $kapasitasTerbesar : 250 }} Kursi</p>
            </div>
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- Filter Gedung / Status -->
    <div class="flex flex-wrap items-center gap-2">
        <button
            type="button"
            data-gedung-btn="semua"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-blue-600 text-white shadow-xs"
        >
            Semua Gedung
        </button>
        <button
            type="button"
            data-gedung-btn="A"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-white text-gray-600 border border-gray-200 hover:bg-gray-50"
        >
            Gedung A
        </button>
        <button
            type="button"
            data-gedung-btn="B"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-white text-gray-600 border border-gray-200 hover:bg-gray-50"
        >
            Gedung B
        </button>
        <button
            type="button"
            data-gedung-btn="C"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-white text-gray-600 border border-gray-200 hover:bg-gray-50"
        >
            Gedung C
        </button>
        <button
            id="btn-hanya-tersedia"
            type="button"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 flex items-center gap-1.5"
        >
            <span id="dot-tersedia" class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            <span>Hanya Tersedia</span>
        </button>
    </div>

    <!-- Grid Kartu Ruangan (Gambar Dikosongkan) -->
    <div id="ruangan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($ruangans ?? [] as $r)
            @php
                $isObjOrArr = is_object($r) || is_array($r);
                $ruanganId = $isObjOrArr ? data_get($r, 'id') : $r;
                $kodeRuang = $isObjOrArr ? trim((string) data_get($r, 'kode_ruang', '')) : '';
                $kodeTampil = $kodeRuang !== '' ? $kodeRuang : ('R-' . ($ruanganId ?? ($loop->index + 1)));

                $namaRuang = $isObjOrArr ? trim((string) data_get($r, 'nama_ruang', '')) : '';
                $namaTampil = $namaRuang !== '' ? $namaRuang : 'Ruang Kuliah';

                $isTersedia = $cekTersedia($r);
                $gedungVal = $ekstrakGedung($r, $kodeTampil);

                $lantaiRaw = $isObjOrArr ? trim((string) data_get($r, 'lantai', '')) : '';
                $lantaiVal = $lantaiRaw !== '' ? preg_replace('/^lantai\s*/i', '', $lantaiRaw) : '1';

                $kapasitasRaw = $isObjOrArr ? (int) data_get($r, 'kapasitas', 0) : 0;
                $kapasitasVal = $kapasitasRaw > 0 ? $kapasitasRaw : 35;

                $fasilitasRaw = $isObjOrArr ? data_get($r, 'fasilitas') : null;
                $fasilitasList = is_array($fasilitasRaw)
                    ? $fasilitasRaw
                    : array_filter(array_map('trim', explode(',', (string) ($fasilitasRaw ?? ''))));

                $searchText = strtolower(implode(' ', [
                    $kodeTampil,
                    $namaTampil,
                    'gedung ' . $gedungVal,
                    $gedungVal,
                    'lantai ' . $lantaiVal,
                    $kapasitasVal . ' kursi',
                    implode(' ', $fasilitasList),
                ]));
            @endphp

            <div
                class="ruangan-card bg-white border border-gray-200/90 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between"
                data-gedung="{{ $gedungVal }}"
                data-tersedia="{{ $isTersedia ? '1' : '0' }}"
                data-search="{{ $searchText }}"
            >
                <div>
                    <!-- Area Gambar Dikosongkan -->
                    <div class="relative h-36 w-full bg-slate-100 border-b border-gray-100 flex items-center justify-center">
                        <span class="px-3 py-1 rounded-lg bg-white border border-gray-200 text-xs font-extrabold text-blue-600 shadow-2xs">
                            {{ $kodeTampil }}
                        </span>

                        <div class="absolute top-3 right-3">
                            @if(!$isTersedia)
                                <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-rose-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span> Pemeliharaan
                                </span>
                            @else
                                <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full border border-emerald-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span> Tersedia / Aktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Ruangan -->
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900 leading-snug">
                                    {{ $namaTampil }}
                                </h3>
                                <p class="text-[11px] text-gray-500 mt-0.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Gedung {{ $gedungVal }} • Lantai {{ $lantaiVal }}</span>
                                </p>
                            </div>

                            @if(isset($isPengelola) && $isPengelola && $ruanganId)
                                <a href="{{ route('ruangan.edit', $ruanganId) }}" title="Edit Ruangan" class="p-1.5 bg-gray-50 hover:bg-blue-50 text-gray-500 hover:text-blue-600 rounded-lg border border-gray-200 transition shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                            @endif
                        </div>

                        <!-- Kapasitas & Fasilitas Ringkas -->
                        <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                            <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $kapasitasVal }} Kursi
                            </span>

                            @foreach($fasilitasList as $fas)
                                <span class="inline-flex items-center bg-gray-50 border border-gray-200/80 text-gray-600 text-[11px] font-medium px-2 py-1 rounded-lg">
                                    {{ $fas }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tombol Bawah Kartu -->
                <div class="px-4 pb-4 pt-1">
                    @if($isTersedia)
                        <a href="{{ route('peminjaman.create', ['ruangan_id' => $ruanganId]) }}" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Ajukan Pinjam</span>
                        </a>
                    @else
                        <button type="button" disabled class="w-full py-2.5 px-4 bg-gray-100 text-gray-400 text-xs font-semibold rounded-xl border border-gray-200/70 flex items-center justify-center gap-1.5 cursor-not-allowed">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Dalam Pemeliharaan</span>
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-gray-200 rounded-2xl py-16 text-center text-gray-400 text-xs italic">
                Belum ada data ruangan yang terdaftar di sistem.
            </div>
        @endforelse
    </div>

    <div id="ruangan-empty-filter" class="hidden bg-white border border-gray-200 rounded-2xl py-12 text-center text-gray-400 text-xs italic">
        Tidak ada ruangan yang cocok dengan filter atau pencarian.
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let gedungAktif = 'semua';
    let hanyaTersedia = false;
    let kataKunci = '';

    const gedungBtns = document.querySelectorAll('[data-gedung-btn]');
    const btnTersedia = document.getElementById('btn-hanya-tersedia');
    const dotTersedia = document.getElementById('dot-tersedia');
    const searchInput = document.getElementById('ruangan-search');
    const cards = document.querySelectorAll('.ruangan-card');
    const emptyFilter = document.getElementById('ruangan-empty-filter');

    const activeClasses = ['bg-blue-600', 'text-white', 'shadow-xs'];
    const inactiveClasses = ['bg-white', 'text-gray-600', 'border', 'border-gray-200', 'hover:bg-gray-50'];

    function sinkronTombol() {
        gedungBtns.forEach(btn => {
            const val = btn.getAttribute('data-gedung-btn');
            const isSelected = (val === gedungAktif) && !(val === 'semua' && hanyaTersedia);
            btn.classList.remove(...activeClasses, ...inactiveClasses);
            btn.classList.add(...(isSelected ? activeClasses : inactiveClasses));
        });

        if (btnTersedia) {
            btnTersedia.classList.remove('bg-emerald-600', 'text-white', 'shadow-xs', ...inactiveClasses);
            if (hanyaTersedia) {
                btnTersedia.classList.add('bg-emerald-600', 'text-white', 'shadow-xs');
                dotTersedia?.classList.remove('bg-emerald-500');
                dotTersedia?.classList.add('bg-white');
            } else {
                btnTersedia.classList.add(...inactiveClasses);
                dotTersedia?.classList.remove('bg-white');
                dotTersedia?.classList.add('bg-emerald-500');
            }
        }
    }

    function terapkanFilter() {
        let tampilCount = 0;
        const q = kataKunci.trim().toLowerCase();

        cards.forEach(card => {
            const gedung = (card.getAttribute('data-gedung') || '').toUpperCase();
            const tersedia = card.getAttribute('data-tersedia') === '1';
            const search = card.getAttribute('data-search') || '';

            const cocokGedung = gedungAktif === 'semua' || gedung === gedungAktif.toUpperCase();
            const cocokStatus = !hanyaTersedia || tersedia;
            const cocokSearch = !q || search.includes(q);

            const terlihat = cocokGedung && cocokStatus && cocokSearch;
            card.style.display = terlihat ? '' : 'none';
            if (terlihat) tampilCount++;
        });

        if (emptyFilter) {
            emptyFilter.classList.toggle('hidden', tampilCount > 0 || cards.length === 0);
        }
    }

    gedungBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const val = btn.getAttribute('data-gedung-btn');
            gedungAktif = val;
            if (val === 'semua') {
                hanyaTersedia = false;
            }
            sinkronTombol();
            terapkanFilter();
        });
    });

    btnTersedia?.addEventListener('click', () => {
        hanyaTersedia = !hanyaTersedia;
        sinkronTombol();
        terapkanFilter();
    });

    searchInput?.addEventListener('input', (e) => {
        kataKunci = e.target.value || '';
        terapkanFilter();
    });

    sinkronTombol();
    terapkanFilter();
});
</script>
@endsection