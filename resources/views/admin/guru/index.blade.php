@extends('layouts.app')

@section('title', 'Data Guru Admin')

@section('content')
<section class="section page-section">

    <div class="section-heading">
        <p class="eyebrow">ADMIN PANEL</p>
        <h1>Data Guru</h1>
        <p>Kelola seluruh data guru PPLG.</p>
    </div>

    <div class="action-bar">
        <a href="/admin/guru/tambah" class="btn primary">
            + Tambah Guru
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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($guru as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->nama_guru }}</td>
                    <td>{{ $item->nama_mapel ?? '-' }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="/admin/guru/edit/{{ $item->id_guru }}"
                               class="btn edit-btn">
                                Edit
                            </a>

                            <form action="/admin/guru/hapus/{{ $item->id_guru }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus guru ini?')">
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
                    <td colspan="5" class="empty">
                        Belum ada data guru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>
@endsection
