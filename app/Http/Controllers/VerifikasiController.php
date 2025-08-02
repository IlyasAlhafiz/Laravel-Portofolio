<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Karya;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class VerifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $verifikasis = Verifikasi::with('verifiable')->orderBy('created_at', 'desc')->get();
        return view('admin.verifikasi.index', compact('verifikasis'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function aksi($slug, $aksi)
    {
        $verifikasi = Verifikasi::whereHas('verifiable', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->firstOrFail();

        if ($verifikasi->status === 'pengajuan') {
            if ($aksi === 'menunggu') {
                $verifikasi->status = 'menunggu';
                if ($verifikasi->verifiable) {
                    $verifikasi->verifiable->status = 'menunggu';
                }
                Alert::success('Berhasil', 'Pengajuan diterima. Status diubah ke menunggu verifikasi ulang.');
            } elseif ($aksi === 'diverifikasi') {
                $verifikasi->status = 'diverifikasi';
                if ($verifikasi->verifiable) {
                    $verifikasi->verifiable->status = 'diverifikasi';
                }
                Alert::info('Ditolak', 'Pengajuan ditolak. Status dikembalikan ke diterima.');
            }
        } else {
            $verifikasi->status = $aksi;
            if ($verifikasi->verifiable) {
                $verifikasi->verifiable->status = $aksi;
            }
            Alert::success('Berhasil','Verifikasi berhasil.');
        }

        $verifikasi->save();
        if ($verifikasi->verifiable) {
            $verifikasi->verifiable->save();
        }

        return redirect()->route('admin.verifikasi.index');
    }

    public function show($slug)
    {
        $verifikasi = Verifikasi::with('verifiable')
            ->whereHas('verifiable', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->firstOrFail();

        return view('admin.verifikasi.show', compact('verifikasi'));
    }
}
