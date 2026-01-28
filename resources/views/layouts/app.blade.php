<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Admin - Jadwal')</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    * { font-family:"Poppins"; box-sizing:border-box; margin:0; padding:0; }

    body {
        background: radial-gradient(circle at top left, #3b3c92, #191734);
        min-height: 100vh;
        color: white;
        padding: 30px;
    }

    .card {
        background: rgba(23, 22, 53, 0.8);
        border: 1px solid rgba(148, 163, 184, .3);
        border-radius: 22px;
        padding: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,.4);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        margin-bottom: 20px;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        border:none;
        color:white;
        background:#2563eb;
        text-decoration:none;
    }

    .btn:hover {
        background:#3b82f6;
        box-shadow:0 0 12px rgba(59,130,246,.7);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        color:white;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    th {
        color:#93c5fd;
    }

    a {
        color:#60a5fa;
        text-decoration:none;
    }

    a:hover {
        text-decoration:underline;
    }

</style>

@yield('head')
</head>

<body>
    @yield('content')
</body>
</html>
