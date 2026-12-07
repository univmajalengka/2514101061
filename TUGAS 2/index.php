
<?php
$belanja = "";
$diskon = 0;
$totalBayar = 0;
$persen = 0;
$hitung = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $belanja = (int) ($_POST["belanja"] ?? 0);

    if ($belanja > 0) {
        $hitung = true;

        if ($belanja >= 100000) {
            $persen = 10;
        } elseif ($belanja >= 50000) {
            $persen = 5;
        }

        $diskon = $belanja * $persen / 100;
        $totalBayar = $belanja - $diskon;
    }
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Discount Calculator</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: #0c1020;
    color: white;
    min-height: 100vh;
    padding: 35px 20px;
}

.container {
    max-width: 850px;
    margin: auto;
}

.header {
    text-align: center;
    margin-bottom: 35px;
}

.logo {
    width: 65px;
    height: 65px;
    margin: auto auto 15px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    background: linear-gradient(135deg, #8155ff, #bd63ff);
    box-shadow: 0 0 30px #8555ff55;
}

.header h1 {
    font-size: 30px;
    margin-bottom: 8px;
}

.header p {
    color: #9ca3bd;
}

.card {
    background: #171d32;
    border: 1px solid #303954;
    border-radius: 22px;
    padding: 30px;
    margin-bottom: 22px;
    box-shadow: 0 15px 40px #0003;
}

.card h2 {
    font-size: 19px;
    margin-bottom: 22px;
}

label {
    display: block;
    margin-bottom: 10px;
    color: #b6bdd4;
}

input {
    width: 100%;
    padding: 17px;
    border-radius: 12px;
    border: 1px solid #394563;
    background: #0e1427;
    color: white;
    font-size: 17px;
    outline: none;
    margin-bottom: 20px;
}

input:focus {
    border-color: #a16aff;
    box-shadow: 0 0 0 3px #a16aff22;
}

button {
    width: 100%;
    padding: 16px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(100deg, #7955f7, #b45bff);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px #985aff55;
}

.result {
    animation: muncul .5s ease;
}

@keyframes muncul {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.result-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.result-box {
    background: #202943;
    padding: 20px;
    border-radius: 15px;
    border: 1px solid #36415e;
}

.result-box p {
    color: #aab3ce;
    font-size: 13px;
    margin-bottom: 10px;
}

.result-box h3 {
    font-size: 21px;
}

.discount {
    color: #55e6a5;
}

.total {
    margin-top: 18px;
    padding: 25px;
    border-radius: 16px;
    background: linear-gradient(120deg, #6042cf, #873fe2);
}

.total p {
    color: #e2d9ff;
    margin-bottom: 10px;
}

.total h2 {
    font-size: 30px;
    margin: 0;
}

.rules {
    display: grid;
    gap: 13px;
}

.rule {
    display: flex;
    justify-content: space-between;
    padding: 15px;
    border-radius: 12px;
    background: #202943;
    color: #dce2f5;
}

.rule span:last-child {
    color: #a987ff;
    font-weight: bold;
}

.footer {
    text-align: center;
    color: #727d9a;
    font-size: 13px;
    padding: 15px;
}

.error {
    color: #ff8585;
    margin-bottom: 15px;
}

@media(max-width: 550px) {
    .result-grid {
        grid-template-columns: 1fr;
    }

    .header h1 {
        font-size: 24px;
    }

    .card {
        padding: 22px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">🛍️</div>
        <h1>Discount Calculator</h1>
        <p>Smart Shopping • Easy Calculation</p>
    </div>

    <div class="card">
        <h2>💰 Hitung Diskon Belanja</h2>

        <form method="POST">
            <label>Masukkan Total Belanja</label>

            <input
                type="number"
                name="belanja"
                placeholder="Contoh: 120000"
                min="1"
                required
                value="<?= htmlspecialchars((string)$belanja) ?>"
            >

            <button type="submit">
                ✨ Hitung Sekarang
            </button>
        </form>
    </div>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !$hitung): ?>
        <div class="card error">
            Masukkan nominal belanja yang lebih dari Rp 0.
        </div>
    <?php endif; ?>

    <?php if ($hitung): ?>

    <div class="card result">
        <h2>📊 Hasil Perhitungan</h2>

        <div class="result-grid">

            <div class="result-box">
                <p>Total Belanja</p>
                <h3><?= rupiah($belanja) ?></h3>
            </div>

            <div class="result-box">
                <p>Persentase Diskon</p>
                <h3 class="discount"><?= $persen ?>%</h3>
            </div>

            <div class="result-box">
                <p>Potongan Harga</p>
                <h3 class="discount"><?= rupiah($diskon) ?></h3>
            </div>

            <div class="result-box">
                <p>Status Diskon</p>
                <h3><?= $persen > 0 ? "Berhasil 🎉" : "Tidak Ada" ?></h3>
            </div>

        </div>

        <div class="total">
            <p>Total Pembayaran</p>
            <h2><?= rupiah($totalBayar) ?></h2>
        </div>
    </div>

    <?php endif; ?>

    <div class="card">
        <h2>🎯 Ketentuan Diskon</h2>

        <div class="rules">
            <div class="rule">
                <span>Belanja ≥ Rp100.000</span>
                <span>10%</span>
            </div>

            <div class="rule">
                <span>Belanja ≥ Rp50.000</span>
                <span>5%</span>
            </div>

            <div class="rule">
                <span>Belanja < Rp50.000</span>
                <span>0%</span>
            </div>
        </div>
    </div>

    <div class="footer">
        Diskon Kalkulator © 2026
        <br>
        Dibuat Untuk Tugas UTS Pengembangan Aplikasi Berbasis web
        <br>
        Universitas Majalengka 2026
    </div>

</div>

</body>
</html>
