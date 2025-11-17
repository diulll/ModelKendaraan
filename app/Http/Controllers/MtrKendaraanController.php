<?php

namespace App\Http\Controllers;

use App\Http\Requests\MtrKendaraanRequest;
use App\Models\MtrKendaraan;
use App\Models\MtrModel;
use App\Models\MtrWarna;
use Illuminate\Http\Request;

class MtrKendaraanController extends Controller
{
    private function getRelatedData()
    {
        return [
            'models' => MtrModel::all(),
            'warnas' => MtrWarna::all(),
        ];
    }

    public function index()
    {
        return view('mtrKendaraan.index', [
            'kendaraans' => MtrKendaraan::with('model', 'warna')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('mtrKendaraan.create', $this->getRelatedData());
    }

    public function store(MtrKendaraanRequest $request)
    {
        MtrKendaraan::create($request->validated());
        return redirect()->route('mtrKendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function show(MtrKendaraan $mtrKendaraan)
    {
        return view('mtrKendaraan.show', compact('mtrKendaraan'));
    }

    public function edit(MtrKendaraan $mtrKendaraan)
    {
        return view('mtrKendaraan.edit', array_merge(
            compact('mtrKendaraan'),
            $this->getRelatedData()
        ));
    }

    public function update(MtrKendaraanRequest $request, MtrKendaraan $mtrKendaraan)
    {
        $mtrKendaraan->update($request->validated());
        return redirect()->route('mtrKendaraan.index')->with('success', 'Kendaraan berhasil diperbarui');
    }

    public function destroy(MtrKendaraan $mtrKendaraan)
    {
        $mtrKendaraan->delete();
        return redirect()->route('mtrKendaraan.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}
