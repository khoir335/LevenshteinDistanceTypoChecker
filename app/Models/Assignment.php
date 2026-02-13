<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'correct_answer'];  // Field yang bisa diisi massal

    // Relasi: Satu tugas bisa punya banyak submission
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}