<<<<<<< HEAD

=======
>>>>>>> e610851eed623f32111e9e9b0f1a48a64f8f08cf
@extends('layouts.app')

@section('title', 'Tambah Meja')
@section('heading', 'Tambah Meja')
<<<<<<< HEAD
@section('deskripsi', 'Tambahkan meja baru ke dalam daftar restoran.')

@section('content')

<div class="form-container meja-form-container">

    <div class="form-header">
        <span class="form-label">MANAJEMEN RESTORAN</span>
        <h1>Tambah Meja Baru</h1>
        <p>Lengkapi informasi meja di bawah ini.</p>
    </div>

    @if ($errors->any())
        <div class="success" style="background:#fee2e2;color:#b91c1c;">
            <ul style="padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('meja.simpan') }}" class="supplier-form">
        @csrf

        <div class="form-group">
            <label for="nomor_meja">Nomor Meja</label>
            <input type="number" id="nomor_meja" name="nomor_meja"
                   min="1" value="{{ old('nomor_meja') }}"
                   placeholder="Contoh: 1" required>
        </div>

        <div class="form-group">
            <label for="id_area">Area Meja</label>
            <select name="id_area" id="id_area" required>
                <option value="">-- Pilih Area --</option>
                @foreach ($daftarArea as $idArea => $nama)
                    <option value="{{ $idArea }}"
                        {{ (int) old('id_area') === (int) $idArea ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kapasitas">Kapasitas (Orang)</label>
            <input type="number" id="kapasitas" name="kapasitas"
                   min="1" value="{{ old('kapasitas', 2) }}"
                   placeholder="Contoh: 4" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">Simpan Meja</button>
            <a href="{{ route('meja.index') }}" class="btn-kembali">Batal</a>
        </div>
    </form>

</div>

@endsection
=======
@section('deskripsi', 'Isi data meja baru, lalu simpan.')

@section('content')
  <form method="post" action="{{ route('meja.simpan') }}" class="kartu-form sempit">
    @csrf
    <div class="grid-form">
      <label>Nomor Meja
        <input type="number" name="nomor_meja" min="1" value="{{ old('nomor_meja') }}" required>
      </label>
      <label>Area
        <select name="id_area" required>
          <option value="">-- Pilih area --</option>
          @foreach ($daftarArea as $idArea => $nama)
            <option value="{{ $idArea }}" {{ (int) old('id_area') === (int) $idArea ? 'selected' : '' }}>
              {{ $nama }}
            </option>
          @endforeach
        </select>
      </label>
      <label>Kapasitas (Orang)
        <input type="number" name="kapasitas" min="1" value="{{ old('kapasitas', 2) }}" required>
      </label>
    </div>

    <div class="tombol-baris">
      <button type="submit" class="btn">Simpan Meja</button>
      <a href="{{ route('meja.index') }}" class="btn garis">Batal</a>
    </div>
  </form>
@endsection
>>>>>>> e610851eed623f32111e9e9b0f1a48a64f8f08cf
