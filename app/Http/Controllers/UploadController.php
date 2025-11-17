<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Simpan file
        $path = $request->file('file')->store('uploads', 'public');

        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(), // hubungkan ke user login
        ]);

        return back()->with('success', 'File berhasil diupload');
    }

    public function destroy(Upload $upload)
    {
        // Pastikan hanya pemilik file yang bisa hapus
        if ($upload->user_id !== auth()->id()) {
            abort(403, 'Tidak boleh menghapus file orang lain.');
        }

        // Hapus file dari storage
        \Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus');
    }
}
