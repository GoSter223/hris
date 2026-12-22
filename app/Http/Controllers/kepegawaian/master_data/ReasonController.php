<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Models\kepegawaian\master_data\Reason;
use Illuminate\Http\Request;

class ReasonController extends Controller
{
    private $reason;

    public function __construct(Reason $reason)
    {
        $this->reason = $reason;
    }

    public function index()
    {
        return view('kepegawaian.master-data.reason.index', ['data' => $this->reason->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.reason.create');
    }

    public function store(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:120']);
        $this->reason->create($request->only('kode', 'label'));
        return redirect()->route('reason.index')->with('success', 'Berhasil tambah Reason');
    }

    public function edit(Reason $reason)
    {
        return view('kepegawaian.master-data.reason.edit', compact('reason'));
    }

    public function update(Request $request, Reason $reason)
    {
        $request->validate(['kode' => 'required|string|max:10', 'label' => 'required|string|max:120']);
        $reason->update($request->only('kode', 'label'));
        return redirect()->route('reason.index')->with('success', 'Berhasil ubah Reason');
    }

    public function destroy(Reason $reason)
    {
        $reason->delete();
        return redirect()->route('reason.index')->with('success', 'Berhasil hapus Reason');
    }
}


