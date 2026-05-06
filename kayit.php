<?php
require_once 'baglanti.php';
$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = trim($_POST['kullanici_adi']);
    $sifre = trim($_POST['sifre']);

    if (!empty($kullanici_adi) && !empty($sifre)) {
        // Şifreyi güvenlik için hashliyoruz
        $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

        try {
            $sorgu = $db->prepare("INSERT INTO uyeler (kullanici_adi, sifre) VALUES (?, ?)");
            $sorgu->execute([$kullanici_adi, $sifre_hash]);
            $mesaj = "<div class='alert alert-success'>Kayıt başarılı! Giriş yapabilirsiniz.</div>";
        } catch (PDOException $e) {
            $mesaj = "<div class='alert alert-error'>Bu kullanıcı adı zaten alınmış!</div>";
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
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Kayıt Ol</h2>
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
            <button type="submit" class="btn">Hesap Oluştur</button>
        </form>
        <div class="linkler">
            Zaten hesabın var mı? <a href="giris.php">Giriş Yap</a>
        </div>
    </div>
</body>
</html>