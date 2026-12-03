@extends('layouts.app')

@section('title', 'Kalender Ruangan')
@section('breadcrumb', 'Kalender Ruangan')

@section('content')
@php
    $namaBulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $userIsPengelola = (int) session('user_role') === \App\Models\Role::PENGELOLA;
@endphp
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Kalender Ketersediaan Ruangan</h1>
            <p class="mt-1 text-sm text-slate-500">Jadwal yang ditampilkan hanya peminjaman dengan status Disetujui.</p>
        </div>
        <form method="GET" action="{{ route('kalender.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
            <select name="ruangan_id" class="max-w-[220px] rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                <option value="">Semua ruangan</option>
                @foreach($ruangans as $ruangan)
                    <option value="{{ $ruangan->id }}" @selected($ruanganId === $ruangan->id)> {{ $ruangan->kode_ruang }} — {{ $ruangan->nama_ruangan }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tampilkan</button>
        </form>
    </div>

    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <a href="{{ route('kalender.index', ['month' => $previousMonth, 'ruangan_id' => $ruanganId]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">&larr; Sebelumnya</a>
        <h2 class="text-lg font-extrabold text-slate-900">{{ $namaBulan[(int) $month->format('n')] }} {{ $month->format('Y') }}</h2>
        <a href="{{ route('kalender.index', ['month' => $nextMonth, 'ruangan_id' => $ruanganId]) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Berikutnya &rarr;</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="min-w-[900px]">
            <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-xs font-bold uppercase tracking-wide text-slate-500">
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                    <div class="px-2 py-3">{{ $hari }}</div>
                @endforeach
            </div>
            <div class="grid grid-cols-7">
                @foreach($calendarDays as $day)
                    @php
                        $dayEvents = $eventsByDate->get($day->toDateString(), collect());
                        $diBulanIni = $day->format('m') === $month->format('m');
                        $hariIni = $day->isToday();
                    @endphp
                    <div class="min-h-[145px] border-b border-r border-slate-100 p-2 {{ $diBulanIni ? 'bg-white' : 'bg-slate-50/70' }}">
                        <div class="mb-2 flex items-center justify-between">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $hariIni ? 'bg-blue-600 text-white' : ($diBulanIni ? 'text-slate-700' : 'text-slate-300') }}">{{ $day->format('j') }}</span>
                            @if($dayEvents->isNotEmpty())<span class="text-[10px] font-semibold text-slate-400">{{ $dayEvents->count() }} jadwal</span>@endif
                        </div>
                        <div class="space-y-1.5">
                            @foreach($dayEvents as $event)
                                <div class="rounded-lg border border-emerald-100 bg-emerald-50 px-2 py-1.5" title="{{ $event->keperluan }}">
                                    <p class="truncate text-[10px] font-bold text-emerald-800">{{ $event->ruangan?->kode_ruang }} · {{ $event->ruangan?->nama_ruangan }}</p>
                                    <p class="text-[10px] text-emerald-700">{{ $event->tanggal_mulai?->format('H:i') }}–{{ $event->tanggal_selesai?->format('H:i') }}</p>
                                    @if($userIsPengelola)<p class="truncate text-[10px] text-emerald-700">{{ $event->user?->name }}</p>@endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
        <span class="h-3 w-3 rounded border border-emerald-200 bg-emerald-100"></span>
        <span>Jadwal peminjaman disetujui</span>
        <span class="ml-3 text-slate-400">Jadwal Pending dan Ditolak tidak ditampilkan.</span>
    </div>
</div>
@endsection
