<?php
session_start();
include 'koneksi.php';

// Ambil ID pesanan terakhir
$id_pesanan = $_GET['id'] ?? 0;
$q = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id = '$id_pesanan'");
$d = mysqli_fetch_assoc($q);

if (!$d) {
    die("Nota tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pembelian - MLT BAKE SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { background-color: #FAF6F1; font-family: 'Quicksand'; }</style>
</head>
<body class="p-6">
    <div class="max-w-xs mx-auto bg-white p-8 rounded-[2rem] border-4 border-dashed border-[#8C6A53] shadow-lg">
        <h1 class="text-center font-black text-[#8C6A53] text-xl mb-2 italic">MLT BAKE SHOP</h1>
        <p class="text-[9px] text-center mb-6">Jl. Rembang - Purbalingga No. 1</p>
        
        <div class="text-[10px] font-bold text-gray-500 mb-4 uppercase">
            <p>Tgl: <?= date('d/m/y H:i', strtotime($d['tanggal_pesan'])) ?></p>
            <p>Nama: <?= $d['nama_pelanggan'] ?></p>
        </div>

        <div class="border-t-2 border-b-2 border-dashed py-4 my-4 space-y-2">
            <?php
            $det = mysqli_query($koneksi, "SELECT detail_pesanan.*, produk.nama_produk 
                                          FROM detail_pesanan 
                                          JOIN produk ON detail_pesanan.id_produk = produk.id 
                                          WHERE id_pesanan = '$id_pesanan'");
            while($item = mysqli_fetch_assoc($det)): ?>
                <div class="flex justify-between text-[11px] font-black uppercase text-[#8C6A53]">
                    <span><?= $item['qty'] ?>x <?= $item['nama_produk'] ?> (<?= $item['rasa'] ?>)</span>
                    <span>Rp <?= number_format($item['subtotal']) ?></span>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="flex justify-between font-black text-[#8C6A53] text-lg mt-4">
            <span>TOTAL</span>
            <span>Rp <?= number_format($d['total_harga']) ?></span>
        </div>
        
        <p class="text-center text-[9px] mt-8 opacity-50">TERIMA KASIH SUDAH ORDER! ✨</p>
        <button onclick="window.print()" class="w-full mt-4 bg-[#8C6A53] text-white py-2 rounded-xl text-[10px] font-bold">CETAK NOTA</button>
    </div>
</body>
</html>

