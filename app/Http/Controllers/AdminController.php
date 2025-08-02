<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Verifikasi;
use App\Models\Karya;
use App\Models\Prestasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $karyaCount = Karya::count();
        $prestasiCount = Prestasi::count();
        $userCount = User::count();

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $karyaPerDay = Karya::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->selectRaw('DAYNAME(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day')
            ->toArray();

        $prestasiPerDay = Prestasi::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->selectRaw('DAYNAME(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day')
            ->toArray();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $karyaWeekly = [];
        $prestasiWeekly = [];
        foreach ($days as $day) {
            $karyaWeekly[$day] = $karyaPerDay[$day] ?? 0;
            $prestasiWeekly[$day] = $prestasiPerDay[$day] ?? 0;
        }

        return view('admin.beranda.index', compact(
            'karyaCount',
            'prestasiCount',
            'karyaWeekly',
            'prestasiWeekly',
            'userCount',
        ));
    }

    public function indexUserKaryaPrestasi()
    {
        $users = User::with(['karyas', 'prestasis'])->get();

        return view('admin.user.index', compact('users'));
    }

    public function karyaList()
    {
        $karyaList = Karya::with(['user', 'fotos'])->latest()->get();
        return view('admin.karya.index', compact('karyaList'));
    }

    public function prestasiList()
    {
        $prestasiList = Prestasi::with(['user', 'fotos'])->latest()->get();
        return view('admin.prestasi.index', compact('prestasiList'));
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
    public function show($id)
    {
        $user = User::with(['karyas', 'prestasis'])->findOrFail($id);

        $profil = Verifikasi::where(function ($query) use ($user) {
            $query->where(function ($sub) use ($user) {
                $sub->where('verifiable_type', \App\Models\Karya::class)
                    ->whereIn('verifiable_id', $user->karyas->pluck('id'));
            })->orWhere(function ($sub) use ($user) {
                $sub->where('verifiable_type', \App\Models\Prestasi::class)
                    ->whereIn('verifiable_id', $user->prestasis->pluck('id'));
            });
        })
        ->orderBy('created_at', 'desc')
        ->get();

        return view('admin.user.show', compact('user', 'profil'));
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
