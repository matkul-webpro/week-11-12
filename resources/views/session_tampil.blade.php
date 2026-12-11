<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Session Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="/session">Form Mahasiswa</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Data Mahasiswa (Dari Session)</h5>
                    </div>
                    <div class="card-body">
                        @if ($nama && $nim)
                            <table class="table table-bordered mb-3">
                                <tr>
                                    <th style="width: 30%;">Nama</th>
                                    <td>{{ $nama }}</td>
                                </tr>
                                <tr>
                                    <th>NIM</th>
                                    <td>{{ $nim }}</td>
                                </tr>
                            </table>
                        @else
                            <p class="text-muted">Belum ada data di session.</p>
                        @endif

                        <a href="/session" class="btn btn-primary">Kembali ke Form</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
