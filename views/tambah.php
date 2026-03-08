<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Data Kendaraan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Tambah Data Kendaraan</h2>
        <form  action="../controllers/simpan.php" method="POST">
            <div class="mb-3">
                <label>Nama Kendaraan</label>
                <input type="text" name="nama" class="form control" required>
            </div>

            <div class="mb-3">
                <label>Merk</label>
                <input type="text" name="merk" class="form control" required>
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form control" required>
            </div>

            <div class="mb-3">
                <label>Tipe Kendaraan</label>
                <select name="tipe" class="form-control">
                    <option value="Mobil">Mobil</option>
                    <option value="Motor">Motor</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
            
            <a href="index.php" class="bt bt-secondary">
                Kembali
            </a>
        </form>
    </body>
</html>