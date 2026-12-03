<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PeminjamanStatusNotification extends Notification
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
        $this->peminjaman->loadMissing('ruangan');
        $status = $this->peminjaman->status;
        $alasan = $this->peminjaman->alasan_penolakan;

        return [
            'title' => 'Status peminjaman diperbarui',
            'message' => 'Pengajuan ' . ($this->peminjaman->ruangan?->nama_ruangan ?? 'ruangan') . ' telah ' . strtolower($status) . ($alasan ? '. Alasan: ' . $alasan : '.'),
            'peminjaman_id' => $this->peminjaman->id,
            'status' => $status,
            'url' => route('peminjaman.index'),
        ];
    }
}
