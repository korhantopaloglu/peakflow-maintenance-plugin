# Peakflow Maintenance

Tek sayfalik, hizli bir `Coming Soon / Maintenance` eklentisi.

## Admin Settings Alanlari

- `Enable Parking Page`: Sayfayi aktif/pasif yapar.
- `Mode`: `Coming Soon` veya `Maintenance`.
- `Browser/Page Title`: Tarayici sekme basligi.
- `Main Heading`: Ana H1.
- `Description`: Aciklama metni.
- `Button Text` + `Button URL`: Opsiyonel CTA butonu.
- `Logo URL`: Opsiyonel logo.
- `Background Color`: Arka plan rengi.
- `Text Color`: Yazi rengi.
- `Accent Color`: Vurgu ve buton rengi.
- `Custom CSS`: Tek sayfaya ozel stil override alani.
- `Noindex / Nofollow`: Arama motorlari icin robot etiketi.

## Davranis

- Ziyaretcilere tek sayfa gosterir.
- `Maintenance` modunda HTTP `503`, `Coming Soon` modunda `200` doner.
- Admin kullanicilar (manage_options) ve WP admin/REST/AJAX/cron istekleri bypass edilir.
