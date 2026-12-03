@extends('layouts.app')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Notifikasi')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Notifikasi</h1>
            <p class="mt-1 text-sm text-slate-500">Informasi terbaru terkait pengajuan dan pengelolaan peminjaman ruangan.</p>
        </div>
        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                @csrf
                @method('PATCH')
                <button class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    @if(session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>@endif

    <div class="space-y-3">
        @forelse($notifications as $notification)
            @php($data = $notification->data ?? [])
            <div class="flex items-start gap-3 rounded-2xl border {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-blue-200 bg-blue-50/50' }} p-4 shadow-sm">
                <div class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-bold text-slate-900">{{ $data['title'] ?? 'Pemberitahuan SIPLUS' }}</h2>
                        @if(!$notification->read_at)<span class="rounded-full bg-blue-600 px-2 py-0.5 text-[10px] font-bold text-white">Baru</span>@endif
                    </div>
                    <p class="mt-1 text-sm text-slate-600">{{ $data['message'] ?? 'Ada pembaruan pada akun Anda.' }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at?->format('d/m/Y H:i') }}</p>
                </div>
                @if(!$notification->read_at)
                    <form method="POST" action="{{ route('notifikasi.baca', $notification->id) }}">
                        @csrf
                        @method('PATCH')
                        <button class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-xs font-semibold text-blue-700 ring-1 ring-blue-200 hover:bg-blue-50">Buka</button>
                    </form>
                @else
                    <a href="{{ $data['url'] ?? route('notifikasi.index') }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100">Lihat</a>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <p class="font-semibold text-slate-700">Belum ada notifikasi</p>
                <p class="mt-1 text-sm text-slate-500">Notifikasi pengajuan dan perubahan status akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())<div>{{ $notifications->links() }}</div>@endif
</div>
@endsection
