@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')
@section('breadcrumb', 'Riwayat Aktivitas')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Aktivitas</h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ $isPengelola ? 'Pantau aktivitas pengguna dan perubahan penting di SIPLUS.' : 'Lihat riwayat aktivitas akun dan pengajuan peminjaman Anda.' }}
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        @if($isPengelola)<th class="px-5 py-3">Pengguna</th>@endif
                        <th class="px-5 py-3">Aktivitas</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($activities as $activity)
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $activity->created_at?->format('d/m/Y H:i:s') }}</td>
                            @if($isPengelola)
                                <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $activity->user?->name ?? 'Akun dihapus' }}</p><p class="text-xs text-slate-500">{{ $activity->user?->email ?? '-' }}</p></td>
                            @endif
                            <td class="px-5 py-4"><span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $activity->action }}</span></td>
                            <td class="max-w-md px-5 py-4 text-slate-700">{{ $activity->description }}</td>
                            <td class="px-5 py-4 text-xs text-slate-500">{{ $activity->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isPengelola ? 5 : 4 }}" class="px-5 py-12 text-center text-sm text-slate-400">Belum ada aktivitas yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($activities->hasPages())<div class="border-t border-slate-100 px-5 py-4">{{ $activities->links() }}</div>@endif
    </div>
</div>
@endsection
