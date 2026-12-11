
@extends('layouts.kasmini')

@section('title', 'Dashboard')

@section('content')

<h1>Dashboard Keuangan</h1>
<p class="subtitle">Ringkasan keuangan KasMini</p>

<div class="cards">

    <div class="card">
        <h3>Total Pemasukan</h3>
        <div class="nominal green">
            Rp {{ number_format($pemasukan, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <h3>Total Pengeluaran</h3>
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

<div style="margin-bottom:25px">
    <a href="{{ route('kasmini.create') }}" class="btn">
        + Tambah Transaksi
    </a>
</div>

<div class="table-card">
    <h2>Transaksi Terbaru</h2>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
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
                    <td colspan="4">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px">
        <a href="{{ route('kasmini.riwayat') }}"
           class="btn btn-secondary">
            Lihat Semua Riwayat
        </a>
    </div>
</div>

@endsection