@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<section class="section page-section">

    <div class="section-heading">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Tambah Data Guru</h1>
        <p>Masukkan informasi guru baru.</p>
    </div>

    <div class="form-card">
        <form action="/admin/guru/simpan" method="POST">
            @csrf

            <label>NIP</label>
            <input type="text" name="nip"
                   placeholder="Masukkan NIP" required>

            <label>Nama Guru</label>
            <input type="text" name="nama_guru"
                   placeholder="Masukkan nama guru" required>

            <label>Mata Pelajaran</label>
            <select name="id_mapel" required>
                <option value="">Pilih Mata Pelajaran</option>

                @foreach($mapel as $item)
                    <option value="{{ $item->id_mapel }}">
                        {{ $item->nama_mapel }}
                    </option>
                @endforeach
            </select>

            <label>Alamat</label>
            <textarea name="alamat"
                      placeholder="Masukkan alamat guru"></textarea>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                   placeholder="Masukkan nomor HP">

            <br><br>

            <button type="submit" class="btn primary">
                Simpan Data Guru
            </button>

            <a href="/admin/guru" class="btn secondary">
                Kembali
            </a>
        </form>
    </div>

</section>
@endsection
