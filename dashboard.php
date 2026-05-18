<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['ses_tipe']) || $_SESSION['ses_tipe'] != '1') {
    header("location:login.php"); exit;
}

$halaman = $_POST['page'] ?? 'kasir';

// --- LOGIKA KASIR MULTI-PRODUK ---
if (isset($_POST['proses_kasir'])) {
    $item_ids = $_POST['id_produk'] ?? [];
    $item_qtys = $_POST['jumlah'] ?? [];
    $total_semua = 0;
    $total_pcs_semua = 0;
    $rincian_struk = "";

    foreach ($item_ids as $key => $id) {
        if ($id != "0" && !empty($item_qtys[$key]) && $item_qtys[$key] > 0) {
            $qty = $item_qtys[$key];
            $res = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk = '$id'");
            $d = mysqli_fetch_assoc($res);
            
            $subtotal = $d['harga'] * $qty;
            $total_semua += $subtotal;
            $total_pcs_semua += $qty;
            $rincian_struk .= "{$d['nama_produk']} ({$qty}x) - Rp" . number_format($subtotal) . "\n";

            // Potong Stok
            mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE id_produk = '$id'");
        }
    }

    if ($total_semua > 0) {
        // Simpan ke tabel pesanan (Membutuhkan kolom 'jumlah' dan 'tanggal_pesan')
        mysqli_query($koneksi, "INSERT INTO pesanan (nama_pelanggan, total_harga, jumlah, status, tanggal_pesan) 
                                VALUES ('Kasir Toko', '$total_semua', '$total_pcs_semua', 'Selesai', NOW())");
        $berhasil = true;
        $struk_rincian = $rincian_struk;
        $struk_total = $total_semua;
    }
    $halaman = 'kasir';
}

// --- LOGIKA UPDATE & HAPUS ---
if (isset($_POST['proses_update_status'])) {
    mysqli_query($koneksi, "UPDATE pesanan SET status = '{$_POST['status_baru']}' WHERE id_pesanan = '{$_POST['id_pesanan']}'");
    $halaman = 'pesanan'; 
}
if (isset($_POST['hapus_produk'])) {
    mysqli_query($koneksi, "DELETE FROM produk WHERE id = '{$_POST['id_produk']}'");
    $halaman = 'stok';
}

// --- LOGIKA STATISTIK (7 HARI TERAKHIR) ---
$hari_labels = []; $data_pcs = []; $data_duit = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $hari_labels[] = date('D', strtotime($tgl));
    $q_stat = mysqli_query($koneksi, "SELECT SUM(jumlah) as total_pcs, SUM(total_harga) as total_rp FROM pesanan WHERE DATE(tanggal_pesan) = '$tgl'");
    $r_st = mysqli_fetch_assoc($q_stat);
    $data_pcs[] = $r_st['total_pcs'] ?? 0;
    $data_duit[] = ($r_st['total_rp'] ?? 0) / 1000; // Dalam ribuan
}

