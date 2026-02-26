<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PAIE HGELBO</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #e6ecf5);
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1f2937, #111827);
            position: fixed;
            color: white;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar h4 {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #2563eb;
            color: white;
            transform: translateX(5px);
        }

        .content {
            margin-left: 260px;
            padding: 40px;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .card-header {
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            color: white;
            font-weight: 600;
            font-size: 18px;
            border-top-left-radius: 18px !important;
            border-top-right-radius: 18px !important;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px;
            border: 1px solid #d1d5db;
            transition: 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.25);
        }

        .btn-success {
            border-radius: 12px;
            padding: 10px 25px;
            font-weight: 500;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .btn-success:hover {
            transform: translateY(-3px);
        }
    </style>
</head>

<body>

<div class="sidebar p-4">
    <h4 class="text-center mb-4">PAIE HGELBO</h4>

    <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="{{ route('agents.index') }}"><i class="bi bi-people"></i> Employés</a>
    <a href="#"><i class="bi bi-cash"></i> Traitement Salaires</a>
    <a href="#"><i class="bi bi-file-earmark-text"></i> Rapports</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>