<!DOCTYPE html>
<html>
<head>
    <title>TrimTime Barber Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        body{
            margin:0;
            background:#0f0f0f;
            color:white;
            font-family:Arial, sans-serif;
        }

        /* NAVBAR */

        .navbar{
            background:#000;
            padding:15px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:1px solid #222;
        }

        .logo{
            color:#AF6D1D;
            font-size:20px;
            font-weight:bold;
            text-decoration:none;
        }

        .nav-links{
            display:flex;
            align-items:center;
            gap:20px;
        }

        .nav-links a{
            color:#ccc;
            text-decoration:none;
            font-size:14px;
        }

        .nav-links a:hover{
            color:#AF6D1D;
        }

        .logout-btn{
            background:none;
            border:none;
            color:#ccc;
            cursor:pointer;
        }

        .logout-btn:hover{
            color:#AF6D1D;
        }

        /* CONTENT */

        .container{
            max-width:900px;
            margin:50px auto;
            padding:20px;
        }

        h1,h2{
            color:#AF6D1D;
            margin-bottom:20px;
        }

        .card{
            background:#161616;
            padding:25px;
            border-radius:12px;
            border:1px solid #222;
            margin-bottom:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            transition:0.3s;
        }

        .card:hover{
            border-color:#AF6D1D;
        }

        @media (max-width:768px){

        .card{
            flex-direction:column;
            align-items:flex-start;
            gap:10px;
            }

        }

        .btn{
            padding:8px 20px;
            border:2px solid #AF6D1D;
            border-radius:25px;
            text-decoration:none;
            color:white;
            transition:0.3s;
        }

        .btn:hover{
            background:#AF6D1D;
        }

        .back{
            color:#aaa;
            text-decoration:none;
            display:inline-block;
            margin-bottom:20px;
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

    </style>
</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

    <a href="{{ route('home') }}" class="logo">
        TrimTime
    </a>

</div>


<!-- PAGE CONTENT -->

<div class="container">

    @yield('content')

</div>

</body>
</html>