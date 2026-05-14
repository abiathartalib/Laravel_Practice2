<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar .nav-link.active { font-weight: bold; border-bottom: 2px solid #fff; }
        .stat-card { border-left: 5px solid; }
        .stat-card.green  { border-color: #198754; }
        .stat-card.blue   { border-color: #0d6efd; }
        .stat-card.orange { border-color: #fd7e14; }
        .stat-card.red    { border-color: #dc3545; }
        .stat-value { text-align: right; }
        .stat-note { display: block; color: #6c757d; font-size: 0.875rem; text-decoration: none; cursor: default; }
    </style>
</head>
<body>
    @include('layouts.navigation')

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
