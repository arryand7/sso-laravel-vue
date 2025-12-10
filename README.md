# Sabira Connect (gate.sabira-iibs.id)

Identity Provider & SSO untuk ekosistem Sabira (SSS, Laptop, LMS, Smart, dll) berbasis Laravel 12, Passport (OAuth2/OIDC), Inertia/Vue 3, Tailwind.

## Fitur Utama
- OAuth2 + OpenID Connect (authorization code flow) dengan id_token RS256, discovery, JWKS.
- Manajemen user (role spatie/permission, status, nis/nip/type), login & reset password (Fortify).
- Portal dashboard menampilkan aplikasi berdasarkan role.
- Admin panel: kelola aplikasi (client_id/secret, redirect, mapping role), kelola user (role, status, reset password), login logs.
- Rate limit kustom untuk /oauth/token, logging login & authorize.

## Persiapan
1. **Kebutuhan**: PHP 8.2+, Composer, Node 20+, npm, MySQL/MariaDB (disarankan), atau sqlite untuk dev.
2. **Clone & install**:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   npm install
   ```
3. **Passport keys**: generate kunci
   ```bash
   php artisan passport:keys
   ```
   Pastikan file `storage/oauth-private.key` dan `storage/oauth-public.key` aman (atau set env `PASSPORT_PRIVATE_KEY`/`PASSPORT_PUBLIC_KEY`).
4. **Env penting**:
   ```env
   APP_URL=https://gate.sabira-iibs.id
   SESSION_DOMAIN=.sabira-iibs.id
   PASSPORT_PRIVATE_KEY="..." # opsional jika tidak memakai file
   PASSPORT_PUBLIC_KEY="..."
   ```
5. **Migrasi & seed**:
   ```bash
   php artisan migrate --seed
   ```
   Seeder membuat user superadmin (admin/password) dan aplikasi awal (sss, laptop, lms, smart) dengan client_id/secret acak.
6. **Build frontend**:
   ```bash
   npm run build   # atau npm run dev saat pengembangan
   ```

## Menjalankan
```bash
php artisan serve
npm run dev  # jika butuh HMR
```
Akses `http://localhost:8000` (atau APP_URL). Login: admin/password.

## Endpoint SSO
- Authorize: `/oauth/authorize`
- Token: `/oauth/token` (mengembalikan access_token + id_token)
- Userinfo: `/oauth/userinfo`
- Discovery: `/.well-known/openid-configuration`
- JWKS: `/.well-known/jwks.json`

## Admin Panel
- Aplikasi: `/admin/applications` (CRUD, mapping roles, rotate client secret)
- Users: `/admin/users` (CRUD, status, roles, reset password)
- Login Logs: `/admin/logs`

## Rate Limiting
- `/oauth/token` memakai limiter kustom 30/min per kombinasi client_id + IP. Sesuaikan di `RateLimiterServiceProvider` jika perlu.

## Catatan Integrasi Klien (singkat)
- **SSS (CI3)**: pakai auth code ke `/oauth/authorize`, callback tukar `/oauth/token`, decode `id_token` (claim `sub`, `type`, `nis/nip`, `roles`). Simpan `sso_sub` di user lokal.
- **Laravel apps**: redirect login ke `/oauth/authorize`, callback tukar code → login user lokal (mapping `sso_sub`).
- **Moodle**: gunakan discovery URL, isi client_id/secret dari admin Sabira Connect, scope `openid profile email`.

## Scripts Ringkas
- Tes/pail/dev: lihat composer.json scripts (`npm run dev`, `composer dev`).

## TODO/Lanjutan
- Pagination/filter login logs.
- Hardening secret display (show-once), audit tambahan, dokumentasi integrasi lebih detail.
