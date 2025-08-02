<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karya;
Use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class pendingcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function indexs()
    {
        $karya = Karya::with(['user', 'fotos' => function ($query) {
            $query->where('cover', 1);
        }])
        ->where('status', 'menunggu')
        ->get();

        $prestasi = Prestasi::with(['user', 'fotos' => function ($query) {
            $query->where('cover', 1);
        }])
        ->where('status', 'menunggu')
        ->get();
        
        $karyaCount = Karya::where('status', 'menunggu')->count();
        $prestasiCount = Prestasi::where('status', 'menunggu')->count();
        return view('pending', compact('karya','prestasi','karyaCount','prestasiCount'));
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
