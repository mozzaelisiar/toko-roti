<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['ses_tipe']) || $_SESSION['ses_tipe'] != '1') {
    header("location:login.php"); exit;
}


if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')");

    if ($query) {
        echo "<script>alert('Roti Berhasil Ditambahkan! 🍞'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal nambah roti, coba cek lagi database kamu!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu Pixel 🥯</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=VT323&family=Quicksand:wght@700;800&display=swap" rel="stylesheet">
    <style>
        .font-pixel { font-family: 'VT323', monospace; }
        body { background-color: #FAF6F1; font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="bg-white p-12 rounded-[3.5rem] shadow-2xl border-4 border-[#8C6A53] w-[500px]">
        <h1 class="text-5xl font-pixel text-[#8C6A53] mb-2 uppercase tracking-tighter text-center italic">Tambah Menu 🍞</h1>
        <p class="text-[9px] font-bold text-[#A9907E] uppercase tracking-[0.4em] text-center mb-10">Masukkan varian roti terbaru ke oven digital</p>

        <form method="POST" class="space-y-6">
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-[#8C6A53] ml-4">Nama Roti</label>
                <input type="text" name="nama_produk" required class="w-full mt-2 p-5 bg-[#FAF6F1] border-2 border-[#E9E0D3] rounded-[2rem] focus:outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]" placeholder="Misal: Croissant Coklat Pixel">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-[#8C6A53] ml-4">Harga (Rp)</label>
                    <input type="number" name="harga" required class="w-full mt-2 p-5 bg-[#FAF6F1] border-2 border-[#E9E0D3] rounded-[2rem] focus:outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]" placeholder="15000">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-[#8C6A53] ml-4">Jumlah Stok</label>
                    <input type="number" name="stok" required class="w-full mt-2 p-5 bg-[#FAF6F1] border-2 border-[#E9E0D3] rounded-[2rem] focus:outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]" placeholder="50">
                </div>
            </div>

            <div class="pt-6 flex flex-col gap-4">
                <button type="submit" name="simpan" class="bg-[#8C6A53] text-white py-5 rounded-[2rem] font-black shadow-[0_6px_0_0_#6F4E37] hover:bg-[#6F4E37] transition-all active:translate-y-1 uppercase tracking-widest text-xs">
                    🔥 Simpan
                </button>
                <a href="dashboard.php" class="text-center text-[10px] font-bold text-[#A9907E] uppercase tracking-widest hover:underline">Batal & Kembali</a>
            </div>
        </form>
    </div>

</body>
</html>