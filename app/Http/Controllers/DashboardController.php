<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DataPegawai;

class DashboardController extends Controller
{
    public function chart()
    {
        // Data untuk chart Title (pengganti Jabatan)
        $titleData = DataPegawai::select('title', DB::raw('count(*) as total'))
            ->whereNotNull('title')
            ->groupBy('title')
            ->pluck('total', 'title');
        $labels = $titleData->keys();
        $values = $titleData->values();
        
        // Data untuk chart Jenis Kelamin (pengganti Jenis Pegawai)
        $jenisData = DataPegawai::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->whereNotNull('jenis_kelamin')
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin');
        $labelsJenis = $jenisData->keys();
        $valuesJenis = $jenisData->values();
        // data unit dan jumlah pegawai
        // data unit dan jumlah pegawai
        // app/Http/Controllers/DashboardController.php

// ...

// data unit dan jumlah pegawai
$unitData = DB::table('users')
->select(
    'unit_pelaksana.nama_unit_pelaksana',
    DB::raw('count(users.id) as total_pegawai')
)
// Gunakan 'users.kd_unit' untuk join ke 'unit_pelaksana.id_unit_pelaksana'
->join('unit_pelaksana', 'users.kd_unit_pelaksana', '=', 'unit_pelaksana.id_unit_pelaksana')
->groupBy('unit_pelaksana.nama_unit_pelaksana')
->get();

// Kode selanjutnya untuk memisahkan labels dan values sudah benar
$labelsUnit = $unitData->pluck('nama_unit_pelaksana');
$valuesUnit = $unitData->pluck('total_pegawai');

// ...
        return view('dashboard', compact('labels', 'values', 'labelsJenis', 'valuesJenis', 'labelsUnit', 'valuesUnit'));
    }
}
