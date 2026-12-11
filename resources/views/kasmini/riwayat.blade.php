@extends('layouts.kasmini')

@section('title', 'Riwayat Transaksi')

@section('content')

<h1>Riwayat Transaksi</h1>
<p>Daftar semua transaksi yang tercatat.</p>

<div class="table-card">

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksi as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>

                    <td>{{ $item->keterangan }}</td>

                    <td>
                        @if($item->jenis == 'pemasukan')
                            <span class="badge-income">Pemasukan</span>
                        @else
                            <span class="badge-expense">Pengeluaran</span>
                        @endif
                    </td>

                    <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>

                    <td>
                        <div class="aksi">
                            <a href="{{ route('kasmini.edit', $item->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('kasmini.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection