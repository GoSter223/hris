<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\CompanyCode;
use Illuminate\Http\Request;

class CompanyCodeController extends Controller
{
    private $companyCode;

    public function __construct(CompanyCode $companyCode)
    {
        $this->companyCode = $companyCode;
    }

    public function index()
    {
        return view('kepegawaian.master-data.company-code.index', ['data' => $this->companyCode->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.company-code.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:200']);
        $this->companyCode->create($request->only('kode', 'label'));
        return redirect()->route('company-code.index')->with('success', 'Berhasil tambah Company Code');
    }

    public function edit(CompanyCode $company_code)
    {
        return view('kepegawaian.master-data.company-code.edit', ['companyCode' => $company_code]);
    }

    public function update(Request $request, CompanyCode $company_code)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:200']);
        $company_code->update($request->only('kode', 'label'));
        return redirect()->route('company-code.index')->with('success', 'Berhasil ubah Company Code');
    }

    public function destroy(CompanyCode $company_code)
    {
        $company_code->delete();
        return redirect()->route('company-code.index')->with('success', 'Berhasil hapus Company Code');
    }
}


