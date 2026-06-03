<?php
session_start();
include '../BackEnd/config/koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['id_user'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// AMBIL DATA USER
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($query);

// FOTO DEFAULT
$foto = !empty($user['foto_profil'])
    ? $user['foto_profil']
    : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profil Pembeli</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

:root{
    --orange:#6F4E37;
    --orange-dark:#5C3D2E;

    --bg:#FDFBF7;
    --white:#ffffff;

    --text:#3B2A22;
    --gray:#8A7A70;

    --border:#E6DDD4;

    --shadow:0 10px 30px rgba(111, 78, 55, 0.12);

    --radius:24px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(180deg,#fff7f3 0%,#f5f7fb 100%);
    min-height:100vh;
    padding:30px 20px;
    color:var(--text);
}

.container{
    max-width:520px;
    margin:auto;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-bottom:18px;
    text-decoration:none;
    color:var(--text);
    font-weight:600;
    background:white;
    padding:12px 18px;
    border-radius:16px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    transition:0.2s;
}

.back-btn:hover{
    transform:translateY(-2px);
}

.profile-card{
    background:var(--white);
    border-radius:32px;
    overflow:hidden;
    box-shadow:var(--shadow);
    border:1px solid rgba(255,255,255,0.4);
}

.profile-header{
    background:linear-gradient(135deg,var(--orange),var(--orange-dark));
    padding:45px 30px 90px;
    position:relative;
    text-align:center;
}

.profile-header h2{
    color:white;
    font-size:28px;
    font-weight:800;
    margin-top:18px;
}

.profile-header p{
    color:rgba(255,255,255,0.85);
    margin-top:6px;
    font-size:14px;
}

.profile-image-wrapper{
    position:absolute;
    left:50%;
    top:20px;
    transform:translateX(-50%);
    top: 10px;
}

.profile-image{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:6px solid white;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    background:white;
}

.profile-content{
    padding:85px 24px 24px;
}

.info-card{
    background:#fafafa;
    border:1px solid var(--border);
    border-radius:20px;
    padding:18px;
    margin-bottom:18px;
    transition:0.2s ease;
}

.info-card:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,0.05);
}

.info-label{
    font-size:13px;
    color:var(--gray);
    margin-bottom:8px;
    font-weight:600;
}

.info-value{
    font-size:17px;
    font-weight:700;
    color:var(--text);
}

.action-btn{
    width:100%;
    height:56px;
    border:none;
    border-radius:18px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.25s ease;
    margin-top:14px;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.order-btn{
    background:linear-gradient(135deg,var(--orange),var(--orange-dark));
    color:white;
    box-shadow:0 10px 20px rgba(255,107,53,0.25);
}

.order-btn:hover{
    transform:translateY(-3px);
}

/* Ubah Password Button */
.password-btn{
    background:linear-gradient(135deg,#4B5563,#374151);
    color:white;
    box-shadow:0 10px 20px rgba(75,85,99,0.25);
}

.password-btn:hover{
    transform:translateY(-3px);
}

.logout-btn{
    background:#fff1f2;
    color:#dc2626;
}

.logout-btn:hover{
    background:#ffe4e6;
}

@media(max-width:1900px){

    body{
        padding:15px;
    }

    .profile-header{
        padding:40px 20px 90px;
    }

    .profile-content{
        padding:80px 18px 20px;
    }

    .profile-header h2{
        font-size:24px;
    }

    /* Tambahan CSS */
    .profile-image-wrapper{
        position:relative;
        left:50%;
        transform:translateX(-50%);
        bottom:-60px;
        width:140px;
        height:140px;
    }

    .upload-btn{
        position:absolute;
        bottom:0;
        right:0;
        width:38px;
        height:38px;
        border-radius:50%;
        background:var(--orange);
        color:white;
        display:flex;
        align-items:center;
        justify-content:center;
        cursor:pointer;
        font-size:18px;
        border:3px solid white;
        transition:0.2s;
    }

    .upload-btn:hover{
        transform:scale(1.08);
    }

    .upload-btn input{
        display:none;
    }
}


</style>
</head>

<body>

<div class="container">

    <a href="../Dashboard/DashboardPembeli.php" class="back-btn">
        ← Kembali
    </a>

    <div class="profile-card">

        <div class="profile-header">

                <div class="profile-image-wrapper">
                    <img src="../foto/profil.jpeg" class="profile-image">
                    
                </div>
            <h2><?= htmlspecialchars($user['username']); ?></h2>

            <p>Akun Pembeli Kantin-Kita</p>

        </div>

        <div class="profile-content">

            <div class="info-card">

                <div class="info-label">
                    Username
                </div>

                <div class="info-value">
                    <?= htmlspecialchars($user['username']); ?>
                </div>

            </div>

            <!-- Password disembunyikan dengan ******** -->
            <div class="info-card">

                <div class="info-label">
                    Password
                </div>

                <div class="info-value" style="font-size:22px; letter-spacing:4px;">
                    <?php 
                    // Tampilkan password sebagai asterisks
                    $password_length = strlen($user['password']);
                    // Tapi kalau password di-hash (60 karakter), tampilkan 8 asterisk
                    if(strlen($user['password']) >= 60) {
                        echo '••••••••';
                    } else {
                        echo str_repeat('•', 8);
                    }
                    ?>
                </div>

            </div>

            <a href="../Checkout/pesanan.php" class="action-btn order-btn">
                📦 Lihat Pesanan Anda
            </a>

            <!-- Tombol Ubah Password Baru -->
            <a href="ubah_password.php" class="action-btn password-btn">
                🔐 Ubah Password
            </a>

           <button class="action-btn logout-btn" onclick="handleLogout()">
    Logout
</button>

<script>
function handleLogout() {
    if(confirm('Yakin ingin logout?')) {
        window.location.href = '../Login/logout.php';
    }
}
</script>

</body>
</html>