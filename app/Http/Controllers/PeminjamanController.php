<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdateStatusPeminjamanRequest;
use App\Models\Peminjaman;
use App\Models\Role;
use App\Models\Ruangan;
use App\Models\User;
use App\Notifications\PeminjamanBaruNotification;
use App\Notifications\PeminjamanStatusNotification;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $this->statusFilter($request);
        $user = Auth::user();
        $isPengelola = (int) session('user_role') === Role::PENGELOLA;

        $peminjamans = Peminjaman::with('ruangan')
            ->where('user_id', Auth::id())
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamans', 'status', 'user', 'isPengelola'));
    }

    public function create(Request $request): View
    {
        $user = Auth::user();
        $isPengelola = (int) session('user_role') === Role::PENGELOLA;
        $ruanganId = $request->query('ruangan_id');
        $ruanganDipilih = $ruanganId ? Ruangan::find($ruanganId) : null;
        $ruangan = Ruangan::where('status', Ruangan::STATUS_TERSEDIA)->orderBy('nama_ruangan')->get();

        return view('peminjaman.create', compact('ruangan', 'ruanganDipilih', 'user', 'isPengelola'));
    }

    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $peminjamanBaru = DB::transaction(function () use ($data) {
            $ruangan = Ruangan::whereKey($data['ruangan_id'])->lockForUpdate()->first();

            if (! $ruangan || $ruangan->status !== Ruangan::STATUS_TERSEDIA) {
                return false;
            }

            $mulai = $data['tanggal_mulai'];
            $selesai = $data['tanggal_selesai'];

            $bentrok = Peminjaman::where('ruangan_id', $ruangan->id)
                ->where('status', Peminjaman::STATUS_DISETUJUI)
                ->where('tanggal_mulai', '<', $selesai)
                ->where('tanggal_selesai', '>', $mulai)
                ->exists();

            if ($bentrok) {
                return false;
            }

            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'ruangan_id' => $ruangan->id,
                'nama_matkul' => $data['nama_matkul'],
                'dosen_pengampu' => $data['dosen_pengampu'],
                'prodi' => $data['prodi'],
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'keperluan' => $data['keperluan'],
                'status' => Peminjaman::STATUS_PENDING,
                'alasan_penolakan' => null,
            ]);

            ActivityLogger::log(
                'peminjaman.diajukan',
                'Mahasiswa mengajukan peminjaman ruangan ' . $ruangan->nama_ruangan . '.',
                $peminjaman,
                null,
                [
                    'ruangan_id' => $ruangan->id,
                    'tanggal_mulai' => $mulai,
                    'tanggal_selesai' => $selesai,
                    'status' => Peminjaman::STATUS_PENDING,
                ]
            );

            return $peminjaman;
        });

        if (! $peminjamanBaru) {
            return back()->withInput()->withErrors([
                'ruangan_id' => 'Ruangan sudah tidak tersedia atau jadwalnya telah terisi.',
            ]);
        }

        $pengelola = User::query()
            ->where(function ($query) {
                $query->whereHas('userRole', fn ($roleQuery) => $roleQuery->where('role_id', Role::PENGELOLA))
                    ->orWhere('role', 'pengelola');
            })
            ->get();

        Notification::send($pengelola, new PeminjamanBaruNotification($peminjamanBaru));

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman ruangan berhasil dikirim!');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        abort_unless((int) $peminjaman->user_id === (int) Auth::id(), 403);

        $pengajuan = DB::transaction(function () use ($peminjaman) {
            $locked = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->firstOrFail();

            if ((int) $locked->user_id !== (int) Auth::id()) {
                abort(403);
            }

            if ($locked->status !== Peminjaman::STATUS_PENDING) {
                return false;
            }

            $snapshot = $locked->only(['id', 'ruangan_id', 'tanggal_mulai', 'tanggal_selesai', 'status']);
            $locked->delete();

            return $snapshot;
        });

        if (! $pengajuan) {
            return back()->with('error', 'Hanya pengajuan berstatus Pending yang dapat dibatalkan.');
        }

        ActivityLogger::log(
            'peminjaman.dibatalkan',
            'Mahasiswa membatalkan pengajuan peminjaman.',
            $peminjaman,
            $pengajuan,
            null
        );

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    public function adminIndex(Request $request): View
    {
        $status = $this->statusFilter($request);

        $peminjamans = Peminjaman::with(['user', 'ruangan'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = Peminjaman::selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.peminjaman.index', compact('peminjamans', 'status', 'ringkasan'));
    }

    public function updateStatus(UpdateStatusPeminjamanRequest $request, Peminjaman $peminjaman): RedirectResponse
    {
        $statusBaru = $request->validated('status');

        $hasil = DB::transaction(function () use ($peminjaman, $statusBaru, $request) {
            $ruangan = Ruangan::whereKey($peminjaman->ruangan_id)->lockForUpdate()->first();
            $pengajuan = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->firstOrFail();

            if ($pengajuan->status !== Peminjaman::STATUS_PENDING) {
                return 'processed';
            }

            if ($statusBaru === Peminjaman::STATUS_DISETUJUI) {
                if (! $ruangan || $ruangan->status !== Ruangan::STATUS_TERSEDIA) {
                    return 'unavailable';
                }

                $bentrok = Peminjaman::where('ruangan_id', $pengajuan->ruangan_id)
                    ->where('status', Peminjaman::STATUS_DISETUJUI)
                    ->where('id', '!=', $pengajuan->id)
                    ->where('tanggal_mulai', '<', $pengajuan->tanggal_selesai)
                    ->where('tanggal_selesai', '>', $pengajuan->tanggal_mulai)
                    ->exists();

                if ($bentrok) {
                    return 'conflict';
                }
            }

            $pengajuan->update([
            'status' => $statusBaru,
            'alasan_penolakan' => $statusBaru === Peminjaman::STATUS_DITOLAK
             ? $request->validated('alasan_penolakan')
                : null,

    // QR dibuat ketika peminjaman disetujui.
            'qr_token' => $statusBaru === Peminjaman::STATUS_DISETUJUI
             ? ($pengajuan->qr_token ?: Str::random(64))
                : null,

    // Check-in direset jika status tidak disetujui.
            'checked_in_at' => null,
            'checked_in_by' => null,
            ]);

            return 'updated';
        });

        if ($hasil === 'processed') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }
        if ($hasil === 'conflict') {
            return back()->with('error', 'Jadwal bentrok dengan peminjaman lain yang sudah disetujui.');
        }
        if ($hasil === 'unavailable') {
            return back()->with('error', 'Ruangan sedang tidak tersedia sehingga pengajuan tidak dapat disetujui.');
        }

        $peminjaman->refresh()->load(['user', 'ruangan']);
        ActivityLogger::log(
            'peminjaman.status_diubah',
            'Pengelola mengubah status pengajuan menjadi ' . $statusBaru . '.',
            $peminjaman,
            ['status' => Peminjaman::STATUS_PENDING],
            ['status' => $statusBaru, 'alasan_penolakan' => $peminjaman->alasan_penolakan]
        );

        if ($peminjaman->user) {
            $peminjaman->user->notify(new PeminjamanStatusNotification($peminjaman));
        }

        return back()->with('success', "Pengajuan berhasil diubah menjadi {$statusBaru}.");
    }

    /**
 * Menampilkan QR Code milik mahasiswa.
 */
public function showQr(Peminjaman $peminjaman): View
{
    abort_unless(
        (int) $peminjaman->user_id === (int) Auth::id(),
        403
    );

    abort_unless(
        $peminjaman->status === Peminjaman::STATUS_DISETUJUI
        && $peminjaman->qr_token,
        404
    );

    $peminjaman->load('ruangan');

    return view('peminjaman.qr', compact('peminjaman'));
}

/**
 * Menampilkan halaman pemindai QR untuk pengelola.
 */
public function scanQr(): View
{
    return view('admin.qr-scan');
}

/**
 * Memvalidasi QR dan mencatat check-in.
 */
public function checkInQr(Request $request)
{
    $validated = $request->validate([
        'token' => ['required', 'string', 'size:64'],
    ]);

    $hasil = DB::transaction(function () use ($validated) {
        $peminjaman = Peminjaman::where(
            'qr_token',
            $validated['token']
        )->lockForUpdate()->first();

        if (! $peminjaman) {
            return [
                'success' => false,
                'code' => 404,
                'message' => 'QR Code tidak ditemukan atau tidak valid.',
            ];
        }

        if ($peminjaman->status !== Peminjaman::STATUS_DISETUJUI) {
            return [
                'success' => false,
                'code' => 422,
                'message' => 'Peminjaman belum disetujui.',
            ];
        }

        if ($peminjaman->checked_in_at !== null) {
            return [
                'success' => false,
                'code' => 422,
                'message' => 'QR Code sudah pernah digunakan untuk check-in.',
            ];
        }

        $sekarang = now();
        $batasAwal = $peminjaman->tanggal_mulai->copy()->subMinutes(30);
        $batasAkhir = $peminjaman->tanggal_selesai;

        if ($sekarang->lt($batasAwal) || $sekarang->gt($batasAkhir)) {
            return [
                'success' => false,
                'code' => 422,
                'message' => 'Check-in belum dibuka atau jadwal peminjaman sudah berakhir.',
            ];
        }

        $peminjaman->update([
            'checked_in_at' => $sekarang,
            'checked_in_by' => Auth::id(),
        ]);

        return [
            'success' => true,
            'peminjaman' => $peminjaman->fresh(['user', 'ruangan']),
        ];
    });

    if (! $hasil['success']) {
        return response()->json([
            'success' => false,
            'message' => $hasil['message'],
        ], $hasil['code']);
    }

    $peminjaman = $hasil['peminjaman'];

    ActivityLogger::log(
        'peminjaman.check_in',
        'Petugas memvalidasi kehadiran peminjaman ruangan '
            . $peminjaman->ruangan->nama_ruangan . '.',
        $peminjaman,
        null,
        [
            'checked_in_at' => $peminjaman->checked_in_at,
            'checked_in_by' => Auth::id(),
        ]
    );

    return response()->json([
        'success' => true,
        'message' => 'Check-in berhasil dicatat.',
        'data' => [
            'mahasiswa' => $peminjaman->user?->name,
            'ruangan' => $peminjaman->ruangan?->nama_ruangan,
            'waktu_check_in' => $peminjaman->checked_in_at
                ->format('d/m/Y H:i:s'),
        ],
    ]);
}

    private function statusFilter(Request $request): ?string
    {
        $status = strtolower(trim((string) $request->query('status')));

        return match ($status) {
            'pending', 'menunggu' => Peminjaman::STATUS_PENDING,
            'disetujui' => Peminjaman::STATUS_DISETUJUI,
            'ditolak' => Peminjaman::STATUS_DITOLAK,
            default => null,
        };
    }
}
