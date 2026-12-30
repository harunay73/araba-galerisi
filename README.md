# Araba Galerisi: Kayıt Formu (Hafta 10)

## Özellikler
- Kullanıcı adı temizleme (yalnızca harf, rakam ve _)
- E-posta ve güçlü şifre denetimi
- Başarılı kayıtta maskeli e-postayla karşılama
- `sifre_puani($s)`: 0-5 puan; 0-2 Zayıf, 3-4 Orta, 5 Güçlü

## Çalıştırma
1. Klasörü `C:\xampp\htdocs\Araba-Galerisi` içine koyun.
2. XAMPP'ta Apache'yi başlatın.
3. `http://localhost/Araba-Galerisi/kayit.php` adresini açın.

## Denemeler

### 1. Boş form
![Boş form](deneme1.png)

### 2. Hatalı e-posta ve zayıf şifre
![Hatalı e-posta](deneme2.png)

### 3. Orta şifre
![Orta şifre](deneme3.png)

### 4. Başarılı kayıt
![Başarılı kayıt](deneme4.png)

## Hafta 11: Arama ve sıralama
- Vitrinde marka, model ve açıklamada arama
- Sıralama: fiyat artan, fiyat azalan, yıl (yeniden eskiye)
- Fiyat sıralaması `kabarcik_sirala` ile yapılır ve `usort` sonucuyla karşılaştırılır
- Kayıt formunda "kullanıcı adı alınmış" denetimi
