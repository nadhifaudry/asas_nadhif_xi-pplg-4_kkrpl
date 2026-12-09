@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<section class="section page-section">
    <h1>Tambah Data Guru</h1>
    <p>Masukkan identitas guru dengan benar.</p>

    @if($errors->any())
        <div class="alert danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf

            <label>NIP</label>
            <input type="text" name="nip" value="{{ old('nip') }}" required>

            <label>Nama Guru</label>
            <input type="text" name="nama_guru" value="{{ old('nama_guru') }}" required>

            <label>Mata Pelajaran</label>
            <select name="id_mapel" required>
                <option value="">Pilih Mata Pelajaran</option>
                @foreach($mapel as $m)
                    <option value="{{ $m->id_mapel }}"
                        {{ old('id_mapel') == $m->id_mapel ? 'selected' : '' }}>
                        {{ $m->nama_mapel }}
                    </option>
                @endforeach
            </select>

            <label>Alamat</label>
            <textarea name="alamat">{{ old('alamat') }}</textarea>

            <label>Nomor HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}">

            <div class="action-bar">
                <button type="submit" class="btn primary">Simpan Guru</button>
                <a href="{{ route('admin.guru.index') }}" class="btn secondary">Kembali</a>
            </div>
        </form>
    </div>
</section>
@endsection
