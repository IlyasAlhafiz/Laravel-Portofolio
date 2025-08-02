<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Verifikasi;
use App\Models\KaryaFoto;
use RealRashid\SweetAlert\Facades\Alert;

class KaryaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karya = Karya::with(['user', 'fotos'])->where('id_user', Auth::id())->orderBy('id','desc')->get();
        return view('user.karya.index', compact('karya'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.karya.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'cover' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'file_foto.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 100 karakter.',
            'cover.required' => 'Cover wajib diunggah.',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat jpg, jpeg, png, gif, atau webp.',
            'cover.max' => 'Ukuran cover maksimal 2MB.',
            'file_foto.*.image' => 'Setiap foto harus berupa gambar.',
            'file_foto.*.mimes' => 'Setiap foto harus berformat jpg, jpeg, png, gif, atau webp.',
            'file_foto.*.max' => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        $karya = New Karya;
        $karya->id_user = Auth::id();
        $karya->judul = $request->judul;
        $karya->slug = Str::slug($request->judul);
        $karya->deskripsi = $request->deskripsi;
        $karya->kategori = $request->kategori;
        $karya->status = 'menunggu';
        $karya->save();

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('karya', 'public');
            $karya->fotos()->create([
                'file_foto' => $coverPath,
                'cover' => true,
            ]);
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('karya', 'public');
                $karya->fotos()->create([
                    'file_foto' => $path
                ]);
            }
        }

        $karya->verifikasi()->create(['status' => 'menunggu']);

        Alert::success('Berhasil', 'Karya berhasil ditambahkan.');
        return redirect()->route('user.karya.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Karya $karya)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Karya $karya)
    {
        if ($karya->status === 'diverifikasi') {
            Alert::error('Gagal', 'Karya yang sudah diverifikasi tidak dapat diedit.');
            return redirect()->route('user.karya.index');
        }

        $karya->load('fotos');
        return view('user.karya.edit', compact('karya'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karya $karya)
    {
        if ($karya->status === 'diverifikasi') {
            return redirect()->route('user.karya.index')->with('error', 'Karya yang sudah diverifikasi tidak dapat diubah.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'file_foto.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'kategori' => 'required|string|max:100',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 100 karakter.',
            'file_foto.*.image' => 'Setiap foto harus berupa gambar.',
            'file_foto.*.mimes' => 'Setiap foto harus berformat jpg, jpeg, png, gif, atau webp.',
            'file_foto.*.max' => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        $karya->judul = $request->judul;
        $karya->slug = Str::slug($request->judul);
        $karya->deskripsi = $request->deskripsi;
        $karya->kategori = $request->kategori;
        $karya->status = 'menunggu';

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('karya', 'public');
                $karya->fotos()->create(['file_foto' => $path]);
            }
        }

        $karya->verifikasi()->update(['status' => 'menunggu']);

        $karya->save();

        Alert::success('Berhasil', 'Karya berhasil diperbarui.');
        return redirect()->route('user.karya.index');
    }

    public function setCover($id)
    {
        $foto = KaryaFoto::findOrFail($id);

        if ($foto->karya->id_user !== Auth::id()) {
            abort(403, 'Tidak diizinkan');
        }

        KaryaFoto::where('id_karya', $foto->id_karya)->update(['cover' => false]);

        $foto->cover = true;
        $foto->save();

        Alert::success('Berhasil', 'Cover berhasil diubah.');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karya $karya)
    {
        foreach ($karya->fotos as $foto) {
            Storage::disk('public')->delete($foto->file_foto);
            $foto->delete();
        }

        if ($karya->file_foto) {
            Storage::disk('public')->delete($karya->file_foto);
        }

        if ($karya->verifikasi) {
            $karya->verifikasi->delete();
        }

        $karya->delete();

        Alert::success('Berhasil', 'Karya berhasil dihapus.');
        return redirect()->back();
    }

    public function destroyFoto($id)
    {
        $foto = KaryaFoto::findOrFail($id);

        if ($foto->karya->id_user !== Auth::id()) {
            abort(403, 'Tidak diizinkan');
        }

        Storage::disk('public')->delete($foto->file_foto);
        $foto->delete();

        Alert::success('Berhasil', 'Foto berhasil dihapus.');
        return back();
    }
    
}
