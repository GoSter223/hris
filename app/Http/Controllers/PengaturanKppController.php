<?php

namespace App\Http\Controllers;

use App\Models\PengaturanKpp;
use Illuminate\Http\Request;

class PengaturanKppController extends Controller
{
    public function index()
    {
        $data = [
            'pengaturanKpp' => PengaturanKpp::all(),
        ];

        return view('perpajakan.pengaturan_kkp.index', $data);
    }

    public function create()
    {
        return view('perpajakan.pengaturan_kkp.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validatedData = $request->validate(
            [
                'nama_kpp' => 'required|string|max:100',
                'alamat_1' => 'required|string|max:255',
                'alamat_2' => 'required|string|max:255',
                'email' => 'required|email|max:100',
                'telepon' => 'required|string|max:20',
                'npwp_pemotong' => 'required|string|max:20',
                'nama_pemotong' => 'required|string|max:100',
                'npwp_pejabat' => 'required|string|max:20',
                'nama_pejabat' => 'required|string|max:100',
            ],
            [
                'nama_kpp.required' => 'Nama KPP wajib diisi.',
                'npwp_pejabat.required' => 'NPWP Pejabat wajib diisi.',
                'nama_pejabat.required' => 'Nama Pejabat wajib diisi.',
                'telepon.required' => 'Nomor Telepon wajib diisi.',
                'npwp_pemotong.required' => 'NPWP Pemotong wajib diisi.',
                'nama_pemotong.required' => 'Nama Pemotong wajib diisi.',
                'alamat_1.required' => 'Alamat 1 wajib diisi.',
                'alamat_2.required' => 'Alamat 2 wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'nama_kpp.string' => 'Nama KPP harus berupa string.',
                'alamat_1.string' => 'Alamat 1 harus berupa string.',
                'alamat_2.string' => 'Alamat 2 harus berupa string.',
                'email.email' => 'Email harus berupa alamat email yang valid.',
                'telepon.string' => 'Nomor Telepon harus berupa text.',
                'npwp_pemotong.string' => 'NPWP Pemotong harus berupa string.',
                'nama_pemotong.string' => 'Nama Pemotong harus berupa string.',
                'npwp_pejabat.string' => 'NPWP Pejabat harus berupa string.',
                'nama_pejabat.string' => 'Nama Pejabat harus berupa string.',
                'nama_kpp.max' => 'Nama KPP tidak boleh lebih dari 100 karakter.',
                'telepon.max' => 'Nomor Telepon tidak boleh lebih dari 20 karakter.',
                'npwp_pemotong.max' => 'NPWP Pemotong tidak boleh lebih dari 20 karakter.',
                'nama_pemotong.max' => 'Nama Pemotong tidak boleh lebih dari 100 karakter.',
                'npwp_pejabat.max' => 'NPWP Pejabat tidak boleh lebih dari 20 karakter.',
                'nama_pejabat.max' => 'Nama Pejabat tidak boleh lebih dari 100 karakter.',
            ]
        );

        // dd($request->all());
        PengaturanKpp::create($validatedData);

        return redirect()->route('pengaturanKpp')->with('success', 'Pengaturan KPP created successfully.');
    }

    public function edit(PengaturanKpp $pengaturanKpp)
    {
        return view('perpajakan.pengaturan_kkp.edit', compact('pengaturanKpp'));
    }

    public function update(Request $request, PengaturanKpp $pengaturanKpp)
    {
        $validatedData = $request->validate(
            [
                'nama_kpp' => 'required|string|max:100',
                'alamat_1' => 'required|string|max:255',
                'alamat_2' => 'nullable|string|max:255',
                'email' => 'required|email|max:100',
                'telepon' => 'required|string|max:20',
                'npwp_pemotong' => 'required|string|max:20',
                'nama_pemotong' => 'required|string|max:100',
                'npwp_pejabat' => 'required|string|max:20',
                'nama_pejabat' => 'required|string|max:100',
            ],
            [
                'nama_kpp.required' => 'Nama KPP wajib diisi.',
                'npwp_pejabat.required' => 'NPWP Pejabat wajib diisi.',
                'nama_pejabat.required' => 'Nama Pejabat wajib diisi.',
                'telepon.required' => 'Nomor Telepon wajib diisi.',
                'npwp_pemotong.required' => 'NPWP Pemotong wajib diisi.',
                'nama_pemotong.required' => 'Nama Pemotong wajib diisi.',
                'alamat_1.required' => 'Alamat 1 wajib diisi.',
                'alamat_2.required' => 'Alamat 2 wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'nama_kpp.string' => 'Nama KPP harus berupa string.',
                'alamat_1.string' => 'Alamat 1 harus berupa string.',
                'alamat_2.string' => 'Alamat 2 harus berupa string.',
                'email.email' => 'Email harus berupa alamat email yang valid.',
                'telepon.string' => 'Nomor Telepon harus berupa text.',
                'npwp_pemotong.string' => 'NPWP Pemotong harus berupa string.',
                'nama_pemotong.string' => 'Nama Pemotong harus berupa string.',
                'npwp_pejabat.string' => 'NPWP Pejabat harus berupa string.',
                'nama_pejabat.string' => 'Nama Pejabat harus berupa string.',
                'nama_kpp.max' => 'Nama KPP tidak boleh lebih dari 100 karakter.',
                'telepon.max' => 'Nomor Telepon tidak boleh lebih dari 20 karakter.',
                'npwp_pemotong.max' => 'NPWP Pemotong tidak boleh lebih dari 20 karakter.',
                'nama_pemotong.max' => 'Nama Pemotong tidak boleh lebih dari 100 karakter.',
                'npwp_pejabat.max' => 'NPWP Pejabat tidak boleh lebih dari 20 karakter.',
                'nama_pejabat.max' => 'Nama Pejabat tidak boleh lebih dari 100 karakter.',
            ]
        );

        $pengaturanKpp->update($validatedData);

        return redirect()->route('pengaturanKpp')->with('success', 'Pengaturan KPP updated successfully.');
    }

    public function destroy(PengaturanKpp $pengaturanKpp)
    {
        $pengaturanKpp->delete();

        return redirect()->route('pengaturanKpp')->with('success', 'Pengaturan KPP deleted successfully.');
    }
}
