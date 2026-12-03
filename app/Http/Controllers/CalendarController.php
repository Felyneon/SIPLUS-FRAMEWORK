<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $monthInput = (string) $request->query('month', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $monthInput)) {
            abort(422, 'Format bulan harus YYYY-MM.');
        }

        try {
            $month = Carbon::createFromFormat('!Y-m', $monthInput);
        } catch (\Throwable) {
            abort(422, 'Bulan tidak valid.');
        }

        if (! $month || $month->format('Y-m') !== $monthInput) {
            abort(422, 'Bulan tidak valid.');
        }

        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        $ruanganId = $request->integer('ruangan_id') ?: null;

        $peminjamans = Peminjaman::with(['ruangan', 'user'])
            ->where('status', Peminjaman::STATUS_DISETUJUI)
            ->where('tanggal_mulai', '<=', $monthEnd->toDateTimeString())
            ->where('tanggal_selesai', '>=', $monthStart->toDateTimeString())
            ->when($ruanganId, fn ($query) => $query->where('ruangan_id', $ruanganId))
            ->orderBy('tanggal_mulai')
            ->get();

        $eventsByDate = $peminjamans->groupBy(fn (Peminjaman $item) => $item->tanggal_mulai->toDateString());
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);
        $calendarDays = CarbonPeriod::create($gridStart, $gridEnd);
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();
        $previousMonth = $month->copy()->subMonth()->format('Y-m');
        $nextMonth = $month->copy()->addMonth()->format('Y-m');

        return view('kalender.index', compact(
            'month', 'monthStart', 'monthEnd', 'calendarDays', 'eventsByDate',
            'ruangans', 'ruanganId', 'previousMonth', 'nextMonth'
        ));
    }
}
