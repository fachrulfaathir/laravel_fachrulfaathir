<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request) {
        $rumahSakitId = $request->get('rumah_sakit_id');
        $rumahSakits = RumahSakit::all();

        $data = Pasien::with('rumahSakit')
                ->when($rumahSakitId, fn($q) => $q->where('rumah_sakit_id', $rumahSakitId))
                ->get();

        return view('pasiens.index', compact('data', 'rumahSakits', 'rumahSakitId'));
    }

    public function create() {
        $rumahSakits = RumahSakit::all();
        return view('pasiens.create', compact('rumahSakits'));
    }

    public function edit($id) {
        $pasien = Pasien::findOrFail($id);
        $rumahSakits = RumahSakit::all();
        return view('pasiens.edit', compact('pasien', 'rumahSakits'));
    }

    public function store(Request $request) {
        Pasien::create($request->all());
        return redirect()->route('pasien.index')->with('success', 'Pasien ditambahkan');
    }

    public function update(Request $request, $id) {
        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());
        return redirect()->route('pasien.index')->with('success', 'Pasien diperbarui');
    }

    public function destroy($id) {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();
        return response()->json(['success' => true]);
    }

    public function show($id) {
        $pasien = Pasien::with('rumahSakit')->findOrFail($id);
        return view('pasiens.show', compact('pasien'));
    }

}
