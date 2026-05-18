<?php
session_start();
include 'koneksi.php';

// --- PEMBERSIH SAMPAH (Anti Fatal Error) ---
if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// 1. TAMBAH KE KERANJANG
if (isset($_POST['proses_tambah'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_produk']);
    $rasa = $_POST['rasa'] ?? 'Original';
    $qty = (int)$_POST['qty'];

    $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
    if ($d = mysqli_fetch_assoc($q)) {
        $key = $id . "_" . $rasa;
        if (isset($_SESSION['keranjang'][$key])) {
            $_SESSION['keranjang'][$key]['qty'] += $qty;
        } else {
            $_SESSION['keranjang'][$key] = [
                'id' => $id,
                'nama' => $d['nama_produk'],
                'harga' => $d['harga'],
                'qty' => $qty,
                'rasa' => $rasa
            ];
        }
    }
    header("Location: pesan_roti.php");
    exit();
}

// 2. UPDATE QTY (TAMBAH/KURANG)
if (isset($_GET['aksi']) && isset($_GET['key'])) {
    $key = $_GET['key'];
    if (isset($_SESSION['keranjang'][$key])) {
        if ($_GET['aksi'] == 'tambah') {
            $_SESSION['keranjang'][$key]['qty']++;
        } elseif ($_GET['aksi'] == 'kurang') {
            $_SESSION['keranjang'][$key]['qty']--;
            if ($_SESSION['keranjang'][$key]['qty'] <= 0) {
                unset($_SESSION['keranjang'][$key]);
            }
        }
    }
    header("Location: pesan_roti.php?halaman=keranjang");
    exit();
}

$halaman = $_GET['halaman'] ?? 'menu';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MLT BAKE SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Quicksand'; background-color: #FAF6F1; }</style>
</head>
<body class="p-6">

    <nav class="flex justify-between items-center mb-10 bg-white p-6 rounded-[2.5rem] shadow-sm border-b-4 border-[#8C6A53]">
        <a href="pesan_roti.php" class="text-2xl font-black text-[#8C6A53] italic uppercase">MLT BAKE SHOP 🥐</a>
        <a href="?halaman=keranjang" class="bg-[#8C6A53] text-white px-6 py-3 rounded-2xl font-black shadow-md">
            🛒 (<?= count($_SESSION['keranjang']) ?>)
        </a>
    </nav>

    <?php if ($halaman == 'menu'): ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php 
            $res = mysqli_query($koneksi, "SELECT * FROM produk");
            while($r = mysqli_fetch_assoc($res)): ?>
                <form action="?halaman=detail" method="POST">
                    <input type="hidden" name="id_produk" value="<?= $r['id_produk'] ?>">
                    <button type="submit" class="w-full bg-white p-6 rounded-[3rem] border-4 border-[#E9E0D3] hover:border-[#8C6A53] transition-all text-center">
                        <div class="text-6xl mb-4">🍞</div>
                        <h3 class="font-black text-[#8C6A53] uppercase text-[11px]"><?= htmlspecialchars($r['nama_produk']) ?></h3>
                        <p class="text-[10px] font-bold text-gray-400">Rp <?= number_format($r['harga']) ?></p>
                    </button>
                </form>
            <?php endwhile; ?>
        </div>

    <?php elseif ($halaman == 'detail'): ?>
        <?php 
        $id_p    = $_POST['id_produk'] ?? $_GET['id_produk'];
        $id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id_p'"));
        ?>
        <div class="max-w-md mx-auto bg-white p-12 rounded-[4rem] border-4 border-[#8C6A53] relative">
            <a href="pesan_roti.php" class="absolute top-8 right-10 font-black text-2xl text-[#8C6A53]">✕</a>
            <h2 class="text-2xl font-black text-[#8C6A53] text-center uppercase"><?= $id['nama_produk'] ?></h2>
            <form method="POST" class="mt-8 space-y-4">
                <input type="hidden" name="id_produk" value="<?= $id['id_produk'] ?>">
                <select name="rasa" class="w-full p-4 rounded-2xl bg-[#FAF6F1] font-bold text-xs outline-none">
                    <option>Cokelat Melted</option><option>Keju Prochiz</option>
                    <option>Nuttela Sea Salt</option><option>Matcha</option>
                    <option>Red velvet</option><option>Cashew Chocolate</option>
                </select>
                <input type="number" name="qty" value="1" min="1" class="w-full p-4 rounded-2xl border-2 text-center">
                <button type="submit" name="proses_tambah" class="w-full bg-[#8C6A53] text-white py-4 rounded-2xl font-black uppercase">TAMBAH ✨</button>
            </form>
        </div>

    <?php elseif ($halaman == 'keranjang'): ?>
        <div class="max-w-md mx-auto bg-white p-10 rounded-[3.5rem] border-4 border-[#8C6A53] relative">
            <a href="pesan_roti.php" class="absolute top-8 right-10 font-black text-2xl text-[#8C6A53]">✕</a>
            <h2 class="text-2xl font-black text-[#8C6A53] mb-8 text-center uppercase">CHECKOUT 🛒</h2>
            
            <form action="proses_bayar.php" method="POST">
                <?php if(!empty($_SESSION['keranjang'])): ?>
                    <?php foreach($_SESSION['keranjang'] as $key => $item): ?>
                        <div class="flex items-center gap-4 p-5 bg-[#FAF6F1] rounded-3xl border-2 border-dashed mb-4">
                            <input type="checkbox" name="pilih[]" value="<?= $key ?>">
                            <div class="flex-1">
                                <p class="text-[10px] font-black uppercase"><?= htmlspecialchars($item['nama']) ?></p>
                                <p class="text-[10px] font-black">Rp <?= number_format($item['harga'] * $item['qty']) ?></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="?aksi=kurang&key=<?= $key ?>">-</a>
                                <span class="font-black"><?= $item['qty'] ?></span>
                                <a href="?aksi=tambah&key=<?= $key ?>">+</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" class="w-full bg-[#8C6A53] text-white py-5 rounded-[2rem] font-black uppercase">BAYAR ✨</button>
                <?php else: ?>
                    <p class="text-center py-20 opacity-30">Keranjang Kosong</p>
                <?php endif; ?>
            </form>
        </div>
    <?php endif; ?>

</body>
</html>