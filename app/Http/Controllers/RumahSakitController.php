<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index() {
        $data = RumahSakit::all();
        return view('rumahsakit.index', compact('data'));
    }

    public function create() {
        return view('rumahsakit.create');
    }

    public function edit($id) {
        $rs = RumahSakit::findOrFail($id);
        return view('rumahsakit.edit', compact('rs'));
    }

    public function store(Request $request) {
        RumahSakit::create($request->all());
        return redirect()->route('rumah-sakit.index')->with('success', 'Rumah Sakit ditambahkan');
    }

    public function update(Request $request, $id) {
        $rs = RumahSakit::findOrFail($id);
        $rs->update($request->all());
        return redirect()->route('rumah-sakit.index')->with('success', 'Rumah Sakit diperbarui');
    }

    public function destroy($id) {
        $rs = RumahSakit::findOrFail($id);
        $rs->delete();
        return response()->json(['success' => true]);
    }
    public function show($id) {
        $rs = RumahSakit::findOrFail($id);
        return view('rumahsakit.show', compact('rs'));
    }

}
