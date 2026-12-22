<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\BusinessArea;
use Illuminate\Http\Request;

class BusinessAreaController extends Controller
{
    private $businessArea;

    public function __construct(BusinessArea $businessArea)
    {
        $this->businessArea = $businessArea;
    }

    public function index()
    {
        return view('kepegawaian.master-data.business-area.index', ['data' => $this->businessArea->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.business-area.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:200']);
        $this->businessArea->create($request->only('kode', 'label'));
        return redirect()->route('business-area.index')->with('success', 'Berhasil tambah Business Area');
    }

    public function edit(BusinessArea $business_area)
    {
        return view('kepegawaian.master-data.business-area.edit', ['businessArea' => $business_area]);
    }

    public function update(Request $request, BusinessArea $business_area)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:200']);
        $business_area->update($request->only('kode', 'label'));
        return redirect()->route('business-area.index')->with('success', 'Berhasil ubah Business Area');
    }

    public function destroy(BusinessArea $business_area)
    {
        $business_area->delete();
        return redirect()->route('business-area.index')->with('success', 'Berhasil hapus Business Area');
    }
}


