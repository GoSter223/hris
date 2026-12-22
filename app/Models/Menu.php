<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name',
        'menu_name',
        'menu_slug',
    ];

    public function userAccess()
    {
        return $this->hasMany(UserMenuAccess::class);
    }
}