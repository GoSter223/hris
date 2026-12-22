<?php

namespace App\Http\Controllers\Admin\MasterData;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\UnitPelaksana; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule; 

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil semua user dengan relasi unit_pelaksana
        $users = User::with('unitPelaksana')->get();
        return view('admin.master_data.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unitPelaksanas = UnitPelaksana::all(); // Ambil semua unit pelaksana untuk dropdown
        return view('admin.master_data.users.create', compact('unitPelaksanas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|string|in:administrator,keuangan,sdm',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
            'birthplace' => 'nullable|string|max:255',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|string|in:Laki-laki,Perempuan',
            'position' => 'nullable|string|max:255',
            'kd_unit_pelaksana' => 'nullable|exists:unit_pelaksana,id_unit_pelaksana',
        ]);
 $path = NULL;
        if ($request->hasFile('photo')) {
            $upload_path = 'public/users'; // Path penyimpanan di storage/app/public/users
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            // Simpan file, dan path akan menjadi 'public/users/namafile.jpg'
            $path = $request->file('photo')->storeAs($upload_path, $filename); 
        }
        User::create([
            'name' => $request->name,
            'nip' => $request->nip,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => $request->role,
            'photo' => $path,
            'birthplace' => $request->birthplace,
            'birthdate' => $request->birthdate,
            'gender' => $request->gender,
            'position' => $request->position,
            'kd_unit_pelaksana' => $request->kd_unit_pelaksana,
        ]);

        return redirect()->route('admin.master_data.users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function show(User $user)
    {
        $user->load('unitPelaksana');
        return view('admin.master_data.users.show', compact('user'));
    }
    public function edit(User $user)
    {
        $unitPelaksanas = UnitPelaksana::all();
        return view('admin.master_data.users.edit', compact('user', 'unitPelaksanas'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|string|in:administrator,keuangan,sdm',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'birthplace' => 'nullable|string|max:255',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|string|in:Laki-laki,Perempuan',
            'position' => 'nullable|string|max:255',
            'kd_unit_pelaksana' => 'nullable|exists:unit_pelaksana,id_unit_pelaksana',
            'password' => 'nullable|string|min:8|confirmed', // Password bisa kosong jika tidak diubah
        ]);

        $user->name = $request->name;
        $user->nip = $request->nip;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role = $request->role;
        $user->photo = $request->photo;
        $user->birthplace = $request->birthplace;
        $user->birthdate = $request->birthdate;
        $user->gender = $request->gender;
        $user->position = $request->position;
        $user->kd_unit_pelaksana = $request->kd_unit_pelaksana;

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }
            $upload_path = 'public/users';
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $user->photo = $request->file('photo')->storeAs($upload_path, $filename);
        } elseif ($request->input('clear_photo')) { // Tambahkan input tersembunyi untuk menghapus foto
            if ($user->photo && Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }
            $user->photo = null;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.master_data.users.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete(); // Soft delete
        return redirect()->route('admin.master_data.users.index')->with('success', 'User berhasil dihapus!');
    }
}
