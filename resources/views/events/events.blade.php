<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>



<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">EO Admin</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/dashboard">Dashboard</a>
            <a class="nav-link active" href="/events">Kelola Event</a>
            <a class="nav-link text-danger" href="/logout">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Kelola Event</h3>

<form action="/events" method="POST">
    @csrf

    <input type="text" name="nama_event" class="form-control mb-2" placeholder="Nama Event" required>

    <input type="date" name="tanggal" class="form-control mb-2" required>

    <input type="text" name="lokasi" class="form-control mb-2" placeholder="Lokasi Event" required>

    <button class="btn btn-primary">Simpan</button>
</form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Event</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $e)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $e->nama_event }}</td>
                <td>{{ $e->tanggal }}</td>
                <td>
                    <a href="/events/{{ $e->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/events/delete/{{ $e->id }}" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>