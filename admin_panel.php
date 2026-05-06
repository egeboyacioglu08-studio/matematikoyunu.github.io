<?php
session_start();
require_once 'baglanti.php';

// GÜVENLİK KONTROLÜ: Kullanıcı giriş yapmamışsa VEYA yetkisi 1 (Admin) değilse engelle
if (!isset($_SESSION['uye_id']) || $_SESSION['yetki'] != 1) {
    // İzinsiz erişim denemesinde giriş sayfasına yönlendir
    header("Location: giris.php"); 
    exit;
}

// Admin paneli için örnek bir sorgu: Sistemdeki tüm üyeleri çekelim
$uyeler_sorgu = $db->query("SELECT id, kullanici_adi, kayit_tarihi, yetki FROM uyeler ORDER BY id DESC");
$tum_uyeler = $uyeler_sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <!-- Mevcut stil dosyasını veya admin için ayrı bir stil dosyasını bağlayabilirsiniz -->
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .admin-container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .btn-cikis { background: #e53e3e; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; border: none; cursor: pointer;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #667eea; color: white; }
        .badge-admin { background: #d69e2e; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;}
        .badge-uye { background: #48bb78; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;}
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="header">
            <h2>⚙️ Yönetici Paneli</h2>
            <div>
                <span>Hoş geldin, <strong><?= htmlspecialchars($_SESSION['kullanici_adi']) ?></strong></span>
                <a href="cikis.php" class="btn-cikis" style="margin-left: 15px;">Çıkış Yap</a>
            </div>
        </div>

        <h3>Sistemdeki Üyeler</h3>
        <p>Aşağıda sisteme kayıtlı tüm kullanıcıların listesini görmektesiniz.</p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kullanıcı Adı</th>
                    <th>Yetki</th>
                    <th>Kayıt Tarihi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tum_uyeler as $kisi): ?>
                <tr>
                    <td><?= $kisi['id'] ?></td>
                    <td><?= htmlspecialchars($kisi['kullanici_adi']) ?></td>
                    <td>
                        <!-- Kullanıcının yetkisine göre etiket göster -->
                        <?php if($kisi['yetki'] == 1): ?>
                            <span class="badge-admin">Admin</span>
                        <?php else: ?>
                            <span class="badge-uye">Kullanıcı</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d.m.Y H:i', strtotime($kisi['kayit_tarihi'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>