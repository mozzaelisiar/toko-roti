<?php
session_start();
include 'koneksi.php';

// Cek apakah ada data yang dikirim dari keranjang
if (!isset($_POST['pilih']) || empty($_POST['pilih'])) {
    echo "<script>alert('Pilih produk dulu woyy!'); window.location='pesan_roti.php?halaman=keranjang';</script>";
    exit();
}

$id_terpilih = $_POST['pilih'];
$total_bayar = 0;
$nama_pelanggan = "Tamu"; // Bisa diganti input field nama kalau mau

// 1. HITUNG TOTAL HARGA DULU
foreach ($id_terpilih as $key) {
    if (isset($_SESSION['keranjang'][$key])) {
        $total_bayar += ($_SESSION['keranjang'][$key]['harga'] * $_SESSION['keranjang'][$key]['qty']);
    }
}

// 2. MASUKKAN KE TABEL PESANAN
$query_pesan = "INSERT INTO pesanan (nama_pelanggan, total_harga, status) VALUES ('$nama_pelanggan', '$total_bayar', 'Selesai')";
mysqli_query($koneksi, $query_pesan);
$id_pesanan_baru = mysqli_insert_id($koneksi); // Ambil ID pesanan yang baru dibuat

// 3. MASUKKAN KE DETAIL PESANAN
foreach ($id_terpilih as $key) {
    $item = $_SESSION['keranjang'][$key];
    $id_produk = $item['id'];
    $qty = $item['qty'];
    $rasa = $item['rasa'];
    $total_harga = $item['harga'] * $qty;

    $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_produk, rasa, total_harga) 
                     VALUES ('$id_pesanan_baru', '$id_produk', '$rasa', '$total_harga')";
    mysqli_query($koneksi, $query_detail);

    // 4. HAPUS ITEM YANG SUDAH DIBELI DARI KERANJANG
    unset($_SESSION['keranjang'][$key]);
}

// 5. BERHASIL!
echo "<script>alert('Yeay! Pembayaran berhasil. Total: Rp ".number_format($total_bayar)."'); window.location='pesan_roti.php';</script>";
?>

<table class="w-full text-left border-collapse">
    <thead>
        <tr class="bg-[#FAF6F1] text-[#8C6A53]">
            <th class="p-4">Nama Pelanggan</th>
            <th class="p-4">Tanggal</th>
            <th class="p-4">Total</th>
            <th class="p-4">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $q = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC");
        while($r = mysqli_fetch_assoc($q)): ?>
        <tr class="border-b">
            <td class="p-4 font-bold"><?= $r['nama_pelanggan'] ?></td>
            <td class="p-4"><?= date('d M Y, H:i', strtotime($r['tanggal_pesan'])) ?></td>
            <td class="p-4">Rp <?= number_format($r['total_harga']) ?></td>
            <td class="p-4">
                <span class="px-3 py-1 rounded-full text-[10px] font-black 
                <?= $r['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' ?>">
                    <?= $r['status'] ?>
                </span>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

echo "<script>
        alert('Pembayaran berhasil!'); 
        window.location='nota.php?id=$id_pesanan_baru';
      </script>";