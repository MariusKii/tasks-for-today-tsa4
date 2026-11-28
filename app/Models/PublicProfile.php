<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicProfile extends Model
{
    use HasFactory;

    protected $fillable = ['username', 'full_name', 'email', 'members'];

    protected function casts(): array
    {
        return ['members' => 'array'];
    }
}
