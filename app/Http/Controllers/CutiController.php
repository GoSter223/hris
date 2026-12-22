<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\JenisCuti;
use App\Models\Izin;
// use App\Models\Sppd; // Dinonaktifkan sementara - tabel sppd1 belum tersedia
use App\Models\User;
use App\Mail\CutiNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class CutiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Cuti::with(['pegawai', 'jenisCuti', 'approver1', 'approver2']);
        
        // Filter berdasarkan status jika ada
        if ($request->has('status')) {
            switch ($request->status) {
                case 'pending':
                    $query->pending();
                    break;
                case 'approved':
                    $query->approved();
                    break;
                case 'rejected':
                    $query->rejected();
                    break;
            }
        }
        
        // Filter berdasarkan role user
        $user = Auth::user();
        if ($user->role === 'administrator' || $user->role === 'sdm' || $user->role === 'keuangan') {
            // Admin, SDM, dan Keuangan bisa melihat semua data cuti
            // Tidak perlu filter tambahan
        } else {
            // Role lain hanya bisa melihat data mereka sendiri
            $query->where('nip', $user->nip);
        }
        
        $cuti = $query->orderBy('tgl_pengajuan', 'desc')->paginate(10);
        
        return view('cuti.index', compact('cuti'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisCuti = JenisCuti::active()->get();
        return view('cuti.create', compact('jenisCuti'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_cuti' => 'required|exists:jenis_cuti,kd_cuti',
            'tgl_awal' => 'required|date|after_or_equal:today',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
            'keperluan_cuti' => 'required|string|max:500',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $tgl_awal = Carbon::parse($request->tgl_awal);
        $tgl_akhir = Carbon::parse($request->tgl_akhir);
        
        // Hitung jumlah hari (exclude weekend)
        $hari = $this->calculateWorkingDays($tgl_awal, $tgl_akhir);
        
        // Validasi konflik tanggal dengan cuti lain
        $conflictCuti = Cuti::checkDateConflict($user->nip, $request->tgl_awal, $request->tgl_akhir);
        if ($conflictCuti) {
            return back()->withErrors(['tgl_awal' => 'Konflik tanggal dengan pengajuan cuti lainnya!'])->withInput();
        }
        
        // Validasi konflik tanggal dengan izin
        $conflictIzin = Izin::where('nip', $user->nip)
            ->where(function($q) use ($request) {
                $q->whereBetween('tgl_awal', [$request->tgl_awal, $request->tgl_akhir])
                  ->orWhereBetween('tgl_akhir', [$request->tgl_awal, $request->tgl_akhir]);
            })->exists();
            
        if ($conflictIzin) {
            return back()->withErrors(['tgl_awal' => 'Konflik tanggal dengan pengajuan izin!'])->withInput();
        }

        // TODO: Validasi konflik tanggal dengan SPPD (dinonaktifkan sementara - tabel sppd1 belum tersedia)
        // $conflictSppd = Sppd::checkDateConflict($user->nip, $request->tgl_awal, $request->tgl_akhir);
        // if ($conflictSppd) {
        //     return back()->withErrors(['tgl_awal' => 'Konflik data!! sistem mendeteksi adanya pengajuan SPPD dari tanggal: ' . 
        //         $conflictSppd->tgl_awal->format('d/m/Y') . ' s.d ' . $conflictSppd->tgl_akhir->format('d/m/Y')])->withInput();
        // }

        try {
            $cuti = Cuti::create([
                'nip' => $user->nip,
                'jenis_cuti' => $request->jenis_cuti,
                'tgl_pengajuan' => now()->toDateString(),
                'tgl_awal' => $request->tgl_awal,
                'tgl_akhir' => $request->tgl_akhir,
                'hari' => $hari,
                'keperluan_cuti' => $request->keperluan_cuti,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
                // Set default approver (bisa disesuaikan dengan struktur organisasi)
                'approval1' => $this->getApprover1($user->nip),
                'approval2' => $this->getApprover2($user->nip),
            ]);

            // Send notification email to approvers
            $this->sendNotification($cuti, 'created');

            return redirect()->route('cuti.index')
                ->with('success', 'Pengajuan cuti berhasil disimpan dan menunggu persetujuan.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cuti = Cuti::with(['pegawai', 'jenisCuti', 'approver1', 'approver2'])->findOrFail($id);
        return view('cuti.show', compact('cuti'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Hanya pembuat atau admin yang bisa edit
        if ($cuti->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        // Tidak bisa edit jika sudah disetujui/ditolak
        if ($cuti->approve1 !== '0' || $cuti->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat diubah.');
        }
        
        $jenisCuti = JenisCuti::active()->get();
        
        return view('cuti.edit', compact('cuti', 'jenisCuti'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($cuti->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        if ($cuti->approve1 !== '0' || $cuti->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat diubah.');
        }

        $validator = Validator::make($request->all(), [
            'jenis_cuti' => 'required|exists:jenis_cuti,kd_cuti',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
            'keperluan_cuti' => 'required|string|max:500',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tgl_awal = Carbon::parse($request->tgl_awal);
        $tgl_akhir = Carbon::parse($request->tgl_akhir);
        $hari = $this->calculateWorkingDays($tgl_awal, $tgl_akhir);
        
        // Validasi konflik tanggal (exclude current record)
        $conflictCuti = Cuti::checkDateConflict($cuti->nip, $request->tgl_awal, $request->tgl_akhir, $id);
        if ($conflictCuti) {
            return back()->withErrors(['tgl_awal' => 'Konflik tanggal dengan pengajuan cuti lainnya!'])->withInput();
        }

        try {
            $cuti->update([
                'jenis_cuti' => $request->jenis_cuti,
                'tgl_awal' => $request->tgl_awal,
                'tgl_akhir' => $request->tgl_akhir,
                'hari' => $hari,
                'keperluan_cuti' => $request->keperluan_cuti,
                'alamat' => $request->alamat,
                'telepon' => $request->telepon,
            ]);

            return redirect()->route('cuti.index')
                ->with('success', 'Data cuti berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($cuti->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        // Tidak bisa hapus jika sudah disetujui
        if ($cuti->approve1 !== '0' || $cuti->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dihapus.');
        }

        try {
            $cuti->delete();
            return redirect()->route('cuti.index')
                ->with('success', 'Data cuti berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Calculate working days between two dates
     */
    private function calculateWorkingDays($startDate, $endDate)
    {
        $workingDays = 0;
        $currentDate = $startDate->copy();
        
        while ($currentDate->lte($endDate)) {
            // Skip weekends (Saturday = 6, Sunday = 0)
            if (!in_array($currentDate->dayOfWeek, [0, 6])) {
                $workingDays++;
            }
            $currentDate->addDay();
        }
        
        return $workingDays;
    }

    /**
     * Get approver level 1 (contoh: atasan langsung)
     */
    private function getApprover1($nip)
    {
        // Implementasi logic untuk mendapatkan approver level 1
        // Bisa berdasarkan struktur organisasi, jabatan, dll
        // Untuk sekarang return dummy data
        return 'ADM001'; // NIP SDM
    }

    /**
     * Get approver level 2 (contoh: manager)
     */
    private function getApprover2($nip)
    {
        // Implementasi logic untuk mendapatkan approver level 2
        // Untuk sekarang return dummy data
        return 'OPR001'; // NIP Administrator
    }

    /**
     * Send notification email
     */
    private function sendNotification($cuti, $type, $level = null)
    {
        try {
            $cuti->load(['pegawai', 'approver1', 'approver2', 'jenisCuti']);
            
            // Send to different recipients based on type
            switch ($type) {
                case 'created':
                    // Send to approver 1
                    if ($cuti->approver1 && $cuti->approver1->email) {
                        Mail::to($cuti->approver1->email)->send(new CutiNotification($cuti, $type));
                    }
                    break;
                    
                case 'approved':
                    // Send to employee
                    if ($cuti->pegawai && $cuti->pegawai->email) {
                        Mail::to($cuti->pegawai->email)->send(new CutiNotification($cuti, $type, $level));
                    }
                    
                    // If level 1 approved, also notify level 2 approver
                    if ($level === 1 && $cuti->approver2 && $cuti->approver2->email) {
                        Mail::to($cuti->approver2->email)->send(new CutiNotification($cuti, 'created'));
                    }
                    break;
                    
                case 'rejected':
                    // Send to employee
                    if ($cuti->pegawai && $cuti->pegawai->email) {
                        Mail::to($cuti->pegawai->email)->send(new CutiNotification($cuti, $type, $level));
                    }
                    break;
            }
        } catch (\Exception $e) {
            // Log error but don't break the flow
            \Log::error('Failed to send cuti notification: ' . $e->getMessage());
        }
    }

    /**
     * Approve cuti by approver 1
     */
    public function approve1(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization - hanya approver 1 yang bisa approve level 1
        if ($cuti->approval1 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($cuti->approve1 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $cuti->update([
                'approve1' => '2',
                'tgl_approve1' => now()->toDateString(),
                'alasan_reject1' => ''
            ]);

            // Send notification email
            $this->sendNotification($cuti, 'approved', 1);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti berhasil disetujui']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menyetujui: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject cuti by approver 1
     */
    public function reject1(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_reject' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 400);
        }

        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($cuti->approval1 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($cuti->approve1 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $cuti->update([
                'approve1' => '1',
                'tgl_approve1' => now()->toDateString(),
                'alasan_reject1' => $request->alasan_reject
            ]);

            // Send notification email
            $this->sendNotification($cuti, 'rejected', 1);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti ditolak']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menolak: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve cuti by approver 2
     */
    public function approve2(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($cuti->approval2 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        // Harus sudah disetujui oleh approver 1
        if ($cuti->approve1 !== '2') {
            return response()->json(['status' => 'error', 'message' => 'Belum disetujui oleh approver 1'], 400);
        }
        
        if ($cuti->approve2 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $cuti->update([
                'approve2' => '2',
                'tgl_approve2' => now()->toDateString(),
                'alasan_reject2' => ''
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti berhasil disetujui']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menyetujui: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject cuti by approver 2
     */
    public function reject2(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_reject' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 400);
        }

        $cuti = Cuti::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($cuti->approval2 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($cuti->approve2 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $cuti->update([
                'approve2' => '1',
                'tgl_approve2' => now()->toDateString(),
                'alasan_reject2' => $request->alasan_reject
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan cuti ditolak']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menolak: ' . $e->getMessage()], 500);
        }
    }
}
