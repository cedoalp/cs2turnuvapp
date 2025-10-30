# 🎮 CS2 Turnuva Yönetim Paneli (PHP/MySQL MVP)

Bu proje, Counter-Strike 2 turnuvaları için geliştirilmiş kişiselleştirilmiş bir yönetim paneli (Minimum Uygulanabilir Ürün - MVP) örneğidir. Proje, farklı takım yöneticilerinin (Alp ve Elif) sadece kendi takımlarıyla ilgili maçları görebilmesini sağlamak üzere tasarlanmıştır.

Bu proje, bir PHP/Full-Stack geliştirici adayı olarak temel Back-End yeteneklerimi sergilemektedir.

## 🛠️ Kullanılan Teknolojiler

* **Back-End:** PHP (Native)
* **Veritabanı:** MySQL / MariaDB (PDO ile güvenli bağlantı)
* **Front-End:** HTML5, Modern CSS (Tema uyumu)
* **Güvenlik:** Şifreler için `password_hash()` kullanımı ve PDO ile SQL Injection önlemleri.

## ✨ Temel Özellikler

* **Güvenli Giriş/Çıkış Sistemi:** Kullanıcı adı ve şifre ile oturum yönetimi.
* **Kişiselleştirilmiş Veri:** Giriş yapan kullanıcıya (takım yöneticisine) özel maç takvimi listeleme.
* **Veritabanı CRUD Temelleri:** (Gelecekte Ekleme/Silme/Güncelleme özellikleri için hazır yapı)
* **Tema Uyumu:** CS2 temasına uygun koyu arayüz ve font kullanımı.

## 🚀 Kurulum ve Çalıştırma

Projeyi yerel sunucunuzda çalıştırmak için aşağıdaki adımları takip edin:

### Gereksinimler

* XAMPP veya WAMP (PHP 7.4+ ve MySQL)
* phpMyAdmin erişimi

### Adımlar

1.  **Klasörü Yerleştirme:** `cs2_app` klasörünü XAMPP'in `htdocs` dizinine kopyalayın.
2.  **XAMPP'i Başlatma:** Apache ve MySQL servislerini başlatın.
3.  **Veritabanı Oluşturma:** phpMyAdmin'e girin (`http://localhost/phpmyadmin/`) ve **`cs2_db_final`** adında yeni bir veritabanı oluşturun.
4.  **Tabloları İçe Aktarma:** Projenin kök klasöründe bulunan SQL dosyasını (Varsa: `turnuva.sql` veya `cs2_db_final.sql`) bu veritabanına içe aktarın. *(Eğer SQL dosyanız yoksa, tabloları `kullanicilar` ve `maclar` adıyla manuel oluşturmanız gerekir.)*

### 🔒 Giriş Bilgileri (Test)

Giriş yaparak farklı kullanıcıların deneyimlerini test edebilirsiniz:

| Rol | Kullanıcı Adı | Şifre | Takım |
| :--- | :--- | :--- | :--- |
| Takım Yöneticisi | `alp` | `12345` | Alpha Team |
| Takım Yöneticisi | `elif` | `54321` | Elif Pro |

---
**Önemli Güvenlik Notu:** Bu proje için hassas bağlantı bilgilerinin (`db.php`) açığa çıkmaması için **.gitignore** dosyası kullanılmıştır.