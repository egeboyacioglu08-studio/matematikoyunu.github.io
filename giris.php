<?php
session_start();
require_once 'baglanti.php';
$mesaj = "";

// Zaten giriş yapmışsa yetkisine göre ilgili sayfaya yönlendir
if (isset($_SESSION['uye_id'])) {
    if ($_SESSION['yetki'] == 1) {
        header("Location: admin_panel.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    if (!empty($kullanici_adi) && !empty($sifre)) {
        // Kullanıcıyı veritabanında ara
        $sorgu = $db->prepare("SELECT * FROM uyeler WHERE kullanici_adi = ?");
        $sorgu->execute([$kullanici_adi]);
        $uye = $sorgu->fetch(PDO::FETCH_ASSOC);

        // Kullanıcı bulunduysa ve şifresi doğruysa
        if ($uye && password_verify($sifre, $uye['sifre'])) {
            
            // Kullanıcı bilgilerini oturuma (session) kaydet
            $_SESSION['uye_id'] = $uye['id'];
            $_SESSION['kullanici_adi'] = $uye['kullanici_adi'];
            $_SESSION['yetki'] = $uye['yetki']; // Kullanıcının yetkisini kaydet

            // Yetkiye göre yönlendirme yap
            if ($uye['yetki'] == 1) {
                // Admin ise admin paneline git
                header("Location: admin_panel.php");
            } else {
                // Normal kullanıcı ise ana sayfaya (oyunlara) git
                header("Location: index.php");
            }
            exit;
        } else {
            $mesaj = "<div class='alert alert-error'>Kullanıcı adı veya şifre hatalı!</div>";
        }
    } else {
        $mesaj = "<div class='alert alert-error'>Lütfen tüm alanları doldurun!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Giriş Yap</h2>
        <?= $mesaj ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="kullanici_adi" required>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" name="sifre" required>
            </div>
            <button type="submit" class="btn">Giriş Yap</button>
        </form>
        <div class="linkler">
            Hesabın yok mu? <a href="kayit.php">Kayıt Ol</a>
        </div>
    </div>
</body>
</html>