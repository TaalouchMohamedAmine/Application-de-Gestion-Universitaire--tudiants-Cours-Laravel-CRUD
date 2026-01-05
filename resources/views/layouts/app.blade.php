<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel App')</title>
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--nav-height:64px}
        html,body{height:100%;margin:0;font-family:Nunito,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial}
        .navbar{position:fixed;top:0;left:0;right:0;height:var(--nav-height);background:#1f2937;color:#fff;display:flex;align-items:center;z-index:40}
        .navbar .container{display:flex;align-items:center;justify-content:space-between;width:100%;max-width:1100px;margin:0 auto;padding:0 16px}
        .nav-left{display:flex;gap:12px;align-items:center}
        .nav-left a,.nav-right a{color:#fff;text-decoration:none;padding:8px 10px;border-radius:6px}
        .nav-left a:hover,.nav-right a:hover{background:rgba(255,255,255,0.06)}
        .container-main{max-width:1100px;margin:0 auto;padding:20px;padding-top:calc(var(--nav-height) + 20px)}
        .flash{background:#d1fae5;padding:10px;border:1px solid #10b981;margin-bottom:10px;color:#065f46}
        /* simple table styles used by index pages */
        table{width:100%;border-collapse:collapse;margin-top:1rem}
        th,td{padding:8px 10px;border:1px solid #e5e7eb;text-align:left}
        thead th{background:#f3f4f6}
        .btn{display:inline-block;padding:6px 10px;border-radius:4px;text-decoration:none;color:#fff}
        .btn-primary{background:#3b82f6}
        .btn-success{background:#10b981}
        .btn-danger{background:#ef4444}
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-left">
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('cours.index') }}">Cours</a>
            </div>
            
        </div>
    </nav>

    <main class="container-main">
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
