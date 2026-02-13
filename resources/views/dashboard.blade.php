<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Evaluasi Tugas</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table th { background-color: #007bff; color: white; }
        .alert { margin-top: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Levenshtein Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4">Dashboard Evaluasi Kesalahan Ketik Siswa</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Tabel Evaluasi -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Hasil Evaluasi Submission</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Tugas</th>
                                <th>Jawaban Siswa</th>
                                <th>Jawaban Benar</th>
                                <th>Levenshtein Distance</th>
                                <th>Akurasi (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $sub)
                            <tr>
                                <td>{{ $sub->student->name }} ({{ $sub->student->email }})</td>
                                <td>{{ $sub->assignment->title }}</td>
                                <td>{{ $sub->student_answer }}</td>
                                <td>{{ $sub->assignment->correct_answer }}</td>
                                <td>{{ $sub->levenshtein_distance }}</td>
                                <td>{{ $sub->accuracy }}%</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada submission.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Submit Tunggal -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Kirim Submission Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('submissions.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <label for="student_id" class="form-label">Student ID</label>
                            <input type="number" class="form-control" id="student_id" name="student_id" required>
                        </div>
                        <div class="col-md-4">
                            <label for="assignment_id" class="form-label">Assignment ID</label>
                            <input type="number" class="form-control" id="assignment_id" name="assignment_id" required>
                        </div>
                        <div class="col-md-4">
                            <label for="student_answer" class="form-label">Jawaban Siswa</label>
                            <input type="text" class="form-control" id="student_answer" name="student_answer" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
                </form>
            </div>
        </div>

        <!-- Form Upload Massal -->
        <div class="card">
            <div class="card-header">
                <h5>Upload Submission Massal (CSV)</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('submissions.bulk') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File CSV</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".csv,.txt" required>
                        <div class="form-text">Format: student_id,assignment_id,student_answer (dengan header).</div>
                    </div>
                    <button type="submit" class="btn btn-success">Upload & Evaluate</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>