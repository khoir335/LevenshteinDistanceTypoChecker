<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email'];  // Field yang bisa diisi massal

    // Relasi: Satu siswa bisa punya banyak submission
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}