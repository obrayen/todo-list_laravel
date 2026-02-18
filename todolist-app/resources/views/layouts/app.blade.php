<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <style>
        body{
            font-family:Segoe UI;
            background:#f1f5f9;
            margin:0;
        }
        .container{
            width:80%;
            margin:auto;
            margin-top:40px;
        }
        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,.08);
            margin-bottom:20px;
        }
        .btn{
            background:#2563eb;
            color:white;
            padding:8px 14px;
            border:none;
            border-radius:6px;
            text-decoration:none;
            cursor:pointer;
        }
        .btn-danger{ background:#ef4444;}
        input,textarea,select{
            width:100%;
            padding:8px;
            margin:5px 0 10px 0;
            border-radius:6px;
            border:1px solid #ddd;
        }
        table{ width:100%; border-collapse:collapse;}
        th,td{ padding:10px; border-bottom:1px solid #eee;}
        .selesai{ color:green; font-weight:bold;}
        .belum{ color:orange; font-weight:bold;}
    </style>
</head>
<body>
<div class="container">
@yield('content')
</div>
</body>
</html>
