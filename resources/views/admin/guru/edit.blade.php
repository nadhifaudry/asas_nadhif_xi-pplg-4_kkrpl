@extends('layouts.app')

@section('title', 'Edit Data Guru')

@section('content')
<section class="section page-section">

    <div class="section-heading">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Edit Data Guru</h1>
        <p>Perbarui informasi data guru.</p>
    </div>

    <div class="form-card">
        <form action="/admin/guru/update/{{ $guru->id_guru }}" method="POST">
            @csrf
            @method('PUT')

            <label>NIP</label>
            <input type="text" name="nip"
                   value="{{ $guru->nip }}" required>

            <label>Nama Guru</label>
            <input type="text" name="nama_guru"
                   value="{{ $guru->nama_guru }}" required>

            <label>Mata Pelajaran</label>
            <select name="id_mapel" required>
                @foreach($mapel as $item)
                    <option value="{{ $item->id_mapel }}"
                        {{ $guru->id_mapel == $item->id_mapel ? 'selected' : '' }}>
                        {{ $item->nama_mapel }}
                    </option>
                @endforeach
            </select>

            <label>Alamat</label>
            <textarea name="alamat">{{ $guru->alamat }}</textarea>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                   value="{{ $guru->no_hp }}">

            <br><br>

            <button type="submit" class="btn primary">
                Simpan Perubahan
            </button>

            <a href="/admin/guru" class="btn secondary">
                Kembali
            </a>
        </form>
    </div>

</section>
@endsection
