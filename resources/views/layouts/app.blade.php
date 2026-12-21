<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BE19 Employee Management')</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f4f6f9;color:#222;margin:0}
        header{background:#172554;color:white;padding:18px 5%}
        main{max-width:1100px;margin:28px auto;padding:0 18px}
        a{color:#1d4ed8;text-decoration:none} .btn{display:inline-block;background:#1d4ed8;color:#fff;padding:9px 14px;border:0;border-radius:5px;cursor:pointer}
        .btn-danger{background:#b91c1c}.btn-muted{background:#475569}.card{background:white;padding:22px;border-radius:8px;box-shadow:0 1px 5px #ddd;margin-bottom:18px}
        label{display:block;font-weight:bold;margin:14px 0 6px}input,select{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:5px;box-sizing:border-box}
        table{width:100%;border-collapse:collapse;background:white}th,td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left}th{background:#eaf0f8}
        .error{color:#b91c1c;font-size:14px;margin-top:5px}.input-error{border-color:#b91c1c}.alert{padding:12px;border-radius:5px;margin-bottom:16px}.success{background:#dcfce7;color:#166534}
        .actions{display:flex;gap:8px;align-items:center}.inline{display:inline}.muted{color:#64748b}
    </style>
</head>
<body>
<header><strong>BE19 – Employee Management</strong></header>
<main>
    @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
    @yield('content')
</main>
</body>
</html>
