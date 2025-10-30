<?php


require 'db.php'; 

// Formdan gelen veriyi al ve temizle
$kullanici_adi = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '';
$sifre = isset($_POST['password']) ? $_POST['password'] : '';

// Eğer kullanıcı adı veya şifre boşsa, hatayı engelle
if (empty($kullanici_adi) || empty($sifre)) {
    $hata_mesaji = "Kullanıcı adı veya şifre boş olamaz!";
    goto hata_ekrani; // Hata ekranına atla
}

// SQL Injection'dan korunmak için Prepared Statement kullan
$stmt = $pdo->prepare("SELECT kullanici_adi, sifre_hash, takim_adi, siralama_puani FROM kullanicilar WHERE kullanici_adi = ?");
$stmt->execute([$kullanici_adi]);
$kullanici_veri = $stmt->fetch();

// Giriş kontrolü: Başarılıysa anasayfaya yönlendir
if ($kullanici_veri && password_verify($sifre, $kullanici_veri['sifre_hash'])) {
    
    // BAŞARILI GİRİŞ KISMI 
    session_start();
    session_regenerate_id(true);
    $_SESSION['username'] = $kullanici_veri['kullanici_adi'];
    $_SESSION['takim_adi'] = $kullanici_veri['takim_adi']; 
    $_SESSION['siralama'] = $kullanici_veri['siralama_puani']; 
    $_SESSION['login_time'] = time();
    
    header("Location: anasayfa.php");
    exit();
    
} else {
    // Hatalı giriş durumunda mesajı ayarla
    $hata_mesaji = "Hatalı kullanıcı adı veya şifre! Lütfen tekrar deneyin.";
    goto hata_ekrani;
}


// ==========================================================
// HATA EKRANI HTML ÇIKTISI (Tema Uyumu Sağlandı)
// ==========================================================
hata_ekrani:
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Giriş Hatası</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Roboto:wght@400&display=swap" rel="stylesheet">
    <style>
        /* Anasayfa ile aynı renk değişkenleri */
        :root {
            --ana-renk: #ffaa00; /* Turuncu/Sarı Kontrast Rengi */
            --arka-plan-koyu: #121212;
            --arka-plan-açık: #1e1e1e;
            --yazi-renk: #f0f0f0;
        }

        body {
            background-color: var(--arka-plan-koyu);
            font-family: 'Roboto', sans-serif;
            color: var(--yazi-renk);
            text-align: center;
            padding-top: 150px;
        }

        .error-box {
            /* Koyu arka plan ve kırmızı vurgu */
            background-color: var(--arka-plan-açık); 
            border: 2px solid red; /* Hata olduğu için belirgin kırmızı çerçeve */
            padding: 40px;
            width: 500px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.4); /* Kırmızı glow efekti */
        }

        h1 {
            /* Anasayfadaki gibi Orbitron fontu */
            font-family: 'Orbitron', sans-serif;
            color: red; /* Başlık rengi hata olduğu için kırmızı kalmalı */
            font-size: 2.2em;
            margin-bottom: 20px;
            border-bottom: 1px solid #333;
            padding-bottom: 15px;
        }

        p {
            font-family: 'Roboto', sans-serif;
            font-size: 1.1em;
            color: var(--yazi-renk);
            margin-bottom: 30px;
        }

        /* Anasayfadaki Çıkış butonuyla aynı stil */
        .back-link {
            display: inline-block;
            background-color: var(--ana-renk);
            color: var(--arka-plan-koyu);
            font-family: 'Orbitron', sans-serif; /* Buton metni Orbitron */
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .back-link:hover {
            background-color: #ffc44d;
        }
    </style>
</head>
<body>

    <div class="error-box">
        <h1>GİRİŞ BAŞARISIZ</h1>
        <p><?php echo htmlspecialchars($hata_mesaji); ?></p>
        <a href='index.html' class="back-link">GİRİŞ SAYFASINA DÖN</a>
    </div>

</body>
</html>
<?php exit(); ?>