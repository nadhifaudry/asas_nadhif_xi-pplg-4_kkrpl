<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilPplgController extends Controller
{
    // DASHBOARD PENGUNJUNG
    public function dashboard()
    {
        $jumlahGuru = DB::table('tbl_guru')->count();
        $jumlahMapel = DB::table('tbl_mapel')->count();

        return view('dashboard', compact('jumlahGuru', 'jumlahMapel'));
    }

    // DATA GURU PENGUNJUNG
    public function guruPublik()
    {
        $guru = DB::table('tbl_guru')
            ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->get();

        return view('guru', compact('guru'));
    }

    // ABOUT
    public function about()
    {
        return view('profile');
    }

    // DASHBOARD ADMIN
    public function adminDashboard()
    {
        $jumlahGuru = DB::table('tbl_guru')->count();
        $jumlahMapel = DB::table('tbl_mapel')->count();

        return view('admin.dashboard', compact('jumlahGuru', 'jumlahMapel'));
    }

    // DAFTAR GURU ADMIN
    public function index()
    {
        $guru = DB::table('tbl_guru')
            ->leftJoin('tbl_mapel', 'tbl_guru.id_mapel', '=', 'tbl_mapel.id_mapel')
            ->select('tbl_guru.*', 'tbl_mapel.nama_mapel')
            ->get();

        return view('admin.guru.index', compact('guru'));
    }

    // FORM TAMBAH
    public function create()
    {
        $mapel = DB::table('tbl_mapel')->get();

        return view('admin.guru.create', compact('mapel'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|max:20|unique:tbl_guru,nip',
            'nama_guru' => 'required|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'alamat' => 'nullable|max:150',
            'no_hp' => 'nullable|max:20',
        ]);

        DB::table('tbl_guru')->insert([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'id_mapel' => $request->id_mapel,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id)
    {
        $guru = DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->first();

        abort_if(!$guru, 404);

        $mapel = DB::table('tbl_mapel')->get();

        return view('admin.guru.edit', compact('guru', 'mapel'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|max:20|unique:tbl_guru,nip,' . $id . ',id_guru',
            'nama_guru' => 'required|max:100',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'alamat' => 'nullable|max:150',
            'no_hp' => 'nullable|max:20',
        ]);

        DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->update([
                'nip' => $request->nip,
                'nama_guru' => $request->nama_guru,
                'id_mapel' => $request->id_mapel,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
            ]);

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // HAPUS
    public function destroy($id)
    {
        DB::table('tbl_guru')
            ->where('id_guru', $id)
            ->delete();

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
