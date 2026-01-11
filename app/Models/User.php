<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Profiles;

class User extends Model
{
    use HasFactory;

    protected $table = 'user';

    protected $fillable = [
        'nama',
        'umur',
        'kota'
    ];

    public function profile() {
        return $this->hasOne(Profiles::class, 'user_id', 'id');
    }
}
