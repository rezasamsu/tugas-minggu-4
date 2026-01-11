<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reza Website Minggu 3</title>
    <style>
        body {
            display: flex;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 200px;
            background: #2c3e50;
            min-height: 100vh;
        }
        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .menu li a {
            display: block;
            padding: 12px;
            color: #fff;
            text-decoration: none;
        }
        .menu li.active a,
        .menu li a:hover {
            background: #1abc9c;
        }
        .content {
            padding: 20px;
            flex: 1;
        }
        .home .about{
            position: fixed;
            margin-top: 0;
        }
         .table {
    width: 50%;
    border-collapse: collapse;
    text-align: center;
   }

.table th {
    background: #f4f4f4;
    border: 1px solid #ddd;
}

.table td {
    border: 1px solid #ddd;
    padding: 10px;
}

    </style>
</head>
<body>
    @include('sidebar')
     <div class="content">
        @yield('content')
    </div>
</body>
</html>
