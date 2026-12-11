
@extends('layouts.kasmini')

@section('title', 'Laporan Harian')

@section('content')

<h1>Laporan Keuangan Harian</h1>
<p class="subtitle">Lihat ringkasan transaksi berdasarkan tanggal</p>

<div class="form-card" style="margin-bottom:25px">

    <form action="{{ route('kasmini.laporan') }}" method="GET">

        <div class="form-group">
            <label>Pilih Tanggal</label>

            <input type="date"
                   name="tanggal"
                   value="{{ $tanggal }}"
                   required>
        </div>

        <button type="submit" class="btn">
            Tampilkan Laporan
        </button>

    </form>

</div>

<div class="cards">

    <div class="card">
        <h3>Pemasukan</h3>
        <div class="nominal green">
            Rp {{ number_format($pemasukan, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <h3>Pengeluaran</h3>
        <div class="nominal red">
            Rp {{ number_format($pengeluaran, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <h3>Keuntungan</h3>
        <div class="nominal blue">
            Rp {{ number_format($keuntungan, 0, ',', '.') }}
        </div>
    </div>

</div>

<div class="table-card">

    <h2>Transaksi {{ date('d/m/Y', strtotime($tanggal)) }}</h2>

    <table>
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $item->keterangan }}</td>

                    <td>
                        @if($item->jenis == 'pemasukan')
                            <span class="badge badge-income">
                                Pemasukan
                            </span>
                        @else
                            <span class="badge badge-expense">
                                Pengeluaran
                            </span>
                        @endif
                    </td>

                    <td>
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        Tidak ada transaksi pada tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