$nama_admin = $_SESSION['ses_nama'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin MLT BAKE SHOP 🍞</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=VT323&family=Quicksand:wght@700;800&display=swap" rel="stylesheet">
    <style> .font-pixel { font-family: 'VT323'; } body { font-family: 'Quicksand'; background-color: #FAF6F1; } </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-64 bg-white border-r-4 border-[#8C6A53] flex flex-col p-6 sticky top-0 h-screen shadow-xl text-center">
        <div class="mb-6"><h1 class="text-3xl font-pixel text-[#8C6A53] italic uppercase tracking-tighter">MLT BAKE SHOP</h1></div>
        
        <div class="mb-8 p-4 bg-[#FAF6F1] rounded-2xl border-2 border-[#E9E0D3]">
            <div class="w-12 h-12 bg-[#8C6A53] rounded-full mx-auto mb-2 flex items-center justify-center text-2xl border-2 border-[#6F4E37]">🍞</div>
            <p class="text-[10px] font-black text-[#6F4E37] uppercase italic"><?= $nama_admin ?></p>
        </div>

        <nav class="space-y-4 flex-1">
            <form method="POST"><input type="hidden" name="page" value="kasir"><button type="submit" class="w-full text-left p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest <?= $halaman == 'kasir' ? 'bg-[#6F4E37] text-white shadow-[0_4px_0_0_#4A3423]' : 'text-[#A9907E]' ?>">📠 Kasir Toko</button></form>
            <form method="POST"><input type="hidden" name="page" value="stok"><button type="submit" class="w-full text-left p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest <?= $halaman == 'stok' ? 'bg-[#8C6A53] text-white' : 'text-[#A9907E]' ?>">📦 Kelola Stok</button></form>
            <form method="POST"><input type="hidden" name="page" value="pesanan"><button type="submit" class="w-full text-left p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest <?= $halaman == 'pesanan' ? 'bg-[#8C6A53] text-white' : 'text-[#A9907E]' ?>">🛒 Pesanan</button></form>
            <form method="POST"><input type="hidden" name="page" value="home"><button type="submit" class="w-full text-left p-4 rounded-2xl text-[10px] font-black uppercase tracking-widest <?= $halaman == 'home' ? 'bg-[#8C6A53] text-white shadow-[0_4px_0_0_#6F4E37]' : 'text-[#A9907E]' ?>">📊 Statistik</button></form>
        </nav>
        <a href="logout.php" class="bg-red-50 text-red-500 p-4 rounded-2xl text-[9px] font-black uppercase">Logout ❌</a>
    </aside>

    <main class="flex-1 p-10">

        <?php if($halaman == 'kasir'): ?>
            <h2 class="text-4xl font-pixel text-[#8C6A53] uppercase italic mb-8">Kasir MLT Bake Shop 📠</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="bg-white p-8 rounded-[3rem] border-4 border-[#8C6A53] shadow-[0_8px_0_0_#E9E0D3]">
                    <form method="POST">
                        <input type="hidden" name="page" value="kasir">
                        <div id="item-list" class="space-y-4 mb-4">
                            <div class="flex gap-2 item-row">
                                <select name="id_produk[]" class="pilih-roti w-2/3 p-4 rounded-2xl border-2 border-[#E9E0D3] font-bold outline-none">
                                    <option value="0" data-harga="0">-- Pilih Roti --</option>
                                    <?php $pr = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");
                                    while($dr = mysqli_fetch_assoc($pr)): ?>
                                        <option value="<?= $dr['id_produk'] ?>" data-harga="<?= $dr['harga'] ?>"><?= $dr['nama_produk'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                                <input type="number" name="jumlah[]" class="qty-input w-1/3 p-4 rounded-2xl border-2 border-[#E9E0D3] font-bold outline-none" placeholder="Qty">
                            </div>
                        </div>
                        <button type="button" onclick="tambahItem()" class="mb-4 text-[#8C6A53] font-black text-[10px] uppercase border-2 border-[#8C6A53] px-4 py-2 rounded-xl">+ Tambah Jenis</button>
                        <div class="p-4 bg-[#FAF6F1] rounded-2xl text-center border-2 border-dashed border-[#8C6A53] mb-4">
                            <h4 id="total-display" class="text-2xl font-pixel text-[#8C6A53]">Total: Rp 0</h4>
                        </div>
                        <button name="proses_kasir" class="w-full bg-[#8C6A53] text-white py-4 rounded-2xl text-[10px] font-black uppercase shadow-[0_4px_0_0_#6F4E37]">Proses Bayar ✨</button>
                    </form>
                </div>
                <div class="bg-white p-8 rounded-[1rem] border-2 border-[#E9E0D3] font-mono text-[10px] shadow-sm">
                    <p class="text-center font-bold mb-4">STRUK MLT BAKE SHOP</p>
                    <?php if(isset($berhasil)): ?>
                        <pre class="whitespace-pre-wrap"><?= $struk_rincian ?></pre>
                        <p class="font-bold border-t border-dashed pt-2 mt-2">TOTAL : Rp <?= number_format($struk_total) ?></p>
                        <button onclick="window.print()" class="w-full mt-4 bg-gray-100 p-2 rounded">Cetak Struk 🖨️</button>
                    <?php else: ?>
                        <p class="text-center italic opacity-30 my-10">Menunggu transaksi...</p>
                    <?php endif; ?>
                </div>
            </div>
            <script>
                function tambahItem() {
                    const container = document.getElementById('item-list');
                    const row = container.querySelector('.item-row').cloneNode(true);
                    row.querySelector('.qty-input').value = "";
                    container.appendChild(row);
                    attachListeners();
                }
                function attachListeners() {
                    const inputs = document.querySelectorAll('.pilih-roti, .qty-input');
                    inputs.forEach(el => el.addEventListener('input', () => {
                        let total = 0;
                        document.querySelectorAll('.item-row').forEach(row => {
                            const h = row.querySelector('.pilih-roti').options[row.querySelector('.pilih-roti').selectedIndex].getAttribute('data-harga') || 0;
                            const q = row.querySelector('.qty-input').value || 0;
                            total += (h * q);
                        });
                        document.getElementById('total-display').innerText = "Total: Rp " + new Intl.NumberFormat('id-ID').format(total);
                    }));
                }
                attachListeners();
            </script>

        <?php elseif($halaman == 'stok'): ?>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-4xl font-pixel text-[#8C6A53] uppercase italic">Gudang Stok 📦</h2>
                <form action="tambah_produk.php" method="POST"><button type="submit" class="bg-[#8C6A53] text-white px-8 py-4 rounded-[2rem] text-[10px] font-black uppercase shadow-[0_6px_0_0_#6F4E37]">+ Tambah</button></form>
            </div>
            <div class="bg-white rounded-[3.5rem] border-4 border-[#8C6A53] overflow-hidden">
                <table class="w-full text-[10px] font-black uppercase text-left">
                    <thead class="bg-[#FAF6F1] border-b-4 border-[#8C6A53] text-[#A9907E] text-center">
                        <tr><th class="p-8 text-left">Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#FAF6F1]">
                        <?php $qs = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
                        while($rs = mysqli_fetch_assoc($qs)): ?>
                        <tr class="text-[#6F4E37] text-center">
                            <td class="p-8 text-left italic"><?= $rs['nama_produk'] ?></td>
                            <td>Rp <?= number_format($rs['harga']) ?></td>
                            <td><?= $rs['stok'] ?> PCS</td>
                            <td class="flex justify-center gap-4 py-8 font-pixel text-xl italic text-blue-400">
                                <form action="edit_produk.php" method="POST"><input type="hidden" name="id_produk" value="<?= $rs['id_produk'] ?>"><button type="submit">[ EDIT ]</button></form>
                                <form method="POST"><input type="hidden" name="page" value="stok"><input type="hidden" name="id_produk" value="<?= $rs['id_produk'] ?>"><button name="hapus_produk" class="text-red-400">[ X ]</button></form>
                            </td>
                        </tr><?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif($halaman == 'pesanan'): ?>
            <h2 class="text-4xl font-pixel text-[#8C6A53] uppercase italic mb-8 text-center">Data Penjualan 🛒</h2>
            <div class="bg-white rounded-[2.5rem] border-4 border-[#8C6A53] overflow-hidden shadow-sm">
                <table class="w-full text-[10px] font-black uppercase text-left">
                    <thead class="bg-[#FAF6F1] border-b-4 border-[#8C6A53] text-[#A9907E] text-center">
                        <tr><th class="p-8 text-left">Pelanggan</th><th>Total</th><th>Status</th><th>Update</th></tr>
                    </thead>
                    <tbody class="divide-y-2 divide-[#FAF6F1]">
                        <?php $qp = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
                        while($rp = mysqli_fetch_assoc($qp)): ?>
                        <tr class="text-[#6F4E37] text-center">
                            <td class="p-8 text-left"><?= $rp['nama_pelanggan'] ?></td>
                            <td class="text-[#8C6A53]">Rp <?= number_format($rp['total_harga']) ?></td>
                            <td class="italic"><?= $rp['status'] ?></td>
                            <td>
                                <form method="POST" class="flex justify-center gap-2">
                                    <input type="hidden" name="page" value="pesanan"><input type="hidden" name="id_pesanan" value="<?= $rp['id_pesanan'] ?>">
                                    <select name="status_baru" class="bg-[#FAF6F1] p-2 border-2 border-[#E9E0D3] rounded-xl text-[9px] font-black italic">
                                        <option value="Proses" <?= $rp['status']=='Proses'?'selected':'' ?>>Proses</option>
                                        <option value="Selesai" <?= $rp['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                                    </select>
                                    <button name="proses_update_status" class="bg-[#8C6A53] text-white px-3 py-2 rounded-xl text-[8px] font-black shadow-[0_3px_0_0_#6F4E37]">OK</button>
                                </form>
                            </td>
                        </tr><?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif($halaman == 'home'): ?>
            <h2 class="text-4xl font-pixel text-[#8C6A53] uppercase italic mb-8">Laporan MLT Bake Shop 📈</h2>
            <div class="grid grid-cols-1 gap-8">
                <div class="bg-white p-10 rounded-[3rem] border-4 border-[#8C6A53] shadow-[0_10px_0_0_#E9E0D3]">
                    <h3 class="font-pixel text-xl text-[#8C6A53] mb-4 uppercase italic">1. Stok Terjual</h3>
                    <canvas id="chartPcs" height="100"></canvas>
                </div>
                <div class="bg-white p-10 rounded-[3rem] border-4 border-[#8C6A53] shadow-[0_10px_0_0_#E9E0D3]">
                    <h3 class="font-pixel text-xl text-[#8C6A53] mb-4 uppercase italic">2. Hasil Penjualan </h3>
                    <canvas id="chartRp" height="100"></canvas>
                </div>
            </div>
            <script>
                const labels = <?= json_encode($hari_labels) ?>;
                new Chart(document.getElementById('chartPcs'), {
                    type: 'bar',
                    data: { labels: labels, datasets: [{ label: 'Roti Laku', data: <?= json_encode($data_pcs) ?>, backgroundColor: '#8C6A53', borderRadius: 10 }] }
                });
                new Chart(document.getElementById('chartRp'), {
                    type: 'line',
                    data: { labels: labels, datasets: [{ label: 'Omzet (Ribuan)', data: <?= json_encode($data_duit) ?>, borderColor: '#6F4E37', tension: 0.4, fill: true, backgroundColor: 'rgba(140,106,83,0.1)' }] }
                });
            </script>
        <?php endif; ?>

    </main>
</body>
</html>