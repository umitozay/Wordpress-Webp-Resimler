# WebP Küçük Kopyalar (WordPress)

WordPress'e yüklenen **PNG** ve **JPG/JPEG** görsellerin küçük kopyalarını (küçük resim, orta boy, büyük boy, WooCommerce ürün görselleri vb.) otomatik olarak **WebP** biçiminde üretir.

Yüklenen orijinal dosya **kendi uzantısında kalır**. Değişen yalnızca WordPress'in arka planda ürettiği küçük kopyalardır. Böylece sayfalar daha hızlı yüklenir ve PageSpeed skorları (özellikle LCP) iyileşir.

## Nasıl çalışır?

`somunlu.png` yüklendiğinde:

| Dosya | Uzantı |
|---|---|
| `somunlu.png` (orijinal) | PNG kalır |
| `somunlu-150x150` | WebP |
| `somunlu-300x300` | WebP |
| `somunlu-1024x1024` | WebP |

| Yüklenen biçim | Orijinal | Küçük kopyalar |
|---|---|---|
| JPG / JPEG | Aynen kalır | WebP |
| PNG | Aynen kalır | WebP (şeffaflık korunur) |
| GIF | Aynen kalır | GIF (animasyon bozulmasın diye dokunulmaz) |
| WebP | Aynen kalır | WebP |

> 2560 pikselden büyük görsellerde WordPress'in kendi ürettiği `-scaled` kopya da WebP olur. Orijinal dosya yine sunucuda durur.

## Kurulum

İki yöntemden birini seçin. **İkisini birden kullanmayın.**

### Yöntem 1: Tema `functions.php` dosyasına ekleme

Aşağıdaki kodu kullandığınız temanın `functions.php` dosyasının en sonuna yapıştırın:

```php
add_filter( 'image_editor_output_format', function ( $formats ) {
	$formats['image/png']  = 'image/webp';
	$formats['image/jpeg'] = 'image/webp';
	return $formats;
} );
```

> Tema değiştirildiğinde veya güncellendiğinde kod kaybolabilir.

### Yöntem 2: Zorunlu eklenti (mu-plugin), önerilen yöntem

1. `wp-content/mu-plugins/` klasörünü açın (yoksa oluşturun).
2. `webp-kopyalar.php` dosyasını bu klasöre kopyalayın.

`mu-plugins` içindeki dosyalar kendiliğinden çalışır, etkinleştirme gerekmez ve yanlışlıkla devre dışı bırakılamaz. Tema değişse de kod çalışmaya devam eder.

## Eski görseller

Kod yalnızca **kurulumdan sonra yüklenen** görselleri etkiler. Daha önce yüklenmiş görsellerin küçük kopyalarını WebP'ye çevirmek için:

- [Regenerate Thumbnails](https://wordpress.org/plugins/regenerate-thumbnails/) eklentisini kurup bir kez çalıştırın, **veya**
- LiteSpeed Cache > Görsel Optimizasyonu > WebP özelliğini kullanın.

## Özelleştirme

- Yalnızca JPG çevrilsin istiyorsanız `image/png` satırını silin.
- Yalnızca PNG çevrilsin istiyorsanız `image/jpeg` satırını silin.

## Gereksinimler

- WordPress 5.8 veya üzeri
- Sunucuda WebP destekli GD veya Imagick

Sunucu WebP desteklemiyorsa WordPress hata vermez, kopyaları eski biçimde (PNG/JPG) üretmeye devam eder.

## Uyumluluk

- WooCommerce ile uyumludur.
- LiteSpeed Cache'in WebP özelliğiyle birlikte kullanılabilir.
- Orijinal dosyalar değişmediği için ürün XML/feed çıktıları etkilenmez.

## Kaldırma

`functions.php` dosyasına eklenen kodu ya da `mu-plugins/webp-kopyalar.php` dosyasını silmeniz yeterlidir. Daha önce üretilmiş WebP kopyalar çalışmaya devam eder.
