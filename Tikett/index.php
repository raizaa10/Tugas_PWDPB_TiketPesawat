<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$nama = $kode = $kelas = "";
$harga = $total = 0;
$jumlah = 0;
$namaPesawat = "";

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $kode   = $_POST['kode'];
    $kelas  = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    if ($kode == "GRD") {
        $namaPesawat = "Garuda";
        if ($kelas == "Eksekutif") $harga = 1500000;
        elseif ($kelas == "Bisnis") $harga = 900000;
        else $harga = 500000;
    }

    if ($kode == "MRT") {
        $namaPesawat = "Merpati";
        if ($kelas == "Eksekutif") $harga = 1200000;
        elseif ($kelas == "Bisnis") $harga = 800000;
        else $harga = 400000;
    }

    if ($kode == "RTV") {
        $namaPesawat = "Batavia";
        if ($kelas == "Eksekutif") $harga = 1000000;
        elseif ($kelas == "Bisnis") $harga = 700000;
        else $harga = 300000;
    }

    $total = $harga * $jumlah;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(120deg, #90EE90, #bbc2b4);
            margin: 0;
            padding: 40px 0;
        }

        .card {
            width: 440px;
            margin: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .header {
            background: #32CD32;
            color: #fff;
            text-align: center;
            padding: 15px;
            font-size: 16px;
            letter-spacing: 1px;
            position: relative;
        }

        .logout-link {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            background: rgba(255,255,255,0.2);
            padding: 5px 10px;
            border-radius: 10px;
        }

        .logout-link:hover {
            background: rgba(255,255,255,0.3);
        }

        .content {
            padding: 20px;
        }

        table {
            width: 100%;
            font-size: 14px;
        }

        td {
            padding: 7px;
            vertical-align: middle;
        }

        input[type=text],
        input[type=number],
        select {
            width: 100%;
            padding: 7px;
            border-radius: 6px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #90EE90;
            outline: none;
            box-shadow: 0 0 5px rgba(144, 238, 144, 0.6);
        }

        .radio-group input {
            margin-right: 4px;
        }

        .radio-group label {
            margin-right: 12px;
            font-weight: 500;
        }

        .center {
            text-align: center;
        }

        .btn {
            padding: 8px 18px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            margin: 5px;
        }

        .btn-save {
            background: #00FF7F;
            color: white;
        }

        .btn-reset {
            background: #bdc3c7;
        }

        .btn-save:hover {
            background: #32CD32;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: #00FF7F;
            color: #fff;
            border-radius: 12px;
            font-size: 12px;
        }

        .result hr {
            border: 1px dashed #00FF7F;
            margin: 10px 0;
        }

        .total {
            background: #F0FFF0;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            color: #1e8449;
            text-align: center;
            margin-top: 10px;
            font-size: 16px;
        }

        .icon {
            font-size: 18px;
            margin-right: 5px;
        }
    </style>
</head>

<body>

<div class="card">
    <div class="header">
        ✈️ TIKET ONLINE JAKARTA - MALAYSIA
        <a href="logout.php" class="logout-link">Logout</a>
    </div>
    <div class="content">

        <form method="post">
            <table>
                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>Kode Pesawat</td>
                    <td>
                        <select name="kode">
                            <option value="GRD">GRD</option>
                            <option value="MRT">MRT</option>
                            <option value="RTV">RTV</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Kelas Tiket</td>
                    <td class="radio-group">
                        <label><input type="radio" name="kelas" value="Eksekutif" required> Eksekutif</label>
                        <label><input type="radio" name="kelas" value="Bisnis"> Bisnis</label>
                        <label><input type="radio" name="kelas" value="Ekonomi"> Ekonomi</label>
                    </td>
                </tr>
                <tr>
                    <td>Jumlah Tiket</td>
                    <td><input type="number" name="jumlah" min="1" required></td>
                </tr>
                <tr>
                    <td colspan="2" class="center">
                        <button class="btn btn-save" name="simpan">Simpan</button>
                        <button class="btn btn-reset" type="reset">Batal</button>
                    </td>
                </tr>
            </table>
        </form>

    </div>
</div>

<?php if (isset($_POST['simpan'])) { ?>
<div class="card result">
    <div class="header">📄 DETAIL PEMESANAN</div>
    <div class="content">

        <table>
            <tr><td>Nama</td><td>: <?= $nama ?></td></tr>
            <tr><td>Pesawat</td><td>: <span class="badge"><?= $namaPesawat ?></span></td></tr>
            <tr><td>Kelas</td><td>: <?= $kelas ?></td></tr>
            <tr><td>Harga Tiket</td><td>: Rp <?= number_format($harga,0,',','.') ?></td></tr>
            <tr><td>Jumlah Tiket</td><td>: <?= $jumlah ?></td></tr>
        </table>

        <div class="total">
            💰 Total Bayar : Rp <?= number_format($total,0,',','.') ?>
        </div>

    </div>
</div>
<?php } ?>

</body>
</html>