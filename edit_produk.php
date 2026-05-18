<?php
session_start();
include 'koneksi.php';

// 1. Ambil ID dari POST (Karena di dashboard kita kirim pake form POST)
$id = $_POST['id_produk'] ?? '';

if (empty($id)) {
    // Kalau ID kosong (iseng buka file langsung), balikin ke dashboard
    header("location:dashboard.php");
    exit;
}

// 2. Ambil data lama dari database
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
$data = mysqli_fetch_assoc($query);

// 3. Logika Proses Update
if (isset($_POST['update_produk'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id_produk='$id'");
    
    // PENTING: Balik ke dashboard sambil bawa data POST 'page' biar tetep di halaman STOK
    // Kita pake form otomatis biar tetep Murni POST
    echo "
    <form id='backForm' action='dashboard.php' method='POST'>
        <input type='hidden' name='page' value='stok'>
    </form>
    <script>document.getElementById('backForm').submit();</script>
    ";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Roti 🥐</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=VT323&family=Quicksand:wght@700;800&display=swap" rel="stylesheet">
    <style>
        .font-pixel { font-family: 'VT323'; }
        body { font-family: 'Quicksand'; background-color: #FAF6F1; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white p-10 rounded-[3rem] border-4 border-[#8C6A53] shadow-[0_10px_0_0_#E9E0D3]">
        <h2 class="text-4xl font-pixel text-[#8C6A53] uppercase italic mb-8 text-center">Edit Data Roti 🥐</h2>

        <form method="POST" class="space-y-5">
            <input type="hidden" name="id_produk" value="<?= $data['id_produk'] ?>">

            <div>
                <label class="text-[10px] font-black uppercase text-[#A9907E] ml-2">Nama Roti</label>
                <input type="text" name="nama" value="<?= $data['nama_produk'] ?>" required 
                    class="w-full p-4 rounded-2xl border-2 border-[#E9E0D3] outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]">
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-[#A9907E] ml-2">Harga (Rp)</label>
                <input type="number" name="harga" value="<?= $data['harga'] ?>" required 
                    class="w-full p-4 rounded-2xl border-2 border-[#E9E0D3] outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]">
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-[#A9907E] ml-2">Jumlah Stok</label>
                <input type="number" name="stok" value="<?= $data['stok'] ?>" required 
                    class="w-full p-4 rounded-2xl border-2 border-[#E9E0D3] outline-none focus:border-[#8C6A53] font-bold text-[#6F4E37]">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="page" value="stok" formaction="dashboard.php"
                    class="flex-1 py-4 rounded-2xl border-2 border-[#E9E0D3] text-[10px] font-black uppercase text-[#A9907E] hover:bg-gray-50 transition-all">
                    Batal
                </button>
                
                <button type="submit" name="update_produk" 
                    class="flex-1 bg-[#8C6A53] py-4 rounded-2xl text-[10px] font-black uppercase text-white shadow-[0_4px_0_0_#6F4E37] hover:scale-105 active:translate-y-1 transition-all">
                    Simpan ✨
                </button>
            </div>
        </form>
    </div>

</body>
</html>