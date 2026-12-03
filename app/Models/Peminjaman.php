<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public const STATUS_PENDING   = 'Pending';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK   = 'Ditolak';

    public const STATUS = [
        self::STATUS_PENDING,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
    ];

    protected $fillable = [
    'user_id',
    'ruangan_id',
    'nama_matkul',
    'dosen_pengampu',
    'prodi',
    'tanggal_mulai',
    'tanggal_selesai',
    'keperluan',
    'status',
    'alasan_penolakan',
    'qr_token',
    'checked_in_at',
    'checked_in_by',
];

    protected function casts(): array
    {
         return [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'checked_in_at' => 'datetime',
    ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
