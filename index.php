<?php
$products = [
    ["nama" => "Strawberry Sweet Bread", "harga" => 13000, "gambar" => "img/sweetbread.jpg"],
    ["nama" => "Strawberry Donut", "harga" => 10000, "gambar" => "img/strawberrydonut.jpg"],
    ["nama" => "Strawberry Macaron", "harga" => 14000, "gambar" => "img/strawberrymacaron.jpg"],
    ["nama" => "Strawberry Cupcake", "harga" => 15000, "gambar" => "img/strawberrycupcake.jpg"],
    ["nama" => "Strawberry Cookies", "harga" => 9000, "gambar" => "img/strawberrycookies.jpg"],
    ["nama" => "Strawberry Cheesecake", "harga" => 22000, "gambar" => "img/strawberrycheesecake.jpg"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Silmi Strawberry Bakery</title>
    <link rel="stylesheet" href="style.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<h1 class="judul">Silmi Strawberry Bakery 🍓🎀</h1>
<p class="tagline">Sweet Taste, Sweet Days 💗</p>

<div class="container">
    <?php foreach($products as $p): ?>
    <div class="card">
        <img src="<?= $p["gambar"]; ?>">
        <h3><?= $p["nama"]; ?></h3>
        <p>Rp <?= number_format($p["harga"],0,",","."); ?></p>
        <button class="btn-add" onclick="addToCart('<?= $p["nama"]; ?>')">
            Tambah ke Keranjang 🎀
        </button>
    </div>
    <?php endforeach; ?>
</div>

<h2 class="keranjang-title">🛒 Keranjang Belanja</h2>
<ul id="cart"></ul>

<script src="script.js"></script>
</body>
</html>
