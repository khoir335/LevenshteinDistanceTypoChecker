<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'assignment_id', 'student_answer', 'levenshtein_distance', 'accuracy'];  // Field yang bisa diisi massal

    // Relasi: Submission milik satu siswa
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relasi: Submission milik satu tugas
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}