<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Produk</title>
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
    <h1>Form Data Produk</h1>
    <p>Input data produk pada form di bawah ini:</p>

    <form>
        <div class="baris">
            <label for="kode">Kode Produk:</label>
            <input type="text" id="kode" name="kode_produk" required>
        </div>

        <div class="baris">
            <label for="nama">Nama Produk:</label>
            <input type="text" id="nama" name="nama_produk" required>
        </div>

        <div class="baris">
            <label for="satuan">Satuan:</label>
            <select id="satuan" name="satuan">
                <option>Pcs</option>
                <option>Unit</option>
                <option>Box</option>
                <option>Lusin</option>
                <option>Kg</option>
            </select>
        </div>

        <button type="submit">Simpan</button>
    </form>

    <a href="index.php" class="kembali">Kembali ke Dashboard</a>
</body>
</html>