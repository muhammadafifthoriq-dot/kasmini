@extends('layouts.kasmini')

@section('title', 'Edit Transaksi')

@section('content')

<div class="form-card">

    <h1>Edit Transaksi</h1>
    <p>Ubah data transaksi keuangan.</p>

    @if ($errors->any())
        <div class="alert-success">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kasmini.update', $transaksi->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Jenis Transaksi</label>
        <select name="jenis" required>
            <option value="pemasukan"
                {{ $transaksi->jenis == 'pemasukan' ? 'selected' : '' }}>
                Pemasukan
            </option>

            <option value="pengeluaran"
                {{ $transaksi->jenis == 'pengeluaran' ? 'selected' : '' }}>
                Pengeluaran
            </option>
        </select>

        <label>Keterangan</label>
        <input type="text"
               name="keterangan"
               value="{{ old('keterangan', $transaksi->keterangan) }}"
               required>

        <label>Jumlah (Rp)</label>
        <input type="number"
               name="jumlah"
               value="{{ old('jumlah', $transaksi->jumlah) }}"
               min="1"
               required>

        <label>Tanggal</label>
        <input type="date"
               name="tanggal"
               value="{{ old('tanggal', $transaksi->tanggal->format('Y-m-d')) }}"
               required>

        <button type="submit" class="btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('kasmini.riwayat') }}" class="btn-secondary">
            Batal
        </a>

    </form>

</div>

@endsection