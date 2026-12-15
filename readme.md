# Laravel Türkiye Paketi 🇹🇷

[![tests](https://github.com/aozisik/laravel-turkiye/actions/workflows/tests.yml/badge.svg)](https://github.com/aozisik/laravel-turkiye/actions/workflows/tests.yml)

Türkiye'ye hizmet eden Laravel uygulamalarınız için doğrulama yardımcıları içerir. Türkçe dil yardımcıları ayrı bir pakete taşınmıştır:

- [https://github.com/aozisik/turkce](https://github.com/aozisik/turkce)

## Desteklenen sürümler

| Paket sürümü | Laravel        | PHP        |
|--------------|----------------|------------|
| 3.x          | 5.5 – 13.x     | 7.0 – 8.5  |
| 2.x          | 5.0 – 5.4      | 5.4+       |

## Kurulum (Laravel 5.5 ve sonrası)

```bash
composer require aozisik/laravel-turkiye
```

Laravel 5.5 ve sonraki sürümlerde ServiceProvider kaydını eklemeye gerek olmadan çalışır.

## Kurulum (Laravel 5.0-5.4)

```bash
composer require aozisik/laravel-turkiye "^2.0"
```

Dokümantasyon için: [https://github.com/aozisik/laravel-turkiye/releases/tag/v2.0.0](https://github.com/aozisik/laravel-turkiye/releases/tag/v2.0.0)

## Doğrulama

#### TC Kimlik Numarası Doğrulama

Girilen TC kimlik numarasını uzunluk ve matematiksel özellikleri yönünden değerlendirir.

```php
$this->validate($request, ['kimlik_no' => ['required', new TcKimlikNoRule()]]);
// veya
$this->validate($request, ['kimlik_no' => 'required|tckn']);
```

#### Vergi Kimlik Numarası Doğrulama

Girilen Vergi kimlik numarasını uzunluk ve matematiksel özellikleri yönünden
değerlendirir.

```php
$this->validate($request, ['vergi_no' => ['required', new VergiKimlikNoRule()]]);
// veya
$this->validate($request, ['vergi_no' => 'required|vkn']);
```

#### Türkiye IBAN Numarası Doğrulama

Girilen IBAN no'yu doğrular ve Türkiye kodlu olduğunu garantiler.

```php
$this->validate($request, ['iban' => ['required', new TrIbanRule()]]);
// veya
$this->validate($request, ['iban' => 'required|tr_iban']);
```

> Not: IBAN doğrulaması şu an yalnızca `TR` ön ekini ve uzunluğu (26 karakter) kontrol eder; kontrol basamağı (mod 97) doğrulanmaz.

## Katkıda Bulunma

Bu paket Türkçe Laravel uygulamalarında ihtiyaç duyulabilecek özellikleri kullanışlı ve kolay erişilebilir bir şekilde sunmak için oluşturuldu. Faydalı olacağını düşündüğünüz eklemeleri testleriyle birlikte gönderirseniz mutlu oluruz.
