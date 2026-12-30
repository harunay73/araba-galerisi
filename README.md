# Araba Galerisi

Dosya tabanlı bir PHP araba galerisi. Veritabanı gerekmez.

## Çalıştırma
1. Klasörü `C:\xampp\htdocs\araba-galerisi` içine koyun.
2. XAMPP'ta Apache'yi başlatın.
3. `http://localhost/araba-galerisi/` adresini açın. Üye olup giriş yapın.

## Kontrol listesi
- [x] Kayıt: kullanıcı adı temizleme, e-posta ve güçlü şifre denetimi, "kullanıcı adı alınmış" denetimi
- [x] Şifre gücü: `sifre_puani`
- [x] Arama ve üç sıralama; `kabarcik_sirala` ile `usort` karşılaştırması
- [x] Giriş, çıkış, korumalı `araba_ekle.php`, duruma göre menü
- [x] Vitrin `arabalar.json` dosyasından okunur; üyeler `uyeler.json` içinde şifre özetiyle saklanır
- [x] Satış kaydı `satislar.txt` (`tarih;marka;model;fiyat`) ve toplam satış tutarı
- [x] `testler.php`
- [x] Depoda gerçek şifre yok

## Ekran görüntüleri
### Kayıt denemeleri
![Boş form](deneme1.png)
![Hatalı e-posta](deneme2.png)
![Orta şifre](deneme3.png)
![Başarılı kayıt](deneme4.png)

### Testler
![Testler](testler.png)

### İki yeni araba eklendikten sonra arabalar.json
![arabalar.json](json.png)
