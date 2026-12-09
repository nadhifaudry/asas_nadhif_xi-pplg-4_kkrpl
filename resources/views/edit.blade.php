@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<section class="section page-section">
    <h1>Edit Data Guru</h1>
    <p>Perbarui informasi guru.</p>

    @if($errors->any())
        <div class="alert danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('admin.guru.update', $guru->id_guru) }}"
              method="POST">
            @csrf
            @method('PUT')

            <label>NIP</label>
            <input type="text" name="nip"
                value="{{ old('nip', $guru->nip) }}" required>

            <label>Nama Guru</label>
            <input type="text" name="nama_guru"
                value="{{ old('nama_guru', $guru->nama_guru) }}" required>

            <label>Mata Pelajaran</label>
            <select name="id_mapel" required>
                @foreach($mapel as $m)
                    <option value="{{ $m->id_mapel }}"
                        {{ old('id_mapel', $guru->id_mapel) == $m->id_mapel ? 'selected' : '' }}>
                        {{ $m->nama_mapel }}
                    </option>
                @endforeach
            </select>

            <label>Alamat</label>
            <textarea name="alamat">{{ old('alamat', $guru->alamat) }}</textarea>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                value="{{ old('no_hp', $guru->no_hp) }}">

            <div class="action-bar">
                <button type="submit" class="btn primary">Simpan Perubahan</button>
                <a href="{{ route('admin.guru.index') }}" class="btn secondary">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection
