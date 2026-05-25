<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Navbar Logout</title>

<!-- Font Awesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

/* BODY */
body{
    margin:0;
    padding:20px;
    background:#efebe7;
    font-family:Arial, sans-serif;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#f8f8f8;
    padding:30px;
    border-radius:40px;
    box-shadow:0 6px 0 #8d654b;
}

/* LOGO */
.logo{
    font-size:30px;
    font-weight:bold;
    color:#9b6b4b;
    font-style:italic;
}

/* MENU KANAN */
.menu-kanan{
    display:flex;
    gap:15px;
    align-items:center;
}

/* CART */
.cart-btn{
    background:#9b6b4b;
    color:white;
    padding:15px 25px;
    border-radius:20px;
    text-decoration:none;
    font-size:22px;
}

/* LOGOUT */
.logout-btn{
    background:#ff4d4d;
    color:white;
    padding:15px 25px;
    border-radius:20px;
    text-decoration:none;
    font-size:18px;
    font-weight:bold;
    transition:0.3s;
}

.logout-btn:hover{
    background:#e60000;
}

/* POPUP */
.popup{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.popup-content{
    background:white;
    padding:40px;
    border-radius:25px;
    width:350px;
    text-align:center;
}

.popup-content h2{
    margin-bottom:25px;
}

/* BUTTON */
.popup-button{
    display:flex;
    justify-content:center;
    gap:20px;
}

.ya-btn{
    background:#ff4d4d;
    color:white;
    padding:12px 25px;
    border-radius:12px;
    text-decoration:none;
}

.tidak-btn{
    background:gray;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:12px;
    cursor:pointer;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <!-- LOGO -->
    <div class="logo">
        MLT BAKE SHOP 🥐
    </div>

    <!-- MENU -->
    <div class="menu-kanan">

        <!-- CART -->
        <a href="#" class="cart-btn">
            <i class="fa-solid fa-cart-shopping"></i> (0)
        </a>

        <!-- LOGOUT -->
        <a href="#"
           onclick="bukaPopup()"
           class="logout-btn">

           <i class="fa-solid fa-right-from-bracket"></i>
           Logout

        </a>

    </div>

</div>

<!-- POPUP LOGOUT -->
<div id="popupLogout" class="popup">

    <div class="popup-content">

        <h2>
            Apakah Anda yakin ingin keluar?
        </h2>

        <div class="popup-button">

            <!-- YA -->
            <a href="logout.php" class="ya-btn">
                Ya
            </a>

            <!-- TIDAK -->
            <button onclick="tutupPopup()" class="tidak-btn">
                Tidak
            </button>

        </div>

    </div>

</div>

<script>

function bukaPopup(){
    document.getElementById("popupLogout").style.display = "flex";
}

function tutupPopup(){
    document.getElementById("popupLogout").style.display = "none";
}

</script>

</body>
</html>