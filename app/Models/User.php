<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes; // Tambahkan SoftDeletes

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'nip',
        'username',
        'password',
        'email',
        'phone',
        'address',
        'role',
        'photo',
        'birthplace',
        'birthdate',
        'gender',
        'position',
        'kd_unit_pelaksana',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthdate' => 'date', // Cast birthdate to a date object
    ];

    /**
     * Get the UnitPelaksana that owns the user.
     */
    public function unitPelaksana()
    {
        return $this->belongsTo(UnitPelaksana::class, 'kd_unit_pelaksana', 'id_unit_pelaksana');
    }

    /**
     * Relasi ke UserMenuAccess.
     */
    public function menuAccess()
    {
        return $this->hasMany(UserMenuAccess::class);
    }

    /**
     * Cek apakah user memiliki akses ke menu tertentu dengan permission tertentu.
     *
     * @param string $menuSlug Slug unik menu (misal: 'data-pegawai')
     * @param string $permission Tipe permission (create, read, update, delete)
     * @return bool
     */
    public function hasAccessToMenu($menuSlug, $permission = 'read')
    {
        if ($this->role === 'administrator') {
            return true;
        }

        $access = $this->menuAccess()
                       ->whereHas('menu', function ($query) use ($menuSlug) {
                           $query->where('menu_slug', $menuSlug);
                       })
                       ->first();

        // Jika tidak ada entri akses untuk menu ini, kembalikan false
        if (!$access) {
            return false;
        }

        // Cek permission spesifik
        switch ($permission) {
            case 'create':
                return $access->can_create;
            case 'read':
                // Jika akses CRUD diberikan, akses VIEW otomatis diberikan
                return $access->can_read || $access->can_create || $access->can_update || $access->can_delete;
            case 'update':
                return $access->can_update;
            case 'delete':
                return $access->can_delete;
            default:
                return false;
        }
    }
}
