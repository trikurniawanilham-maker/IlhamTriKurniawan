<html>
<head>
    <title>Sistem Navigasi - Informatika</title>
    <style>
        /* Gaya untuk navigasi */
        nav {
            background-color: #2c3e50;
            padding: 10px;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        nav li {
            float: left;
        }

        nav li a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        nav li a:hover {
            background-color: #1abc9c;
            border-radius: 5px;
        }

        .active {
            background-color: #1abc9c;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <nav>
        <ul>
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="produk.php">Data Produk</a></li>
            <li><a href="pesanan.php">Daftar Pesanan</a></li>
            <li><a href="laporan.php">Laporan Penjualan</a></li>
        </ul>
    </nav>

    <h1>Selamat Datang di Sistem Informasi Toko Online</h1>
    <p>Gunakan menu di atas untuk mengakses fitur pengelolaan toko.</p>
</body>
</html>