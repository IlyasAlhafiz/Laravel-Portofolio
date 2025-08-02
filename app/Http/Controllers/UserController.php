<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Karya;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $karya = Karya::where('id_user', $user->id)->count();
        $prestasi = Prestasi::where('id_user', $user->id)->count();
        $karyas = Karya::with(['fotos', 'user'])
                    ->where('id_user', $user->id)
                    ->get();

        $prestasis = Prestasi::with(['fotos', 'user'])
                        ->where('id_user', $user->id)
                        ->get();

        $total = $karya + $prestasi;
        $posts = $karyas->merge($prestasis)->sortByDesc('created_at')->take(3);

        return view('user.beranda.index', compact('karya', 'prestasi', 'posts', 'total'));
    }

    public function profil()
    {
        $user = auth()->user();

        $karyas = $user->karyas()->latest()->get();
        $prestasis = $user->prestasis()->latest()->get();

        return view('user.profil.index', compact('karyas', 'prestasis'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'jenjang' => 'required|string|max:50',
            'kelas' => 'required|string|max:20',
        ]);

        auth()->user()->update($request->only('name', 'email', 'jenjang', 'kelas'));

        alert::success('Berhasil','Profil berhasil diubah');
        return redirect()->route('user.profil.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
