<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Pesanan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #333; }
        h1 { color: #2c5aa0; }
        .baris { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        label { width: 140px; font-weight: bold; }
        input, select { width: 250px; padding: 8px; border: 1px solid #aaa; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #3b5fc0; color: white; border: none; border-radius: 4px; padding: 12px 28px; cursor: pointer; }
        .kembali { display: inline-block; margin-top: 25px; color: #2c5aa0; text-decoration: none; }
    </style>
</head>

<body>
    <h1>Form Data Pesanan</h1>
    <p>Input data pesanan pada form di bawah ini:</p>

    <form>
        <div class="baris">
            <label for="no">No. Pesanan:</label>
            <input type="text" id="no" name="no_pesanan" required>
        </div>

        <div class="baris">
            <label for="tanggal">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" required>
        </div>

        <div class="baris">
            <label for="pelanggan">Nama Pelanggan:</label>
            <input type="text" id="pelanggan" name="nama_pelanggan" required>
        </div>

        <div class="baris">
            <label for="produk">Nama Produk:</label>
            <input type="text" id="produk" name="nama_produk" required>
        </div>

        <div class="baris">
            <label for="jumlah">Jumlah:</label>
            <input type="number" id="jumlah" name="jumlah" min="1" required>
        </div>

        <div class="baris">
            <label for="status">Status:</label>
            <select id="status" name="status">
                <option>Baru</option>
                <option>Diproses</option>
                <option>Selesai</option>
            </select>
        </div>

        <button type="submit">Simpan</button>
    </form>

    <a href="index.php" class="kembali">Kembali ke Dashboard</a>
</body>
</html>