<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    private $grade;

    public function __construct(Grade $grade)
    {
        $this->grade = $grade;
    }

    public function index()
    {
        return view('kepegawaian.master-data.grade.index', ['data' => $this->grade->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.grade.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_grade' => ['required', 'string', 'max:30'],
            'label' => ['required', 'string', 'max:30'],
        ]);
        $this->grade->create($request->only('kode_grade', 'label'));
        return redirect()->route('grade.index')->with('success', 'Berhasil tambah Grade');
    }

    public function edit(Grade $grade)
    {
        return view('kepegawaian.master-data.grade.edit', ['grade' => $grade]);
    }

    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'kode_grade' => ['required', 'string', 'max:30'],
            'label' => ['required', 'string', 'max:30'],
        ]);
        $grade->update($request->only('kode_grade', 'label'));
        return redirect()->route('grade.index')->with('success', 'Berhasil ubah Grade');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grade.index')->with('success', 'Berhasil hapus Grade');
    }
}



