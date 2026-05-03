<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>UMKM</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background-color: #f4f4f4;
    }

    header {
        background-color: #2c3e50;
        color: #fff;
        padding: 15px;
    }

    nav a {
        color: #fff;
        margin-right: 10px;
        text-decoration: none;
    }

    .container {
        width: 80%;
        margin: 20px auto;
    }

    .card {
        background-color: #fff;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
    }

    .btn {
        padding: 8px 12px;
        background-color: #3498db;
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }

    .btn-danger {
        background-color: #e74c3c;
    }

    .img {
        max-width: 100px;
        display: block;
        margin-top: 10px;
    }
</style>

<body>

    <header>
        <h2>UMKM App</h2>
        <nav>
            <a href="/products">Produk</a>
        </nav>
    </header>

    <div class="container">
        @yield('content')
    </div>

</body>

</html>
