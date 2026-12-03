<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PeminjamanBaruNotification extends Notification
{
    use Queueable;

    public function __construct(public Peminjaman $peminjaman)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $this->peminjaman->loadMissing(['user', 'ruangan']);

        return [
            'title' => 'Pengajuan peminjaman baru',
            'message' => ($this->peminjaman->user?->name ?? 'Mahasiswa') . ' mengajukan peminjaman ' . ($this->peminjaman->ruangan?->nama_ruangan ?? 'ruangan') . '.',
            'peminjaman_id' => $this->peminjaman->id,
            'status' => $this->peminjaman->status,
            'url' => route('admin.peminjaman.index'),
        ];
    }
}
