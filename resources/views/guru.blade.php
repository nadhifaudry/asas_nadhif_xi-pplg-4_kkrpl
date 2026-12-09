@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<section class="section page-section">
    <span class="eyebrow">INFORMASI PPLG</span>
    <h1>Data Guru</h1>
    <p>Daftar tenaga pendidik dan mata pelajaran yang diampu.</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guru as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nip }}</td>
                    <td>{{ $item->nama_guru }}</td>
                    <td>{{ $item->nama_mapel ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty">
                        Belum ada data guru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
