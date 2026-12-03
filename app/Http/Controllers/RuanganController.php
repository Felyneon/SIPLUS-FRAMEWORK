<?php

namespace App\Http\Controllers;

use App\Http\Requests\RuanganRequest;
use App\Models\Peminjaman;
use App\Models\Role;
use App\Models\Ruangan;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $ruangans = Ruangan::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . strtolower($q) . '%';
                $query->where(function ($where) use ($like) {
                    $where->whereRaw('LOWER(nama_ruangan) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(kode_ruang) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(lokasi) LIKE ?', [$like]);
                });
            })
            ->orderBy('kode_ruang')
            ->paginate(10)
            ->withQueryString();

        $user = Auth::user();
        $isPengelola = (int) $user?->roleId() === Role::PENGELOLA;

        return view('ruangan.index', compact('ruangans', 'q', 'user', 'isPengelola'));
    }

    public function create(): View
    {
        $user = Auth::user();
        $isPengelola = true;

        return view('ruangan.create', compact('user', 'isPengelola'));
    }

    public function store(RuanganRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $ruangan = Ruangan::create($data);

        ActivityLogger::log(
            'ruangan.ditambahkan',
            'Pengelola menambahkan ruangan ' . $ruangan->nama_ruangan . '.',
            $ruangan,
            null,
            $ruangan->only(['kode_ruang', 'nama_ruangan', 'kapasitas', 'lokasi', 'status'])
        );

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan): View
    {
        $user = Auth::user();
        $isPengelola = true;

        return view('ruangan.edit', compact('ruangan', 'user', 'isPengelola'));
    }

    public function update(RuanganRequest $request, Ruangan $ruangan): RedirectResponse
    {
        $fields = ['kode_ruang', 'nama_ruangan', 'kapasitas', 'lokasi', 'status'];
        $oldValues = $ruangan->only($fields);
        $ruangan->update($request->validated());
        $ruangan->refresh();

        ActivityLogger::log(
            'ruangan.diperbarui',
            'Pengelola memperbarui data ruangan ' . $ruangan->nama_ruangan . '.',
            $ruangan,
            $oldValues,
            $ruangan->only($fields)
        );

        return redirect()->route('ruangan.index')->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        if (Peminjaman::where('ruangan_id', $ruangan->id)->exists()) {
            return redirect()->route('ruangan.index')->with(
                'error',
                'Ruangan memiliki riwayat peminjaman dan tidak dapat dihapus. Ubah statusnya menjadi Pemeliharaan.'
            );
        }

        $snapshot = $ruangan->only(['id', 'kode_ruang', 'nama_ruangan', 'status']);
        $namaRuangan = $ruangan->nama_ruangan;
        $ruangan->delete();

        ActivityLogger::log(
            'ruangan.dihapus',
            'Pengelola menghapus ruangan ' . $namaRuangan . '.',
            $ruangan,
            $snapshot,
            null
        );

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }
}
