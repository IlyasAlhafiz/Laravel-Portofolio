<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\User;
use App\Models\Verifikasi;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $karyas = Karya::with(['user', 'fotos' => function ($query) {
            $query->where('cover', 1);
        }])
        ->where('status', 'diverifikasi')
        ->get();

        $prestasis = Prestasi::with(['user', 'fotos' => function ($query) {
            $query->where('cover', 1);
        }])
        ->where('status', 'diverifikasi')
        ->get();

        $karyaTerbaru = Karya::with(['fotos', 'user'])
            ->where('status', 'diverifikasi')
            ->latest()
            ->first();

        $posts = Karya::where('status', 'diverifikasi')
            ->latest()
            ->take(3)
            ->get();

        $jumlahSiswa = User::count();
        $jumlahKarya = Karya::where('status', 'diverifikasi')->count();
        $jumlahPrestasi = Prestasi::where('status', 'diverifikasi')->count();

        return view('welcome', compact('karyas', 'prestasis', 'karyaTerbaru', 'posts', 'jumlahSiswa', 'jumlahKarya', 'jumlahPrestasi'));
    }

    public function showkarya($slug)
    {
        $karya = Karya::with(['fotos', 'user'])
            ->where('slug', $slug)
            ->where('status', 'diverifikasi')
            ->firstOrFail();

        $latestKaryas = Karya::latest()
            ->where('id', '!=', $karya->id)
            ->where('status', 'diverifikasi')
            ->take(3)
            ->get();

        return view('karya', compact('karya', 'latestKaryas'));
    }

    public function showprestasi($slug)
    {
        $prestasi = Prestasi::with(['fotos', 'user'])
            ->where('slug', $slug)
            ->where('status', 'diverifikasi')
            ->firstOrFail();

        $latestPrestasis = Prestasi::latest()
            ->where('id', '!=', $prestasi->id)
            ->where('status', 'diverifikasi')
            ->take(3)
            ->get();

        return view('prestasi', compact('prestasi', 'latestPrestasis'));
    }

    public function pending()
    {
            $karyas = Karya::with(['user', 'fotos' => function ($query) {
                $query->where('cover', 1);
            }])
            ->where('status', 'diverifikasi')
            ->get();

            $prestasis = Prestasi::with(['user', 'fotos' => function ($query) {
                $query->where('cover', 1);
            }])
            ->where('status', 'diverifikasi')
            ->get();
            return view('pending', compact('karyas','prestasis'));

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
