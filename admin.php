<?php
session_start();
// Pastikan pengecekan tipe sesuai dengan database kamu ('1' atau 'admin')
if (!isset($_SESSION['ses_tipe']) || $_SESSION['ses_tipe'] != '1') {
    header("location:login.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome Admin ✨</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=VT323&family=Quicksand:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
    
        .font-pixel { font-family: 'VT323', monospace; }
        .font-main { font-family: 'Quicksand', sans-serif; }
        
        /* Animasi melayang biar kayak item di game */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
        
        body { 
            background-color: #f1f5f9;
            /* Pattern kotak-kotak kecil biar vibes pixel */
            background-image: radial-gradient(#8C6A53 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            background-opacity: 0.1;
        }
    </style>
</head>
<body class="flex items-center justify-center h-screen text-center font-main">
    
    <div class="bg-white p-12 rounded-[3rem] shadow-[0_20px_0_0_rgba(140,106,83,0.1)] border-4 border-[#8C6A53] w-[450px] relative overflow-hidden">
        
        <div class="absolute -top-6 -left-6 text-[120px] opacity-5 pointer-events-none italic rotate-12">🥐</div>
        
        <div class="text-8xl mb-4 animate-float">🍞</div>
        
        <h2 class="text-5xl font-pixel text-[#8C6A53] mb-1 tracking-tight uppercase">
            Selamat Datang!
        </h2>
        
        <p class="text-[#A9907E] font-bold text-[10px] uppercase tracking-[0.3em] mb-10">
            — Senang melihatmu kembali di sistem pendataan digital—
        </p>
                    
        <div class="flex gap-4 justify-center mb-8">
            <div class="bg-[#FAF6F1] px-5 py-3 rounded-xl border-2 border-[#E9E0D3] min-w-[100px]">
                <p class="text-[9px] font-black text-[#A9907E] uppercase tracking-widest">Sistem</p>
                <p class="text-[#8C6A53] font-pixel text-xl uppercase tracking-tighter">ONLINE</p>
            </div>

            <div class="bg-[#FAF6F1] px-5 py-3 rounded-xl border-2 border-[#E9E0D3] min-w-[100px]">
                <p class="text-[9px] font-black text-[#A9907E] uppercase tracking-widest">Waktu</p>
                <p class="text-[#8C6A53] font-pixel text-xl uppercase tracking-tighter"><?= date('H:i') ?></p>
            </div>
        </div>  

        <div class="flex flex-col gap-4">
            <a href="dashboard.php" class="bg-[#8C6A53] text-white py-5 rounded-2xl font-black hover:bg-[#6F4E37] hover:scale-105 active:scale-95 transition-all shadow-[0_6px_0_0_#6F4E37] tracking-widest uppercase text-xs">
                LANJUTKAN 🥨
            </a>

        </div>
        
        <div class="mt-10 pt-6 border-t border-dashed border-[#E9E0D3]">
            <p class="text-[10px] font-pixel text-slate-400 uppercase tracking-widest">
                MLT BAKE SHOP v.2026
            </p>
        </div>
    </div>

</body>
</html>