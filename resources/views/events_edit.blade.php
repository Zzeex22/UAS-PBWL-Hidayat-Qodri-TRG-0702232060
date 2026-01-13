<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Event</h3>

    <form action="/events/{{ $event->id }}/update" method="POST">
        @csrf

        <input type="text" name="nama_event" class="form-control mb-2"
            value="{{ $event->nama_event }}" required>

        <input type="date" name="tanggal" class="form-control mb-2"
            value="{{ $event->tanggal }}" required>

        <input type="text" name="lokasi" class="form-control mb-2"
            value="{{ $event->lokasi }}" required>

        <button class="btn btn-success">Update</button>
        <a href="/events" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>