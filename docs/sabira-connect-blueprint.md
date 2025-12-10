# Sabira Connect – Blueprint MVP SSO

Draft operasional untuk membangun SSO Sabira Connect sesuai PRD di `app-summary.md`. Fokusnya: cepat punya IdP OAuth2/OIDC, portal aplikasi, dan panel admin dasar.

## 1) Paket & konfigurasi inti

- Tambah paket: `laravel/passport`, `spatie/laravel-permission`, `laravel/fortify` (sudah ada), `inertiajs/inertia-laravel`.
- Env penting: `APP_URL=https://gate.sabira-iibs.id`, `SESSION_DOMAIN=.sabira-iibs.id`, `OIDC_ISSUER=https://gate.sabira-iibs.id`.
- Passport: pakai kunci asimetris (RS256). Simpan `storage/oauth-private.key` dan `storage/oauth-public.key` dengan permission aman. Aktifkan `Passport::tokensExpireIn`, `Passport::refreshTokensExpireIn`.
- Fortify: aktifkan login, reset password; registrasi publik dimatikan.
- Rate limiting: form login + `/oauth/token` (mis. `throttle:60,1`).

## 2) Skema data (MVP)

`users`
- id (bigint, PK), uuid (opsional untuk sub), name, username (unik), email (nullable, unik), password, type enum `student|teacher|parent|staff|admin`, nis (nullable), nip (nullable), external_id (nullable), status enum `active|suspended|pending`, last_login_at, remember_token, timestamps.

`roles` (spatie) & `model_has_roles`
- Role default: student, teacher, parent, staff, admin, superadmin.

`applications`
- id, name, slug, base_url, redirect_uri, category, icon, description, client_id, client_secret (hashed), is_active boolean, timestamps.

`application_role`
- id, application_id (FK), role_id (FK). Index ganda untuk query card portal.

`login_logs`
- id, user_id (FK), ip_address, user_agent, login_at (datetime), client_app (portal/slug).

`oauth_*` (dari Passport)
- oauth_clients, oauth_auth_codes, oauth_access_tokens, oauth_refresh_tokens, oauth_personal_access_clients.

## 3) Model & relasi

- `User` hasMany `LoginLog`; belongsToMany `Role`; belongsToMany `Application` via `application_role`.
- `Application` belongsToMany `Role`; hasMany `LoginLog` (opsional via slug).
- Scope helper di `User`: `active()`, `byUsernameOrEmail()`.

## 4) Struktur folder (disarankan)

- `app/Models`: `User`, `Application`, `LoginLog`.
- `app/Http/Controllers/Auth`: `LoginController`, `LogoutController`, `PasswordResetController`.
- `app/Http/Controllers/Portal`: `DashboardController`, `ProfileController`.
- `app/Http/Controllers/Admin`: `UserController`, `ApplicationController`, `RoleController`, `LoginLogController`, `ImportUserController`.
- `app/Http/Controllers/OAuth`: `AuthorizeController`, `TokenController`, `UserInfoController`, `DiscoveryController` (well-known + JWKS).
- `app/Http/Middleware`: `EnsureUserActive`, `RoleMiddleware` (gunakan spatie), `LogLogin`.
- `app/Services`: `OidcTokenService` (bangun id_token, JWKS), `ApplicationService` (registrasi client).
- `resources/js/pages`: `auth/Login`, `portal/Dashboard`, `portal/Profile`, `admin/*` (users, applications, roles, logs), `oauth/Consent` (jika butuh consent screen).

## 5) Peta route (ringkas)

Auth & portal
- `GET /login` (form), `POST /login`, `POST /logout`, `POST /password/email`, `POST /password/reset`.
- `GET /dashboard` (auth), `GET /profile`, `POST /profile/password`.

OAuth/OIDC
- `GET /oauth/authorize` (Passport override untuk cek session, validasi client/redirect, buat auth code).
- `POST /oauth/token` (Passport token endpoint, enable authorization_code, refresh_token).
- `GET /oauth/userinfo` (Bearer access_token → klaim dasar).
- `GET /.well-known/openid-configuration` (issuer, endpoints, scopes, claims).
- `GET /.well-known/jwks.json` (RS256 public keys).

Admin (guard web + role admin/superadmin)
- `GET /admin/users`, `POST /admin/users`, `GET/PUT /admin/users/{id}`, `POST /admin/users/import`, `POST /admin/users/{id}/reset-password`.
- `GET/POST/PUT /admin/applications`, `POST /admin/applications/{id}/rotate-secret`.
- `GET/POST /admin/roles` (opsional CRUD).
- `GET /admin/logins` (filter by user, client_app, date).

## 6) Flow implementasi (gelombang)

Gelombang 1 – Fondasi SSO
1. Tambah paket Passport + Permission, buat migrasi baru (`users` sesuai schema, `applications`, `application_role`, `login_logs`), seed roles default + admin awal.
2. Setup Fortify login/reset dengan `username` sebagai credential utama; middleware `EnsureUserActive`.
3. Pasang Passport (kunci, `Passport::enableImplicitGrant(false)`, route override untuk authorize, token, userinfo).
4. Buat `OidcTokenService` untuk inject klaim tambahan ke `id_token` (roles, type, nis/nip).
5. Dashboard portal: query aplikasi by roles + `is_active`.

Gelombang 2 – Admin panel & registrasi client
1. CRUD user + import (CSV/Excel) dengan validasi nis/nip unik per type.
2. CRUD application + mapping role, auto generate `client_id`/`client_secret` (hash disimpan).
3. Log login (portal + oauth authorize) ke `login_logs`.

Gelombang 3 – Integrasi klien
1. Laravel (Laptop/Smart): middleware redirect ke `/oauth/authorize`, callback exchange code → decode `id_token`, map `sso_sub` sekali.
2. SSS (CI3): endpoint `sabiraconnect/callback` validasi state, exchange code via curl, map `sso_sub` ke siswa/guru/staff.
3. Moodle: gunakan OIDC provider dengan discovery URL `https://gate.sabira-iibs.id/.well-known/openid-configuration`.

## 7) Contoh payload `id_token`

```json
{
  "iss": "https://gate.sabira-iibs.id",
  "aud": "sss_app",
  "sub": "c9f4c3b1-2b87-4a42-9f5e-01c8c2e3a001",
  "exp": 1737052800,
  "iat": 1737049200,
  "name": "Ahmad Sabira",
  "preferred_username": "2025001",
  "email": "ahmad@example.com",
  "type": "student",
  "roles": ["student"],
  "nis": "2025001"
}
```

## 8) Testing cepat

- Pest test untuk `/oauth/authorize` (redirect ke login jika belum auth, sukses jika session ada).
- Pest test untuk `/oauth/token` (code exchange valid/invalid).
- Feature test portal dashboard menampilkan aplikasi sesuai role.
- Unit test `OidcTokenService` memastikan klaim wajib ada.

## 9) Konvensi keamanan

- Semua endpoint di balik HTTPS; set `APP_ENV=production` + `APP_URL` benar.
- `client_secret` tidak pernah ditampilkan full di UI (hanya di create/rotate).
- Password policy: minimal 8, kombinasi char; throttle login; lockout optional.
- Cek `status=active` di login + authorize.
- Logging IP/user agent di `login_logs` untuk audit dasar.
