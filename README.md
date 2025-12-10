# Udemy/Uber Demo (PHP + JS)

Kullanıcı rol yönetimi, kurs satın alma + ödeme simülasyonu, eğitmen-öğrenci eşleştirme.

# Kullanılan Teknolojiler

PHP: Hafif ve hızlı olduğu için bu dili tercih ettim. Basit API geliştirmelerinde rahat kullanılabilir.

Javascprit: Ekranların daha dinamik bir şekilde oluşturulması için

Fetch API: Frontend - Backend arası JSON tabanlı verilerde hızlı kullanım

# Ödeme Akışının Mantığı

Kullanıcı, “Satın Al” butonuna tıklar.

JS arayüzü kullanıcıya kart bilgisi formu gösterir (gerçek doğrulama yoktur).

Kullanıcı “Ödemeyi Tamamla”’ya bastığında:

POST /api/payment.php → satın alma kaydı oluşturur.

Dönen purchase_id ile hemen ardından:

POST /api/pay.php → ödeme işlemini simüle eder.

Ödeme başarılı ise:

purchases.status = 'paid' olarak güncellenir.

Frontend “✔ Ödeme başarılı” mesajı gösterir.

# Eşleştirme Mantığı

Sistem üç temel tablo üzerine kuruludur:

users: Kullanıcı bilgilerini tutar.

courses: Alınabilecek kursların listesi.

purchases: Her satır bir satın alma işlemidir:

user_id → satın alan kullanıcı

course_id → satın alınan kurs

Her kullanıcı + kurs çifti UNIQUE yapılmıştır, böylece:

Aynı kullanıcı aynı kursu ikinci kez satın alamaz.

Frontend tarafında da:

/api/my-purchases.php kullanıcının aldığı kursları listeler

Arayüzde bu kursların karşısında “Alındı” + pasif buton görünür

Bu sayede backend ve frontend birlikte tekrarlı alımları tamamen engeller.

# Sistemin Gelecekte Nasıl Ölçeklenebileceği

1- Gerçek bir ödeme entegrasyonu eklenebilir.
2- Her kullanıcı rolüne göre index sayfası ayarlanabilir.
3- Kullanıcılara birden fazla rol tanımlaması
4- Ödeme işlemlerine göre mail gönderimi, fatura oluşturma işlemleri
5- Session olayı düzenlemesi
6- Kursların detaylandırılması ve yorum ekleme özelliği
7- Eğitmene mesaj gönderme
