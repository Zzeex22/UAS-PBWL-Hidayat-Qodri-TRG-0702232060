<!DOCTYPE html>
<html>
<head>
    <title>EO Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="/dashboard" class="navbar-brand">Dashboard</a>
        <a href="/events" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>