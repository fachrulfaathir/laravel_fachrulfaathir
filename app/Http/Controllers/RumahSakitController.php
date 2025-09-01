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

    public function store(Request $request) {
        RumahSakit::create($request->all());
        return redirect()->back()->with('success','Rumah Sakit ditambahkan');
    }

    public function update(Request $request, $id) {
        $rs = RumahSakit::findOrFail($id);
        $rs->update($request->all());
        return redirect()->back()->with('success','Rumah Sakit diperbarui');
    }

    public function destroy($id) {
        $rs = RumahSakit::findOrFail($id);
        $rs->delete();
        return response()->json(['success'=>true]); // untuk ajax
    }
}
