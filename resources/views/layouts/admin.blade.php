<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin:0;
            font-family:Arial;
            background:#0f0f0f;
            color:white;
            display:flex;
        }

        .sidebar {
            width:250px;
            background:#111;
            height:100vh;
            padding:20px;
        }

        .sidebar a {
            display:block;
            color:#ccc;
            text-decoration:none;
            padding:10px 0;
        }

        .sidebar a:hover {
            color:#AF6D1D;
        }

        .main {
            flex:1;
            padding:40px;
        }

        .cards {
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:40px;
        }

        .card {
            background:#1a1a1a;
            padding:25px;
            border-radius:12px;
            border:1px solid #222;
        }

        .card h3 {
            font-size:14px;
            color:#aaa;
        }

        .card p {
            font-size:22px;
            font-weight:bold;
            margin-top:10px;
        }

        .logout-form{
            margin-top:20px;
            }

        .logout-btn{
            width:100%;
            padding:10px;
            background:#c0392b;
            border:none;
            border-radius:8px;
            color:white;
            cursor:pointer;
            font-weight:600;
            }

        .logout-btn:hover{
            background:#e74c3c;
            }

        /* UNIVERSAL RESPONSIVE FIX */

        img{
        max-width:100%;
        height:auto;
        }

        .container{
        width:100%;
        max-width:1200px;
        margin:auto;
        padding:20px;
        }

        table{
        width:100%;
        }

        .table-box{
        overflow-x:auto;
        }

        /* MOBILE */
        @media (max-width:768px){

            body{
            font-size:14px;
            }

            .container{
            padding:15px;
            }

            .card{
            flex-direction:column;
            align-items:flex-start;
            }

            button,
            .btn{
            width:100%;
            text-align:center;
            }

        }

        @media (max-width:768px){

            .sidebar{
            width:100%;
            position:relative;
            }

            .main{
            margin-left:0;
            padding:15px;
            }

        }
    </style>
</head>
<body>

<div class="sidebar">

<h2>Admin Panel</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>

    <a href="{{ route('admin.bookings') }}">Bookings</a>

    <a href="{{ route('admin.services.index') }}">Services</a>
    
    <a href="{{ route('admin.staff.index') }}">Staff</a>

    <form method="POST" action="{{ route('logout') }}" class="logout-form">
    @csrf
        <button class="logout-btn">Logout</button>
    </form>

</div>

<div class="main">
    @yield('content')
</div>

</body>
</html>