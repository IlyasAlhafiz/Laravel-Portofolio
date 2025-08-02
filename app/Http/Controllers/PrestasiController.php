<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Verifikasi;
use App\Models\PrestasiFoto;
use RealRashid\SweetAlert\Facades\Alert;

class PrestasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestasi = Prestasi::with('user')->where('id_user', Auth::id())->orderBy('id','desc')->get();
        return view('user.prestasi.index', compact('prestasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.prestasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'tingkat' => 'required|string|max:100',
            'penyelenggara' => 'required|string|max:100',
            'cover' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'file_foto.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'nama.required' => 'Nama prestasi wajib diisi.',
            'nama.max' => 'Nama prestasi maksimal 150 karakter.',
            'tingkat.required' => 'Tingkat prestasi wajib diisi.',
            'tingkat.max' => 'Tingkat prestasi maksimal 100 karakter.',
            'penyelenggara.required' => 'Penyelenggara wajib diisi.',
            'penyelenggara.max' => 'Penyelenggara maksimal 100 karakter.',
            'cover.required' => 'Cover wajib diunggah.',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat jpg, jpeg, png, gif, atau webp.',
            'cover.max' => 'Ukuran cover maksimal 2MB.',
            'file_foto.*.image' => 'File foto harus berupa gambar.',
            'file_foto.*.mimes' => 'File foto harus berformat jpg, jpeg, png, gif, atau webp.',
            'file_foto.*.max' => 'Ukuran file foto maksimal 2MB.',
        ]);

        $prestasi = New Prestasi;
        $prestasi->id_user = Auth::id();
        $prestasi->nama = $request->nama;
        $prestasi->slug = Str::slug($request->nama);
        $prestasi->tingkat = $request->tingkat;
        $prestasi->penyelenggara = $request->penyelenggara;
        $prestasi->status = 'menunggu';
        $prestasi->save();

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('prestasi', 'public');
            $prestasi->fotos()->create([
                'file_foto' => $coverPath,
                'cover' => true,
            ]);
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('prestasi', 'public');
                $prestasi->fotos()->create([
                    'file_foto' => $path
                ]);
            }
        }

        $prestasi->verifikasi()->create(['status' => 'menunggu']);
        
        Alert::success('Berhasil', 'Prestasi berhasil ditambahkan.');
        return redirect()->route('user.prestasi.index');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prestasi $prestasi)
    {
        if ($prestasi->status === 'diverifikasi') {
            return redirect()->route('user.prestasi.index')->with('error', 'Prestasi yang sudah diverifikasi tidak dapat diedit.');
        }

        $prestasi->load('fotos');
        return view('user.prestasi.edit', compact('prestasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestasi $prestasi)
    {
        if ($prestasi->status === 'diverifikasi') {
            return redirect()->route('user.prestasi.index')->with('error', 'Prestasi yang sudah diverifikasi tidak dapat diubah.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'tingkat' => 'required|string|max:100',
            'penyelenggara' => 'required|string|max:100',
            'file_foto.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'nama.required' => 'Nama prestasi wajib diisi.',
            'nama.max' => 'Nama prestasi maksimal 150 karakter.',
            'tingkat.required' => 'Tingkat prestasi wajib diisi.',
            'tingkat.max' => 'Tingkat prestasi maksimal 100 karakter.',
            'penyelenggara.required' => 'Penyelenggara wajib diisi.',
            'penyelenggara.max' => 'Penyelenggara maksimal 100 karakter.',
            'file_foto.*.image' => 'File foto harus berupa gambar.',
            'file_foto.*.mimes' => 'File foto harus berformat jpg, jpeg, png, gif, atau webp.',
            'file_foto.*.max' => 'Ukuran file foto maksimal 2MB.',
        ]);

        $prestasi->nama = $request->nama;
        $prestasi->slug = Str::slug($request->nama);
        $prestasi->tingkat = $request->tingkat;
        $prestasi->penyelenggara = $request->penyelenggara;
        $prestasi->status = 'menunggu';

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
            $path = $file->store('prestasi', 'public');
            $prestasi->fotos()->create(['file_foto' => $path]);
        }
        }

        if ($prestasi->verifikasi) {
            $prestasi->verifikasi->update(['status' => 'menunggu']);
        }

        $prestasi->save();

        Alert::success('Berhasil', 'Prestasi berhasil diperbarui.');
        return redirect()->route('user.prestasi.index');
    }

    public function setCover($id)
    {
        $foto = PrestasiFoto::findOrFail($id);

        if ($foto->prestasi->id_user !== Auth::id()) {
            abort(403, 'Tidak diizinkan');
        }

        PrestasiFoto::where('id_prestasi', $foto->id_prestasi)->update(['cover' => false]);

        $foto->cover = true;
        $foto->save();

        Alert::success('Berhasil', 'Cover berhasil diubah.');
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestasi $prestasi)
    {
        foreach ($prestasi->fotos as $foto) {
            Storage::disk('public')->delete($foto->file_foto);
            $foto->delete();
        }

        if ($prestasi->file_foto) {
            Storage::disk('public')->delete($prestasi->file_foto);
        }

        if ($prestasi->verifikasi) {
            $prestasi->verifikasi->delete();
        }

        $prestasi->delete();

        Alert::success('Berhasil', 'Prestasi berhasil dihapus.');
        return redirect()->back();
    }

    public function destroyFoto($id)
    {
        $foto = PrestasiFoto::findOrFail($id);

        if ($foto->prestasi->id_user !== Auth::id()) {
            abort(403, 'Tidak diizinkan');
        }

        Storage::disk('public')->delete($foto->file_foto);
        $foto->delete();

        Alert::success('Berhasil', 'Foto berhasil dihapus.');
        return back();
    }
}
