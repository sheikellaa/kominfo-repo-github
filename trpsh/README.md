Ringkasan cepat untuk presentasi — Tailwind & MVC

Tailwind CSS
- Konfigurasi & build:
  - package.json: [package.json](package.json#L1)
  - Vite plugin: [vite.config.js](vite.config.js#L1)
  - Entry CSS: [resources/css/app.css](resources/css/app.css#L1)
  - Built asset (example): [public/build/assets/app-WLXx6Exl.css](public/build/assets/app-WLXx6Exl.css#L1)
- Penggunaan di view (contoh):
  - Global layout: [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php#L1)
  - Dashboard: [resources/views/dashboard.blade.php](resources/views/dashboard.blade.php#L1)
  - Orders / Forms / Tables: [resources/views/orders/index.blade.php](resources/views/orders/index.blade.php#L1)

Model-View-Controller (MVC)
- Controllers (logika): folder `app/Http/Controllers`
  - AnalyticsController: [app/Http/Controllers/AnalyticsController.php](app/Http/Controllers/AnalyticsController.php#L1)
  - ExportController: [app/Http/Controllers/ExportController.php](app/Http/Controllers/ExportController.php#L1)
  - OrderController: lihat [routes/web.php](routes/web.php#L1) untuk rute terkait
- Models (data): folder `app/Models`
  - Order: [app/Models/Order.php](app/Models/Order.php#L1)
  - Product: [app/Models/Product.php](app/Models/Product.php#L1)
  - Customer: [app/Models/Customer.php](app/Models/Customer.php#L1)
  - User: [app/Models/User.php](app/Models/User.php#L1)
- Views (presentasi): folder `resources/views`
  - Dashboard: [resources/views/dashboard.blade.php](resources/views/dashboard.blade.php#L1)
  - Laporan: [resources/views/analytics/report.blade.php](resources/views/analytics/report.blade.php#L1)
  - Forms/Tables: [resources/views/orders/index.blade.php](resources/views/orders/index.blade.php#L1)

Rute utama
- Semua rute web: [routes/web.php](routes/web.php#L1) — rute-to-controller mapping mudah ditunjukkan saat presentasi.

Cara jalankan (singkat)
1. Install deps frontend:

```bash
npm install
```
2. Jalankan dev build (vite):

```bash
npm run dev
```
3. Jalankan server Laravel:

```bash
php artisan serve
```

Tips presentasi
- Tunjukkan `resources/views/layouts/app.blade.php` dulu (global layout + Tailwind), lalu buka `dashboard.blade.php` untuk contoh kelas Tailwind.
- Untuk MVC, buka `routes/web.php`, klik rute ke `AnalyticsController::report()` lalu buka file controller dan view terkait.
- Untuk mengganti branding nanti, gunakan `config('app.name')` di `config/app.php` dan panggil di layout.

Jika mau, saya bisa tambahkan file slide singkat atau screenshot untuk tiap poin.