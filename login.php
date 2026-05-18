<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MLT BAKE SHOP 🍞</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=VT323&family=Quicksand:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        .font-pixel { font-family: 'VT323', monospace; }
        .font-main { font-family: 'Quicksand', sans-serif; }

        body { 
            background-color: #FAF6F1;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid #E9E0D3;
        }
    </style>
</head>
<body class="font-main flex items-center justify-center min-h-screen p-6">

    <div class="max-w-sm w-full glass-card rounded-[3.5rem] shadow-2xl overflow-hidden relative">
        
        <div class="absolute top-4 right-6 text-2xl opacity-20">🥐</div>
        <div class="absolute bottom-4 left-6 text-2xl opacity-20">🥨</div>

        <div class="bg-[#8C6A53] p-12 text-center shadow-inner">
            <div class="text-7xl mb-4 drop-shadow-md animate-bounce">🍞</div>
            <h1 class="text-white font-pixel text-4xl tracking-widest uppercase">MLT BAKE SHOP</h1>
            <p class="text-[#FAF6F1] text-[10px] font-bold uppercase tracking-[0.3em] mt-2 opacity-90">Fresh From The Oven</p>
        </div>

        <div class="p-10">
            <form method="POST">
                <div class="mb-5">
                    <label class="text-[10px] font-bold text-[#A9907E] uppercase tracking-widest ml-1">Username </label>
                    <input type="text" name="username" required 
                           class="w-full mt-2 p-4 bg-[#FAF6F1]/50 rounded-2xl border border-[#E9E0D3] outline-none text-[#6F4E37] focus:border-[#8C6A53] transition text-sm font-bold placeholder:opacity-50" 
                           placeholder="Masukkan nama...">
                </div>

                <div class="mb-8">
                    <label class="text-[10px] font-bold text-[#A9907E] uppercase tracking-widest ml-1">Password</label>
                    <input type="password" name="password" required 
                           class="w-full mt-2 p-4 bg-[#FAF6F1]/50 rounded-2xl border border-[#E9E0D3] outline-none text-[#6F4E37] focus:border-[#8C6A53] transition text-sm font-bold placeholder:opacity-50" 
                           placeholder="••••••••">
                </div>

                <button type="submit" name="login" 
                        class="w-full bg-[#8C6A53] hover:bg-[#6F4E37] text-white p-5 rounded-2xl font-800 text-sm shadow-lg transition transform hover:scale-[1.02] active:scale-95 uppercase tracking-widest">
                    Buka Toko ✨
                </button>
            </form>
            
            <p class="text-center mt-8 text-[9px] text-[#A9907E] font-bold uppercase tracking-widest italic opacity-60">
                &copy; 2026 LMNT Team
            </p>
        </div>

    </div>

</body>
</html>


<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = md5(mysqli_real_escape_string($koneksi, $_POST['password']));

    $query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['ses_tipe'] = $data['tipe'];
        $_SESSION['nama_user'] = $data['username'];

        if($_SESSION['ses_tipe']==1){
            header('location:admin.php');
        } else if($_SESSION['ses_tipe']==2){
            header('location:pesan_roti.php');
        }
        exit;
    } else {
        echo "<script>alert('Aduh! Username atau Password salah, nih.');</script>";
    }
}
?>
