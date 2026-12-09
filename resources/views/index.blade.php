@extends('layouts.app')

@section('title', 'Kelola Guru')

@section('content')
<section class="section page-section">
    <span class="eyebrow">ADMIN PANEL</span>
    <h1>Data Guru</h1>
    <p>Kelola identitas guru dan mata pelajaran.</p>

    <div class="action-bar">
        <a href="{{ route('admin.guru.create') }}" class="btn primary">
            + Tambah Guru
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn secondary">
            Dashboard
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($guru as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->nama_guru }}</td>
                    <td>{{ $item->nama_mapel ?? '-' }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->no_hp }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.guru.edit', $item->id_guru) }}"
                               class="btn edit-btn">Edit</a>

                            <form action="{{ route('admin.guru.destroy', $item->id_guru) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn danger-btn">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty">Belum ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
