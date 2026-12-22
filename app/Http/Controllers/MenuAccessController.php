<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Menu;
use App\Models\UserMenuAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'administrator') {
                return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        if (auth()->user()->role !== 'administrator') {
    abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
}
        
        $users = User::where('role', '!=', 'administrator')->get(); 
        $menus = Menu::all();
        
        
        return view('menu_access.index', compact('users', 'menus')); 
    }

    public function edit(User $user)
    {
        $menus = Menu::all();
        
        
        $userAccesses = $user->menuAccess->keyBy('menu_id');

        
        
        return view('menu_access.edit', compact('user', 'menus', 'userAccesses')); 
    }

function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'administrator') {
    abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
}
        $request->validate([
            'access' => 'nullable|array',
            'access.*.menu_id' => 'required|exists:menus,id',
            'access.*.can_create' => 'nullable|boolean',
            'access.*.can_read' => 'nullable|boolean',
            'access.*.can_update' => 'nullable|boolean',
            'access.*.can_delete' => 'nullable|boolean',
        ]);   
        
        $user->menuAccess()->delete();

        if ($request->has('access')) {
            foreach ($request->input('access') as $menuData) {
                $canCreate = isset($menuData['can_create']);
                $canUpdate = isset($menuData['can_update']);
                $canDelete = isset($menuData['can_delete']);
                
                
                $canRead = isset($menuData['can_read']) || $canCreate || $canUpdate || $canDelete; 

                UserMenuAccess::create([
                    'user_id' => $user->id,
                    'menu_id' => $menuData['menu_id'],
                    'can_create' => $canCreate,
                    'can_read' => $canRead,
                    'can_update' => $canUpdate,
                    'can_delete' => $canDelete,
                ]);
            }
        }

        return redirect()->route('menu-access.index')->with('success', 'Akses menu berhasil diperbarui.');
    }
}
