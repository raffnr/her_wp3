<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan.
     */
    public function index()
    {
        $dataPelanggan = Pelanggan::latest()->paginate(5); 
        return view('pelanggan.index', compact('dataPelanggan'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Menampilkan form untuk menambah data baru.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data sesuai permintaan soal
        $request->validate([
            'nama'  => 'required|max:25',
            'email' => 'required|email',
            'hp'    => 'required|numeric|min_digits:10|max_digits:13',
        ]);

        // Membuat data baru
        Pelanggan::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan telah berhasil disimpan.');
    }

    /**
     * Menampilkan detail satu pelanggan.
     */
    public function show(Pelanggan $pelanggan)
    {
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    /**
     * Mengupdate data di database.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        // Validasi data
        $request->validate([
            'nama'  => 'required|max:25',
            'email' => 'required|email',
            'hp'    => 'required|numeric|min_digits:10|max_digits:13',
        ]);

        // Update data
        $pelanggan->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan telah berhasil diperbarui.');
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('pelanggan.index')
                         ->with('success', 'Data pelanggan telah berhasil dihapus.');
    }
}