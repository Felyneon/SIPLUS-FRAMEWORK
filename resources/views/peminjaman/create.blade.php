@extends('layouts.app')

@section('title', 'Pengajuan Pinjam Ruangan')
@section('breadcrumb', 'Pengajuan Pinjam Ruangan')

@section('content')
@php
    $authUser = $user ?? auth()->user();
    $namaPemohon = $authUser->nama ?? $authUser->name ?? 'Albrtsbcn1';
    $nimPemohon = $authUser->nim ?? $authUser->nomor_identitas ?? '1234567890';
    $ruanganDipilih = $ruangan ?? null;
@endphp

<div class="mx-auto w-full max-w-6xl space-y-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs text-slate-500 mb-1.5">
                <a href="{{ url('/dashboard') }}" class="text-blue-600 hover:underline font-medium">SIPLUS</a>
                <span class="mx-1.5 text-slate-400">&gt;</span>
                <span class="text-slate-700 font-semibold">Pengajuan Pinjam Ruangan</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pengajuan Pinjam Ruangan</h1>
            <p class="text-xs text-slate-500 mt-1">Isi formulir pengajuan kuliah pengganti (PHL) untuk verifikasi ketersediaan ruangan Sarpras.</p>
        </div>

        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 border border-blue-100 px-3.5 py-2 rounded-xl text-xs font-bold shrink-0 self-start sm:self-center">
            <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-[11px] flex items-center justify-center font-extrabold">1</span>
            <span>Pengajuan &amp; Verifikasi</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
            <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Konten Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Kolom Kiri (2/3): Form Pengajuan -->
        <div class="lg:col-span-2 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs">
            <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-6">
                @csrf

                <!-- Bagian 1 -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 border border-blue-100 text-xs font-extrabold flex items-center justify-center">1</span>
                        <h2 class="text-sm font-bold text-slate-900">Informasi Akademik &amp; Mata Kuliah</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Mata Kuliah</label>
                            <input
                                type="text"
                                name="mata_kuliah"
                                value="{{ old('mata_kuliah') }}"
                                placeholder="Misal: Aljabar Linear"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen Pengampu</label>
                            <input
                                type="text"
                                name="dosen_pengampu"
                                value="{{ old('dosen_pengampu') }}"
                                placeholder="Nama dosen beserta gelar"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama PJMK / Pemohon &amp; NIM</label>
                            <input
                                type="text"
                                name="pemohon_info"
                                value="{{ old('pemohon_info', $namaPemohon . ' - ' . $nimPemohon) }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/80 text-slate-700 focus:outline-none"
                                readonly
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Program Studi</label>
                            <select
                                name="program_studi"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                            >
                                <option value="D4 Teknik Informatika" {{ old('program_studi') === 'D4 Teknik Informatika' ? 'selected' : '' }}>D4 Teknik Informatika</option>
                                <option value="D4 Manajemen Perkantoran Digital" {{ old('program_studi') === 'D4 Manajemen Perkantoran Digital' ? 'selected' : '' }}>D4 Manajemen Perkantoran Digital</option>
                                <option value="D4 Teknologi Rekayasa Instrumentasi dan Kontrol" {{ old('program_studi') === 'D4 Teknologi Rekayasa Instrumentasi dan Kontrol' ? 'selected' : '' }}>D4 Teknologi Rekayasa Instrumentasi dan Kontrol</option>
                                <option value="D3 Sistem Informasi" {{ old('program_studi') === 'D3 Sistem Informasi' ? 'selected' : '' }}>D3 Sistem Informasi</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2 -->
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100">
                        <span class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 border border-blue-100 text-xs font-extrabold flex items-center justify-center">2</span>
                        <h2 class="text-sm font-bold text-slate-900">Kebutuhan Ruang &amp; Waktu Kuliah Pengganti (PHL)</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Ruangan</label>
                            <select
                                name="ruangan_id"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                                @foreach(($ruangans ?? collect([$ruanganDipilih])->filter()) as $item)
                                    @php
                                        $itemId = data_get($item, 'id');
                                        $itemKode = data_get($item, 'kode_ruang', 'GA-101');
                                        $itemNama = data_get($item, 'nama_ruang', 'Ruang Teori Kuliah 1A');
                                        $itemGedung = data_get($item, 'gedung', 'A');
                                        $itemLantai = data_get($item, 'lantai', '1');
                                        $selected = (string) old('ruangan_id', request('ruangan_id', data_get($ruanganDipilih, 'id'))) === (string) $itemId;
                                    @endphp
                                    <option value="{{ $itemId }}" {{ $selected ? 'selected' : '' }}>
                                        {{ $itemKode }} — {{ $itemNama }} (Gedung {{ $itemGedung }} • Lantai {{ $itemLantai }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Pelaksanaan PHL</label>
                            <input
                                type="date"
                                name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Mulai</label>
                            <input
                                type="time"
                                name="waktu_mulai"
                                value="{{ old('waktu_mulai') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Waktu Selesai</label>
                            <input
                                type="time"
                                name="waktu_selesai"
                                value="{{ old('waktu_selesai') }}"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keperluan / Keterangan Kuliah Pengganti</label>
                        <textarea
                            name="keperluan"
                            rows="3"
                            placeholder="Misal: Kuliah pengganti pertemuan ke-7 yang tertunda karena agenda seminar nasional dosen..."
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600"
                            required
                        >{{ old('keperluan') }}</textarea>
                    </div>
                </div>

                <!-- Catatan Alur -->
                <div class="rounded-xl bg-blue-50/70 border border-blue-100 px-4 py-3 text-xs text-slate-600 leading-relaxed flex items-start gap-2.5">
                    <span class="w-4 h-4 rounded-full bg-blue-600 text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">i</span>
                    <div>
                        <span class="font-bold text-slate-800">Alur Proses Pengajuan Kuliah Pengganti:</span>
                        Setelah formulir diajukan, staf Sarpras akan memverifikasi permohonan Anda (Status: <span class="font-bold text-amber-600">Menunggu</span> &rarr; <span class="font-bold text-emerald-600">Disetujui</span>/<span class="font-bold text-rose-600">Ditolak</span>). Jika disetujui, Anda dapat langsung menentukan blok sesi jam pinjam di halaman Status Permohonan.
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ url()->previous() }}" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-600 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-2 cursor-pointer">
                        <span>Ajukan Permohonan Pinjam</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Kolom Kanan (1/3): Preview Ruangan & Ketentuan -->
        <div class="space-y-5">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-xs space-y-3.5">
                <div class="h-32 w-full rounded-xl bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-950 flex items-center justify-center text-white text-xs font-semibold">
                    Preview Denah / Ruangan
                </div>

                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-extrabold text-slate-900">
                        {{ data_get($ruanganDipilih, 'kode_ruang', 'GA-101') }}
                    </span>
                    <span class="text-[11px] font-semibold text-blue-700 bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-lg">
                        Gedung {{ data_get($ruanganDipilih, 'gedung', 'A') }} &bull; Lantai {{ data_get($ruanganDipilih, 'lantai', '1') }}
                    </span>
                </div>

                <p class="text-xs text-slate-500">
                    {{ data_get($ruanganDipilih, 'nama_ruang', 'Ruang Teori Kuliah 1A') }}
                </p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-3">
                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-2">
                    <span class="text-amber-500">&#9888;</span>
                    <span>Ketentuan PHL Sarpras</span>
                </h3>
                <ul class="space-y-2.5 text-xs text-slate-600 leading-relaxed list-disc pl-4">
                    <li>Pengajuan minimal 1 hari sebelum jadwal perkuliahan pengganti dilaksanakan.</li>
                    <li>Konfirmasi pembatalan wajib dilakukan maksimal 3 jam sebelum jam pemakaian dimulai.</li>
                    <li>Pastikan mematikan AC, lampu, dan LCD proyektor setelah selesai menggunakan ruangan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection