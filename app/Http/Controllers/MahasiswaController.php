<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller // nama kelas controller harus sama dengan nama file
{
    // Fungsi yang tampil secara default (menampilkan halaman index)
    public function index()
    {
        return view('mahasiswa.index'); // memanggil view resources/views/mahasiswa/index.blade.php
    }

    // Fungsi untuk pengambilan data JSON
    public function getData()
    {
        $mahasiswas = Mahasiswa::latest()->get(); // Mengambil data dari model Mahasiswa secara descending
        return response()->json(['data' => $mahasiswas]); // Mengembalikan data dalam format JSON
    }

    // Fungsi untuk menyimpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'prodi' => 'required',
        ]);

        Mahasiswa::create($request->all()); // Menghubungkan ke model Mahasiswa
        return response()->json(['message' => 'Data berhasil disimpan']); // Respons JSON sukses
    }

    // Fungsi untuk menampilkan data berdasarkan ID (edit)
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::find($id); // Mencocokkan ID masukan dengan model
        return response()->json($mahasiswa); // Mengembalikan data JSON
    }

    // Fungsi untuk memperbarui data di database
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'prodi' => 'required',
        ]);

        Mahasiswa::find($id)->update($request->all()); // Menghubungkan ke model Mahasiswa
        return response()->json(['message' => 'Data berhasil diperbarui']); // Respons JSON sukses
    }

    // Fungsi untuk menghapus data berdasarkan ID
    public function destroy($id)
    {
        Mahasiswa::destroy($id); // Menghapus data by ID dari database
        return response()->json(['message' => 'Data berhasil dihapus']); // Respons JSON sukses
    }
}
