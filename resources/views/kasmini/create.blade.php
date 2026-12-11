
@extends('layouts.kasmini')

@section('title', 'Tambah Transaksi')

@section('content')

<h1>Tambah Transaksi</h1>
<p class="subtitle">Catat pemasukan atau pengeluaran</p>

<div class="form-card">

    @if($errors->any())
        <div class="alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kasmini.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Jenis Transaksi</label>

            <select name="jenis" required>
                <option value="">-- Pilih jenis --</option>

                <option value="pemasukan"
                    {{ old('jenis') == 'pemasukan' ? 'selected' : '' }}>
                    Pemasukan
                </option>

                <option value="pengeluaran"
                    {{ old('jenis') == 'pengeluaran' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <input type="text"
                   name="keterangan"
                   placeholder="Contoh: Penjualan makanan"
                   value="{{ old('keterangan') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Jumlah (Rp)</label>

            <input type="number"
                   name="jumlah"
                   min="1"
                   placeholder="Masukkan nominal"
                   value="{{ old('jumlah') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Tanggal</label>

            <input type="date"
                   name="tanggal"
                   value="{{ old('tanggal', date('Y-m-d')) }}"
                   required>
        </div>

        <button type="submit" class="btn">
            Simpan Transaksi
        </button>

        <a href="{{ route('kasmini.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
