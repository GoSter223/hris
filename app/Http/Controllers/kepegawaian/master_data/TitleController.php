<?php

namespace App\Http\Controllers\kepegawaian\master_data;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTitleRequest;
use App\Http\Requests\UpdateTitleRequest;
use App\Models\kepegawaian\master_data\Title;

class TitleController extends Controller
{
    private $title;

    public function __construct(Title $title)
    {
        $this->title = $title;
    }

    public function index()
    {
        return view('kepegawaian.master-data.title.index', ['data' => $this->title->getAllData()]);
    }

    public function create()
    {
        return view('kepegawaian.master-data.title.create');
    }

    public function store(StoreTitleRequest $request)
    {
        try {
            $this->title->create($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal tambah Title');
        }
        return redirect()->route('title.index')->with('success', 'Berhasil tambah Title');
    }

    public function edit(Title $title)
    {
        return view('kepegawaian.master-data.title.edit', ['title' => $title]);
    }

    public function update(UpdateTitleRequest $request, Title $title)
    {
        try {
            $title->update($request->validated());
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal ubah Title');
        }
        return redirect()->route('title.index')->with('success', 'Berhasil ubah Title');
    }

    public function destroy(Title $title)
    {
        $title->delete();
        return redirect()->route('title.index')->with('success', 'Berhasil hapus Title');
    }
}


