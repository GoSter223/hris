<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 

class PegawaiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
            }

            if ($user->role === 'administrator') {
                return $next($request);
            }

            $menuSlug = 'pegawai'; 

            $action = $request->route()->getActionMethod();

            switch ($action) {
                case 'index':
                case 'show':
                    if (!$user->hasAccessToMenu($menuSlug, 'read')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat Data Pegawai.');
                    }
                    break;
                case 'create':
                case 'store':
                    if (!$user->hasAccessToMenu($menuSlug, 'create')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk menambah Data Pegawai.');
                    }
                    break;
                case 'edit':
                case 'update':
                    if (!$user->hasAccessToMenu($menuSlug, 'update')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk mengubah Data Pegawai.');
                    }
                    break;
                case 'destroy':
                    if (!$user->hasAccessToMenu($menuSlug, 'delete')) {
                        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses untuk menghapus Data Pegawai.');
                    }
                    break;
                default:
                    
                    return redirect('/dashboard')->with('error', 'Akses tidak diizinkan untuk aksi ini.');
            }
            return $next($request);
        });
    }

    /**
     * Menampilkan daftar resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pegawai = Pegawai::orderBy('nama')->paginate(10);
        
        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Menampilkan form untuk membuat resource baru.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        return view('pegawai.create');
    }

    /**
     * Menyimpan resource baru ke storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|unique:pegawai,nip',
            'email' => 'nullable|email|unique:pegawai,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'jabatan' => 'nullable|string|max:255',
            'tanggal_bergabung' => 'nullable|date',
            'status_kepegawaian' => 'nullable|string|max:50',
            'jenis' => 'nullable|string|max:100',
            'jenis_mutasi' => 'nullable|string|max:100',
            'akses' => 'nullable|string|max:100',
            'ttl' => 'nullable|string|max:255',
            'penempatan' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:50',
            'pendidikan' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:100',
            'atas_nama' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_capeg' => 'nullable|date',
            'tanggal_pegawai' => 'nullable|date',
            'project' => 'nullable|string|max:255',
            'email_1' => 'nullable|email|max:255',
            'email_2' => 'nullable|email|max:255',
        ]);

        Pegawai::create($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Menampilkan resource yang ditentukan.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function show(Pegawai $pegawai)
    {
        
        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Menampilkan form untuk mengedit resource yang ditentukan.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function edit(Pegawai $pegawai)
    {
        
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Memperbarui resource yang ditentukan di storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|unique:pegawai,nip,' . $pegawai->id,
            'email' => 'nullable|email|unique:pegawai,email,' . $pegawai->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'jabatan' => 'nullable|string|max:255',
            'tanggal_bergabung' => 'nullable|date',
            'status_kepegawaian' => 'nullable|string|max:50',
            'jenis' => 'nullable|string|max:100',
            'jenis_mutasi' => 'nullable|string|max:100',
            'akses' => 'nullable|string|max:100',
            'ttl' => 'nullable|string|max:255',
            'penempatan' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:50',
            'pendidikan' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:255',
            'bank' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:100',
            'atas_nama' => 'nullable|string|max:255',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_capeg' => 'nullable|date',
            'tanggal_pegawai' => 'nullable|date',
            'project' => 'nullable|string|max:255',
            'email_1' => 'nullable|email|max:255',
            'email_2' => 'nullable|email|max:255',
        ]);

        $pegawai->update($request->all());

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus resource yang ditentukan dari storage.
     *
     * @param  \App\Models\Pegawai  $pegawai
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pegawai $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}
