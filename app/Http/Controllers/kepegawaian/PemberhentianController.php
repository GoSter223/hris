<?php

namespace App\Http\Controllers\kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\kepegawaian\Pemberhentian;
use App\Models\kepegawaian\master_data\AlasanBerhenti;
use App\Models\kepegawaian\master_data\JenisDplk;
use App\Models\kepegawaian\master_data\Grade;
use Illuminate\Http\Request;
use App\Models\kepegawaian\master_data\Agama;
use App\Models\kepegawaian\master_data\JenisKelamin;

class PemberhentianController extends Controller
{
    public function index()
    {
        $agamaMap = Agama::pluck('label', 'id');
        $jkMap = JenisKelamin::pluck('label', 'id');
        $alasanMap = AlasanBerhenti::pluck('name', 'id');
        $dplkMap = JenisDplk::pluck('jenis_dplk', 'id');

        $data = Pemberhentian::orderByDesc('id')->get()->map(function (Pemberhentian $r) use ($agamaMap, $jkMap, $alasanMap, $dplkMap) {
            return (object) [
                'id' => $r->id,
                'nip' => $r->nip,
                'nama' => $r->nama,
                'person_grade' => $r->person_grade,
                'phdp_terakhir' => $r->phdp_terakhir,
                'agama' => $agamaMap[$r->agama_id] ?? '',
                'jenis_kelamin' => $jkMap[$r->jenis_kelamin_id] ?? '',
                'nik' => $r->nik,
                'dplk_dapen' => $dplkMap[$r->jenis_dplk_id] ?? '',
                'no_peserta' => $r->no_peserta,
                'tgl_lahir' => optional($r->tgl_lahir)->format('Y-m-d'),
                'tgl_masuk' => optional($r->tgl_masuk)->format('Y-m-d'),
                'tgl_capeg' => optional($r->tgl_capeg)->format('Y-m-d'),
                'tgl_tetap' => optional($r->tgl_tetap)->format('Y-m-d'),
                'tgl_berhenti' => optional($r->tgl_berhenti)->format('Y-m-d'),
                'tahun_pemberhentian' => $r->tahun_pemberhentian,
                'alasan_berhenti' => $alasanMap[$r->alasan_berhenti_id] ?? '',
            ];
        });

        return view('kepegawaian.pemberhentian.index', compact('data'));
    }

    public function create()
    {
        $alasan = AlasanBerhenti::orderBy('name')->get(['id','kode','name']);
        $jenisDplk = JenisDplk::orderBy('jenis_dplk')->get(['id','kode','jenis_dplk']);
        return view('kepegawaian.pemberhentian.create', compact('alasan','jenisDplk'));
    }

    public function searchPegawai(Request $request)
    {
        $q = $request->get('q');
        $items = Pegawai::query()
            ->when($q, function($qq) use ($q) {
                $qq->where('nip','like',"%$q%")
                   ->orWhere('nip','like',"%$q%")
                   ->orWhere('nama','like',"%$q%");
            })
            ->orderBy('nama')
            ->limit(20)
            ->get(['id','nip','nip','nama']);
        return response()->json([
            'results' => $items->map(function($p){
                $nip = $p->nip ?? $p->nip;
                return ['id' => $p->id, 'text' => $nip.' - '.$p->nama];
            })
        ]);
    }

