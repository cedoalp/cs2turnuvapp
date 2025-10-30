<?php


session_start();
require 'db.php'; 

// GÜVENLİK KONTROLÜ
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}

// Oturumdan temel verileri çek (Hata verebilecek tüm değişkenler kontrol ediliyor)
$isim = htmlspecialchars($_SESSION['username'] ?? 'Kullanıcı');
$takim = htmlspecialchars($_SESSION['takim_adi'] ?? 'Bilinmiyor');
$siralama = htmlspecialchars($_SESSION['siralama'] ?? '-');


// MAÇ ÇEKME KODU (try-catch bloğu ile hatalar yakalanıyor)
$kullanici_maclari = []; // Hata durumunda boş liste döner

try {
    $stmt = $pdo->prepare("
        SELECT tarih, saat, takim_1_adi, takim_2_adi, harita
        FROM maclar
        WHERE takim_1_adi = ? OR takim_2_adi = ?
        ORDER BY tarih ASC
    ");
    $stmt->execute([$takim, $takim]);
    $kullanici_maclari = $stmt->fetchAll();
} catch (\PDOException $e) {
    // Veritabanı sorgusunda hata olursa burada yakalarız
    $db_hata_mesaji = "Maç verisi çekilirken hata oluştu: " . $e->getMessage();
}


?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $isim; ?> | CS2 Yönetim Paneli</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;400&display=swap" rel="stylesheet">

<style>
/* CSS: Tamamen CS2 Temasına Uygun, Karanlık ve Kontrastlı Tasarım */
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
    padding: 0;
    margin: 0;
    min-height: 100vh;
}

.header-area {
    background-color: var(--arka-plan-açık);
    padding: 30px 0;
    border-bottom: 3px solid var(--ana-renk);
    margin-bottom: 40px;
}

h1 {
    font-family: 'Orbitron', sans-serif;
    color: var(--ana-renk);
    margin: 0 0 10px 0;
    font-size: 2.5em;
}

.user-info-bar {
    font-size: 1.1em;
    color: #cccccc;
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 10px;
}

.user-info-bar strong {
    color: var(--ana-renk);
    font-weight: 700;
}

.match-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

h2 {
    font-family: 'Orbitron', sans-serif;
    color: var(--yazi-renk);
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: separate; 
    border-spacing: 0 10px;
    text-align: left;
}

th, td {
    padding: 15px;
    text-transform: uppercase;
}

thead th {
    background-color: var(--arka-alan-koyu);
    color: var(--ana-renk);
    font-size: 0.9em;
    border-bottom: 1px solid var(--ana-renk);
}

tbody tr {
    background-color: var(--arka-plan-açık);
    transition: background-color 0.3s;
}

tbody tr:hover {
    background-color: #333333;
}

.logout-btn {
    display: inline-block;
    background-color: var(--ana-renk);
    color: var(--arka-plan-koyu);
    font-family: 'Orbitron', sans-serif;
    padding: 10px 25px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 1.1em;
    margin-top: 40px;
    transition: background-color 0.3s;
}

.logout-btn:hover {
    background-color: #ffc44d;
}

.no-match {
    padding: 20px;
    background-color: #333;
    color: #ccc;
    border-radius: 5px;
    text-align: center;
}
.error-box {
    color: red; 
    background-color: #330000; 
    padding: 15px; 
    margin: 20px auto; 
    border: 1px solid red;
}
</style>
</head>
<body>

    <div class="header-area">
        <h1>CS2 TURNUVASI YÖNETİM PANELİ</h1>
        <h2>HOŞ GELDİN, <?php echo $isim; ?>!</h2>
        <div class="user-info-bar">
            <span>TAKIM: <strong><?php echo $takim; ?></strong></span>
            <span>SIRALAMA: <strong>#<?php echo $siralama; ?></strong></span>
        </div>
    </div>
    
    <?php if (isset($db_hata_mesaji)): ?>
        <div class="error-box"><?php echo $db_hata_mesaji; ?></div>
    <?php endif; ?>

    <div class="match-container">
        <h2>SANA ÖZEL MAÇ TAKVİMİ</h2>
        
        <?php if (count($kullanici_maclari) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Saat</th>
                        <th>Maç</th>
                        <th>Harita</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kullanici_maclari as $mac): ?>
                    <tr>
                        <td><?php echo date("d M Y", strtotime($mac['tarih'])); ?></td>
                        <td><?php echo substr($mac['saat'], 0, 5); ?></td>
                        <td>
                            <?php 
                                $t1 = htmlspecialchars($mac['takim_1_adi']);
                                $t2 = htmlspecialchars($mac['takim_2_adi']);
                                
                                if ($t1 === $takim) {
                                    echo "<strong style='color: var(--ana-renk);'>$t1</strong> vs. $t2";
                                } else {
                                    echo "$t1 vs. <strong style='color: var(--ana-renk);'>$t2</strong>";
                                }
                            ?>
                        </td>
                        <td><?php echo $mac['harita']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-match">
                <p>Size özel kayıtlı bir maç bulunmamaktadır. Hazırlanın, sıranız yakında gelebilir!</p>
            </div>
        <?php endif; ?>
    </div>

    <a href="logout.php" class="logout-btn">ÇIKIŞ YAP</a>
</body>
</html>