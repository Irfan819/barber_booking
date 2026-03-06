<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin:0;
            background:#0f0f0f;
            color:#fff;
            font-family:Arial, sans-serif;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .auth-card {
            background:#161616;
            padding:40px;
            border-radius:12px;
            border:1px solid #222;
            width:350px;
        }

        .btn {
            padding:8px 20px;
            border:2px solid #AF6D1D;
            border-radius:25px;
            background:none;
            color:#fff;
            cursor:pointer;
        }

        .btn:hover {
            background:#AF6D1D;
        }

        input {
            width:100%;
            padding:8px;
            margin-bottom:15px;
            background:#111;
            border:1px solid #333;
            color:#fff;
        }
    </style>
</head>
<body>

<div class="auth-card">
    @yield('content')
</div>

</body>
</html>