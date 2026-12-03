TATAMU — PHP + Supabase + Vercel

PENTING: Beranda memakai layout dan stylesheet Tatamu Cafe Main, sementara menu, artikel, data, API, dan panel admin tetap menggunakan aplikasi PHP + Supabase. Folder admin tetap terpisah di /admin.

STRUKTUR
- index.php, menu.php, blog.php, artikel.php: halaman website di root; artikel dibuka pada halaman tersendiri.
- admin/: halaman admin beserta css/, js/, api/ dan aturan akses khusus admin.
- api/supabase-config.php: konfigurasi publik bersama untuk website dan admin.
- assets/: logo, gambar, ikon dan font yang dipakai bersama.
- css/home.css: desain beranda Tatamu Cafe Main.
- css/site.css dan css/brand-pages.css: stylesheet dasar dan tema seragam untuk menu, blog, serta artikel.
- js/site/: JavaScript website publik dan integrasi Supabase.
- js/site/home.js: menu pilihan beranda dari Supabase.
- config/: contoh konfigurasi lokal; secrets.php tidak boleh masuk GitHub.
- includes/paths.php: pembentuk URL agar aset cocok di root Vercel maupun subfolder WAMP.
- database/schema.sql: skema tabel, RLS, bucket dan policy Supabase.
- database/reset-menu-blog.sql: reset sekali jalan untuk mengosongkan menu, artikel, dan kategori menu.
- Dockerfile.vercel + vercel.json: deployment PHP container di Vercel.
- Upload foto artikel/menu memakai Supabase Storage; folder uploads lokal tidak diperlukan.
- File khusus admin disimpan di subfolder kategori dalam admin/; file bersama tetap dipakai dari root project tanpa duplikasi.

SUPABASE
1. Buat project Supabase.
2. SQL Editor → New query → jalankan seluruh database/schema.sql.
3. Authentication → Users → Add user. Buat akun admin sendiri.
4. Matikan public sign-up jika admin hanya dibuat manual.
5. Ikuti petunjuk role/RLS di bagian akhir database/schema.sql.
6. Jangan gunakan service_role key di browser. Konfigurasi ini menggunakan publishable/anon key yang dilindungi RLS.

LOCAL
1. Copy config/secrets.example.php menjadi config/secrets.php. Nilai environment template tersedia di config/.env.example.
2. Isi URL Supabase, publishable/anon key, dan site URL.
3. Pastikan PHP 8.2+ dengan ekstensi cURL aktif.
4. Jalankan: php -S localhost:8000 router.php
5. Website: http://localhost:8000/
   Admin: http://localhost:8000/admin/

VERCEL
1. Push seluruh project ke GitHub.
2. Import repository di Vercel.
3. Environment Variables:
   SUPABASE_URL = Project URL
   SUPABASE_ANON_KEY = publishable/anon key
   SITE_URL = URL website setelah deploy
   SUPABASE_SERVICE_ROLE_KEY = service role key (khusus server, rahasiakan)
   ADMIN_MANAGER_EMAIL = email akun admin utama di Supabase
   ADMIN_MANAGER_USERNAME = username admin utama (opsional)
4. Deploy. Dockerfile.vercel menjalankan Apache + PHP pada PORT dari Vercel dan memeriksa file penting admin saat build.
5. Admin berada di /admin/; login di /admin/login.php. Admin dan website memakai project Supabase yang sama.

CATATAN
- Data menu/admin menggunakan schema Supabase yang disertakan.
- Admin dan situs publik harus memakai konfigurasi Supabase yang sama. Saat admin berada
  di folder situs, konfigurasi root dipakai bersama; admin yang di-deploy sendiri memakai
  konfigurasi admin/environment variables.
- Menu dan blog publik hanya menampilkan data yang disimpan/diterbitkan lewat admin pada Supabase.
- Untuk memulai ulang, jalankan database/reset-menu-blog.sql di SQL Editor Supabase; tindakan ini menghapus semua menu, draf, dan artikel.
- Logo, font, foto, isi menu/blog, dan fitur admin menggunakan aset serta data aplikasi Supabase; desain beranda mengikuti Tatamu Cafe Main.
- Isi menu, alamat, jam buka, tautan, serta konfigurasi Supabase perlu diperiksa sebelum publik.
- Folder admin terpisah dari file website, tetapi tetap satu project dan memakai Supabase yang sama.
