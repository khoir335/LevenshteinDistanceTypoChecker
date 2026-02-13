<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Assignment;
use App\Models\Student;

// use Maatwebsite\Excel\Facades\Excel;
// use App\Imports\SubmissionsImport;

class SubmissionController extends Controller
{
    // Method untuk menampilkan dashboard evaluasi
    public function dashboard()
    {
        // Ambil semua submission dengan relasi student dan assignment
        $submissions = Submission::with('student', 'assignment')->get();
        return view('dashboard', compact('submissions'));
    }

    // Method untuk menyimpan submission baru (dengan perhitungan Levenshtein)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'assignment_id' => 'required|exists:assignments,id',
            'student_answer' => 'required|string',
        ]);

        // Ambil jawaban benar dari assignment
        $assignment = Assignment::find($request->assignment_id);
        $correct = $assignment->correct_answer;
        $studentAnswer = $request->student_answer;

        // Hitung Levenshtein Distance
        $distance = levenshtein($correct, $studentAnswer);

        // Hitung akurasi (persentase berdasarkan panjang string maksimal)
        $maxLen = max(strlen($correct), strlen($studentAnswer));
        $accuracy = $maxLen > 0 ? (($maxLen - $distance) / $maxLen) * 100 : 100;

        // Simpan submission
        Submission::create([
            'student_id' => $request->student_id,
            'assignment_id' => $request->assignment_id,
            'student_answer' => $studentAnswer,
            'levenshtein_distance' => $distance,
            'accuracy' => round($accuracy, 2),
        ]);

        return redirect()->route('dashboard')->with('success', 'Submission evaluated successfully!');
    }
    
    // public function bulkStore(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:csv,xlsx,xls|max:2048',  // Validasi file CSV/Excel, max 2MB
    //     ]);

    //     // Import file menggunakan SubmissionsImport
    //     Excel::import(new SubmissionsImport, $request->file('file'));

    //     return redirect()->route('dashboard')->with('success', 'Bulk submissions imported and evaluated successfully!');
    // }
    public function bulkStore(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',  // Validasi file CSV, max 2MB
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $data = array_map('str_getcsv', file($path));  // Parse CSV menjadi array

        // Skip header (baris pertama)
        array_shift($data);

        foreach ($data as $row) {
            if (count($row) < 3) continue;  // Skip jika kolom kurang dari 3

            $studentId = $row[0];
            $assignmentId = $row[1];
            $studentAnswer = $row[2];

            // Ambil assignment berdasarkan ID
            $assignment = Assignment::find($assignmentId);
            if (!$assignment) continue;  // Skip jika assignment tidak ditemukan

            $correct = $assignment->correct_answer;

            // Hitung Levenshtein Distance
            $distance = levenshtein($correct, $studentAnswer);

            // Hitung akurasi (persentase berdasarkan panjang maksimal)
            $maxLen = max(strlen($correct), strlen($studentAnswer));
            $accuracy = $maxLen > 0 ? (($maxLen - $distance) / $maxLen) * 100 : 100;

            // Simpan submission ke database
            Submission::create([
                'student_id' => $studentId,
                'assignment_id' => $assignmentId,
                'student_answer' => $studentAnswer,
                'levenshtein_distance' => $distance,
                'accuracy' => round($accuracy, 2),
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Bulk submissions imported and evaluated successfully!');
    }
}