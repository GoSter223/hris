<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use App\Models\Cuti;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class IzinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Izin::with(['pegawai', 'approver1', 'approver2']);
        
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
            // Admin, SDM, dan Keuangan bisa melihat semua data izin
            // Tidak perlu filter tambahan
        } else {
            // Role lain hanya bisa melihat data mereka sendiri
            $query->where('nip', $user->nip);
        }
        
        $izin = $query->orderBy('tgl_pengajuan', 'desc')->paginate(10);
        
        return view('izin.index', compact('izin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisIzin = [
            'sakit' => 'Sakit',
            'keperluan_pribadi' => 'Keperluan Pribadi',
            'keperluan_keluarga' => 'Keperluan Keluarga',
            'dinas_luar' => 'Dinas Luar',
            'lainnya' => 'Lainnya'
        ];
        
        return view('izin.create', compact('jenisIzin'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_izin' => 'required|string|max:50',
            'tgl_awal' => 'required|date|after_or_equal:today',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
            'alasan_izin' => 'required|string|max:500',
            'eviden' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // 2MB max
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $tgl_awal = Carbon::parse($request->tgl_awal);
        $tgl_akhir = Carbon::parse($request->tgl_akhir);
        
        // Hitung jumlah hari
        $hari = $this->calculateWorkingDays($tgl_awal, $tgl_akhir);
        
        // Validasi konflik tanggal dengan izin lain
        $conflictIzin = Izin::where('nip', $user->nip)
            ->where(function($q) use ($request) {
                $q->whereBetween('tgl_awal', [$request->tgl_awal, $request->tgl_akhir])
                  ->orWhereBetween('tgl_akhir', [$request->tgl_awal, $request->tgl_akhir])
                  ->orWhere(function($subQ) use ($request) {
                      $subQ->where('tgl_awal', '<=', $request->tgl_awal)
                           ->where('tgl_akhir', '>=', $request->tgl_akhir);
                  });
            })->exists();
            
        if ($conflictIzin) {
            return back()->withErrors(['tgl_awal' => 'Konflik tanggal dengan pengajuan izin lainnya!'])->withInput();
        }
        
        // Validasi konflik tanggal dengan cuti
        $conflictCuti = Cuti::checkDateConflict($user->nip, $request->tgl_awal, $request->tgl_akhir);
        if ($conflictCuti) {
            return back()->withErrors(['tgl_awal' => 'Konflik tanggal dengan pengajuan cuti!'])->withInput();
        }

        try {
            // Handle file upload
            $evidenPath = null;
            if ($request->hasFile('eviden')) {
                $file = $request->file('eviden');
                $fileName = time() . '_' . $user->nip . '_' . $file->getClientOriginalName();
                $evidenPath = $file->storeAs('izin/evidence', $fileName, 'public');
            }

            $izin = Izin::create([
                'nip' => $user->nip,
                'jenis_izin' => $request->jenis_izin,
                'tgl_pengajuan' => now()->toDateString(),
                'tgl_awal' => $request->tgl_awal,
                'tgl_akhir' => $request->tgl_akhir,
                'hari' => $hari,
                'alasan_izin' => $request->alasan_izin,
                'eviden' => $evidenPath,
                // Set default approver
                'approval1' => $this->getApprover1($user->nip),
                'approval2' => $this->getApprover2($user->nip),
            ]);

            return redirect()->route('izin.index')
                ->with('success', 'Pengajuan izin berhasil disimpan dan menunggu persetujuan.');
                
        } catch (\Exception $e) {
            // Hapus file jika ada error saat create record
            if ($evidenPath && Storage::disk('public')->exists($evidenPath)) {
                Storage::disk('public')->delete($evidenPath);
            }
            return back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $izin = Izin::with(['pegawai', 'approver1', 'approver2'])->findOrFail($id);
        return view('izin.show', compact('izin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Hanya pembuat atau admin yang bisa edit
        if ($izin->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        // Tidak bisa edit jika sudah disetujui/ditolak
        if ($izin->approve1 !== '0' || $izin->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat diubah.');
        }
        
        $jenisIzin = [
            'sakit' => 'Sakit',
            'keperluan_pribadi' => 'Keperluan Pribadi',
            'keperluan_keluarga' => 'Keperluan Keluarga',
            'dinas_luar' => 'Dinas Luar',
            'lainnya' => 'Lainnya'
        ];
        
        return view('izin.edit', compact('izin', 'jenisIzin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($izin->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        if ($izin->approve1 !== '0' || $izin->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat diubah.');
        }

        $validator = Validator::make($request->all(), [
            'jenis_izin' => 'required|string|max:50',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
            'alasan_izin' => 'required|string|max:500',
            'eviden' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tgl_awal = Carbon::parse($request->tgl_awal);
        $tgl_akhir = Carbon::parse($request->tgl_akhir);
        $hari = $this->calculateWorkingDays($tgl_awal, $tgl_akhir);

        try {
            $updateData = [
                'jenis_izin' => $request->jenis_izin,
                'tgl_awal' => $request->tgl_awal,
                'tgl_akhir' => $request->tgl_akhir,
                'hari' => $hari,
                'alasan_izin' => $request->alasan_izin,
            ];

            // Handle file upload
            if ($request->hasFile('eviden')) {
                // Delete old file if exists
                if ($izin->eviden) {
                    Storage::disk('public')->delete($izin->eviden);
                }
                $updateData['eviden'] = $request->file('eviden')->store('izin/evidence', 'public');
            }

            $izin->update($updateData);

            return redirect()->route('izin.index')
                ->with('success', 'Data izin berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($izin->nip !== $user->nip && $user->role !== 'administrator') {
            abort(403, 'Unauthorized');
        }
        
        // Tidak bisa hapus jika sudah disetujui
        if ($izin->approve1 !== '0' || $izin->approve2 !== '0') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dihapus.');
        }

        try {
            // Delete file if exists
            if ($izin->eviden) {
                Storage::disk('public')->delete($izin->eviden);
            }
            
            $izin->delete();
            return redirect()->route('izin.index')
                ->with('success', 'Data izin berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Approve izin
     */
    public function approve(Request $request, $id, $level)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi approver
        if ($level == 1 && $izin->approval1 !== $user->nip) {
            abort(403, 'Anda tidak berhak melakukan approval level 1');
        }
        
        if ($level == 2 && $izin->approval2 !== $user->nip) {
            abort(403, 'Anda tidak berhak melakukan approval level 2');
        }

        try {
            if ($level == 1) {
                $izin->update([
                    'approve1' => '2',
                    'tgl_approve1' => now()->toDateString(),
                    'alasan_reject1' => null,
                ]);
            } else {
                $izin->update([
                    'approve2' => '2',
                    'tgl_approve2' => now()->toDateString(),
                    'alasan_reject2' => null,
                ]);
            }

            return back()->with('success', 'Pengajuan izin berhasil disetujui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Reject izin
     */
    public function reject(Request $request, $id, $level)
    {
        $request->validate([
            'alasan_reject' => 'required|string|max:500'
        ]);

        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi approver
        if ($level == 1 && $izin->approval1 !== $user->nip) {
            abort(403, 'Anda tidak berhak melakukan approval level 1');
        }
        
        if ($level == 2 && $izin->approval2 !== $user->nip) {
            abort(403, 'Anda tidak berhak melakukan approval level 2');
        }

        try {
            if ($level == 1) {
                $izin->update([
                    'approve1' => '1',
                    'tgl_approve1' => now()->toDateString(),
                    'alasan_reject1' => $request->alasan_reject,
                ]);
            } else {
                $izin->update([
                    'approve2' => '1',
                    'tgl_approve2' => now()->toDateString(),
                    'alasan_reject2' => $request->alasan_reject,
                ]);
            }

            return back()->with('success', 'Pengajuan izin berhasil ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak pengajuan: ' . $e->getMessage());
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
     * Get approver level 1
     */
    private function getApprover1($nip)
    {
        return 'ADM001'; // NIP SDM
    }

    /**
     * Get approver level 2
     */
    private function getApprover2($nip)
    {
        return 'OPR001'; // NIP Administrator
    }

    /**
     * Download file bukti izin
     */
    public function downloadFile($id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi akses: hanya pemilik, approver, atau admin yang bisa download
        $canAccess = $izin->nip === $user->nip || 
                    $izin->approval1 === $user->nip || 
                    $izin->approval2 === $user->nip || 
                    $user->role === 'administrator';
                    
        if (!$canAccess) {
            abort(403, 'Unauthorized access to file');
        }
        
        if (!$izin->eviden) {
            abort(404, 'File bukti tidak ditemukan');
        }
        
        $filePath = storage_path('app/public/' . $izin->eviden);
        
        if (!file_exists($filePath)) {
            abort(404, 'File tidak ditemukan di server');
        }
        
        return response()->download($filePath);
    }

    /**
     * Approve izin by approver 1
     */
    public function approve1(Request $request, $id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization - hanya approver 1 yang bisa approve level 1
        if ($izin->approval1 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($izin->approve1 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $izin->update([
                'approve1' => '2',
                'tgl_approve1' => now()->toDateString(),
                'alasan_reject1' => ''
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan izin berhasil disetujui']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menyetujui: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject izin by approver 1
     */
    public function reject1(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_reject' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 400);
        }

        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($izin->approval1 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($izin->approve1 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $izin->update([
                'approve1' => '1',
                'tgl_approve1' => now()->toDateString(),
                'alasan_reject1' => $request->alasan_reject
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan izin ditolak']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menolak: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Approve izin by approver 2
     */
    public function approve2(Request $request, $id)
    {
        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($izin->approval2 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        // Harus sudah disetujui oleh approver 1
        if ($izin->approve1 !== '2') {
            return response()->json(['status' => 'error', 'message' => 'Belum disetujui oleh approver 1'], 400);
        }
        
        if ($izin->approve2 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $izin->update([
                'approve2' => '2',
                'tgl_approve2' => now()->toDateString(),
                'alasan_reject2' => ''
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan izin berhasil disetujui']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menyetujui: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject izin by approver 2
     */
    public function reject2(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alasan_reject' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 400);
        }

        $izin = Izin::findOrFail($id);
        $user = Auth::user();
        
        // Validasi authorization
        if ($izin->approval2 !== $user->nip) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        
        if ($izin->approve2 !== '0') {
            return response()->json(['status' => 'error', 'message' => 'Sudah diproses sebelumnya'], 400);
        }

        try {
            $izin->update([
                'approve2' => '1',
                'tgl_approve2' => now()->toDateString(),
                'alasan_reject2' => $request->alasan_reject
            ]);

            return response()->json(['status' => 'success', 'message' => 'Pengajuan izin ditolak']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menolak: ' . $e->getMessage()], 500);
        }
    }
}