    public function pegawaiDetail(Pegawai $pegawai)
    {
        $personGradeLabel = '';
        if ($pegawai->grade_id) {
            $g = Grade::find($pegawai->grade_id);
            $personGradeLabel = $g?->label ?? '';
        } elseif (!empty($pegawai->grade)) {
            $personGradeLabel = $pegawai->grade;
        }
        $tglLahir = $pegawai->tanggal_lahir;
        $tglMasuk = $pegawai->tanggal_masuk;
        $tglCapeg = $pegawai->tanggal_capeg;
        $tglTetap = $pegawai->tanggal_pegawai;
        return response()->json([
            'id' => $pegawai->id,
            'nip' => $pegawai->nip ?? $pegawai->nip,
            'nama' => $pegawai->nama,
            'person_grade' => $personGradeLabel,
            'phdp_terakhir' => $pegawai->phdp_terakhir ?? '',
            'agama_id' => $pegawai->agama_id,
            'jenis_kelamin_id' => $pegawai->jenis_kelamin_id,
            'nik' => $pegawai->nik,
            'jenis_dplk_id' => $pegawai->jenis_dplk_id,
            'no_peserta' => $pegawai->id_dplk,
            'tgl_lahir' => $tglLahir ? $tglLahir->format('Y-m-d') : '',
            'tgl_masuk' => $tglMasuk ? $tglMasuk->format('Y-m-d') : '',
            'tgl_capeg' => $tglCapeg ? $tglCapeg->format('Y-m-d') : '',
            'tgl_tetap' => $tglTetap ? $tglTetap->format('Y-m-d') : '',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pegawai_id' => 'required|integer|exists:pegawai,id',
            'tgl_berhenti' => 'required|date',
            'alasan_berhenti_id' => 'required|integer',
        ]);

        $p = Pegawai::findOrFail($validated['pegawai_id']);
        $rec = new Pemberhentian();
        $rec->nip = $p->nip ?? $p->nip;
        $rec->nama = $p->nama;
        $rec->person_grade = $p->grade_id ?? $p->grade;
        $rec->phdp_terakhir = $request->input('phdp_terakhir');
        $rec->agama_id = $p->agama_id;
        $rec->jenis_kelamin_id = $p->jenis_kelamin_id;
        $rec->nik = $p->nik;
        $rec->jenis_dplk_id = $request->input('jenis_dplk_id', $p->jenis_dplk_id);
        $rec->no_peserta = $request->input('no_peserta', $p->id_dplk);
        $rec->tgl_lahir = $p->tanggal_lahir;
        $rec->tgl_masuk = $p->tanggal_masuk;
        $rec->tgl_capeg = $p->tanggal_capeg;
        $rec->tgl_tetap = $p->tanggal_pegawai;
        $rec->tgl_berhenti = $validated['tgl_berhenti'];
        $rec->tahun_pemberhentian = $request->input('tahun_pemberhentian') ?? (int)date('Y', strtotime($validated['tgl_berhenti']));
        $rec->alasan_berhenti_id = $validated['alasan_berhenti_id'];
        $rec->save();

        return redirect()->route('pemberhentian.index')->with('success', 'Pemberhentian berhasil dibuat');
    }

    public function edit(Pemberhentian $pemberhentian)
    {
        $alasan = AlasanBerhenti::orderBy('name')->get(['id','kode','name']);
        $jenisDplk = JenisDplk::orderBy('jenis_dplk')->get(['id','kode','jenis_dplk']);
        return view('kepegawaian.pemberhentian.edit', ['r' => $pemberhentian, 'alasan' => $alasan, 'jenisDplk' => $jenisDplk]);
    }

    public function update(Request $request, Pemberhentian $pemberhentian)
    {
        $validated = $request->validate([
            'tgl_berhenti' => 'required|date',
            'alasan_berhenti_id' => 'required|integer',
        ]);
        $pemberhentian->phdp_terakhir = $request->input('phdp_terakhir');
        $pemberhentian->jenis_dplk_id = $request->input('jenis_dplk_id');
        $pemberhentian->no_peserta = $request->input('no_peserta');
        $pemberhentian->tgl_berhenti = $validated['tgl_berhenti'];
        $pemberhentian->tahun_pemberhentian = $request->input('tahun_pemberhentian') ?? (int)date('Y', strtotime($validated['tgl_berhenti']));
        $pemberhentian->alasan_berhenti_id = $validated['alasan_berhenti_id'];
        $pemberhentian->save();
        return redirect()->route('pemberhentian.index')->with('success', 'Pemberhentian berhasil diubah');
    }

    public function destroy(Pemberhentian $pemberhentian)
    {
        $pemberhentian->delete();
        return redirect()->route('pemberhentian.index')->with('success', 'Pemberhentian berhasil dihapus');
    }
}


