<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class KasMiniController extends Controller
{
    public function index()
    {
        $pemasukan = Transaksi::where('jenis', 'pemasukan')->sum('jumlah');

        $pengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('jumlah');

        $keuntungan = $pemasukan - $pengeluaran;

        $transaksi = Transaksi::latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        return view('kasmini.index', compact(
            'pemasukan',
            'pengeluaran',
            'keuntungan',
            'transaksi'
        ));
    }

    public function create()
    {
        return view('kasmini.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        Transaksi::create($data);

        return redirect()->route('kasmini.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function laporan()
    {
        $tanggal = request('tanggal', now()->toDateString());

        $transaksi = Transaksi::whereDate('tanggal', $tanggal)
            ->latest('id')
            ->get();

        $pemasukan = $transaksi
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $pengeluaran = $transaksi
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $keuntungan = $pemasukan - $pengeluaran;

        return view('kasmini.laporan', compact(
            'tanggal',
            'transaksi',
            'pemasukan',
            'pengeluaran',
            'keuntungan'
        ));
    }

    public function riwayat()
    {
        $transaksi = Transaksi::latest('tanggal')
            ->latest('id')
            ->get();

        return view('kasmini.riwayat', compact('transaksi'));
    }
    
    public function edit(Transaksi $transaksi)
    {
        return view('kasmini.edit', compact('transaksi'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $transaksi->update($data);

        return redirect()->route('kasmini.riwayat')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('kasmini.riwayat')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
