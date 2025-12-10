Nice, ini bakal jadi “jantung identitas” seluruh ekosistem Sabira 😎
Aku susunkan **dokumen PRD + alur super detail** untuk **Sabira Connect (gate.sabira-iibs.id)** dengan fokus utama: **mudah diintegrasikan ke SSS (CI3), Laptop (Laravel), LMS Moodle, POS Smart, dan aplikasi lain.**

Kamu bisa pakai ini sebagai dokumen kerja buat development & diskusi dengan tim.

---

# A. RINGKASAN PRODUK

## A.1. Nama & Domain

* **Nama produk**: **Sabira Connect**
* **Domain teknis**: `https://gate.sabira-iibs.id`

## A.2. Peran Sabira Connect

1. **Identity Provider (IdP) + SSO Server**

   * Pusat autentikasi untuk semua aplikasi Sabira.
   * Mengeluarkan token (OAuth2/OIDC) yang dipercaya oleh:

     * `sss.sabira-iibs.id` (Smart School, CI3)
     * `laptop.sabira-iibs.id` (Laravel)
     * `lms.sabira-iibs.id` (Moodle)
     * `smart.sabira-iibs.id` (POS System)
     * dan aplikasi lain yang akan datang.

2. **Portal Ekosistem Sabira**

   * Setelah login, user melihat **dashboard aplikasi** sesuai rolenya:

     * siswa → akademik, LMS, peminjaman laptop, koperasi
     * guru → akademik guru, LMS, presensi, tools pendukung
     * wali → nilai, tagihan, komunikasi
     * staff/admin → modul operasional, Smart, SSS admin, dll.

3. **Pusat Manajemen Identitas & Akses**

   * Tempat tunggal untuk:

     * membuat/mengubah/nonaktifkan user,
     * mengatur role,
     * mendaftarkan aplikasi client SSO,
     * melihat log login.

---

# B. TUJUAN & KEKRITISAN

## B.1. Tujuan Utama

1. Menghilangkan kebutuhan **multi-akun** di tiap aplikasi.
2. Menstandarkan **mechanism login** ke satu sistem yang aman & rapi.
3. Memudahkan integrasi aplikasi baru:

   * cukup daftarkan sebagai **OAuth2/OIDC client**.
4. Menjadi fondasi untuk:

   * pengelolaan data user yang konsisten (NIS/NIP/email),
   * keamanan (password policy, 2FA di masa depan),
   * skalabilitas ekosistem digital Sabira.

## B.2. Aplikasi Target Integrasi

* **Gelombang 1** (prioritas tinggi)

  * `sss.sabira-iibs.id` – Smart School (CI3)
  * `laptop.sabira-iibs.id` – Sistem Peminjaman Laptop (Laravel)
  * `lms.sabira-iibs.id` – Moodle (LMS)
  * `smart.sabira-iibs.id` – POS Koperasi / Sabira Mart

* **Gelombang 2+**

  * Sistem perpustakaan, presensi, e-raport khusus, dsb.

---

# C. STAKEHOLDER & ROLE

## C.1. Tipe Pengguna

1. **Student (Siswa)**
2. **Teacher (Guru/Ustadz)**
3. **Parent (Wali Murid)**
4. **Staff (Pegawai non-guru: TU, lab, koperasi, IT, dll.)**
5. **System Admin / Sabira Connect Admin**

## C.2. Stakeholder Teknis

* **Tim IT / Dev**: yang mengembangkan Sabira Connect dan aplikasi client.
* **Admin Akademik/Kesiswaan**: butuh akses untuk cek & mengelola akun siswa.
* **Manajemen Sekolah**: butuh rangkuman dan jaminan keamanan.

---

# D. Ruang Lingkup (Scope)

## D.1. In-Scope (Fase 1 – MVP SSO)

1. **Core Identity & Auth**

   * Registrasi user (oleh admin)
   * Login & logout web Sabira Connect
   * Reset password (via email atau manual)

2. **SSO Server (OAuth2 + OpenID Connect)**

   * Authorization Code Flow (untuk aplikasi web/server)
   * Endpoints:

     * `/oauth/authorize`
     * `/oauth/token`
     * `/oauth/userinfo`
     * `/.well-known/openid-configuration`
     * `/.well-known/jwks.json`

3. **Portal Dashboard**

   * User login → lihat daftar aplikasi berdasarkan role.

4. **Admin Panel**

   * Manajemen user (CRUD + import)
   * Manajemen roles
   * Manajemen applications/clients
   * Mapping role → aplikasi
   * Log login basic

5. **Integrasi minimal:**

   * Dokumentasi & contoh integrasi:

     * SSS (CI3)
     * Laravel (Laptop)
     * Moodle LMS
     * Aplikasi web generik.

## D.2. Out-of-Scope (Fase Selanjutnya)

* Single Logout penuh lintas aplikasi (SLO).
* 2FA/OTP.
* API SCIM/Provisioning otomatis (sinkron user otomatis).
* Audit log tingkat enterprise (full trail setiap action).

---

# E. ARSITEKTUR TEKNIS

## E.1. Stack yang Diusulkan

**Backend:**

* **Laravel 11**
* **Laravel Passport** sebagai OAuth2 Server
* **spatie/laravel-permission** untuk roles & permissions
* Database: **MySQL/MariaDB**

**Frontend:**

* **Inertia.js + Vue 3**
* **Tailwind CSS**

Ini memudahkan:

* Build portal & admin panel dalam satu repo Laravel.
* Buat halaman dinamis (Vue) tapi routing tetap di Laravel.

## E.2. Modul Utama Internal

1. **Auth Core**

   * Login/logout
   * Session web (cookie-based)
   * Password hashing

2. **OAuth2/OIDC Server**

   * Dibangun di atas Laravel Passport
   * Generate access_token + id_token (JWT)
   * JWKS endpoint untuk public key

3. **User Identity & Profile**

   * Model User
   * Tipe user (student/teacher/parent/staff)
   * Field mapping NIS/NIP/email

4. **Roles & Permissions**

   * spatie/permission (`roles` & `permissions`)
   * Mapping role → aplikasi

5. **Client Registry**

   * Tabel applications/clients (SSS, Laptop, LMS, Smart, dll)
   * `client_id`, `client_secret`, `redirect_uri`, dsb.

6. **Portal UI**

   * Dashboard user
   * Profile
   * Card aplikasi

7. **Admin Panel**

   * CRUD users
   * Import users
   * CRUD applications
   * Mapping role → applications
   * Logs

8. **Email & Notifications**

   * Untuk reset password, pemberitahuan akun dll.

---

# F. DATA MODEL (DETAIL)

## F.1. Tabel `users`

| Kolom         | Tipe      | Keterangan                                       |
| ------------- | --------- | ------------------------------------------------ |
| id            | bigInt PK | ID user di Sabira Connect                        |
| name          | string    | Nama lengkap                                     |
| username      | string    | Unik (bisa NIS/NIP/email, tapi fix satu)         |
| email         | string    | Bisa null (siswa yang belum punya email)         |
| password      | string    | Hash (bcrypt/argon)                              |
| type          | enum      | `student`, `teacher`, `parent`, `staff`, `admin` |
| nis           | string    | Nullable (khusus student)                        |
| nip           | string    | Nullable (khusus teacher/staff)                  |
| external_id   | string    | opsional (ID di sistem lain kalau mau)           |
| status        | enum      | `active`, `suspended`, `pending`                 |
| last_login_at | datetime  | login terakhir                                   |
| created_at    | timestamp |                                                  |
| updated_at    | timestamp |                                                  |

> `sub` di `id_token` akan memakai `id` atau UUID unik lain.

## F.2. Tabel `roles` (spatie)

* id
* name (`student`, `teacher`, `parent`, `staff`, `admin`, `superadmin`)
* guard_name (`web`)

## F.3. Tabel Pivot `model_has_roles`

Spatie format standar:

* role_id
* model_type (`App\Models\User`)
* model_id (`users.id`)

## F.4. Tabel `applications`

| Kolom         | Tipe      | Keterangan                                        |
| ------------- | --------- | ------------------------------------------------- |
| id            | bigInt PK |                                                   |
| name          | string    | “Smart School System” / “Laptop Borrowing System” |
| slug          | string    | `sss`, `laptop`, `lms`, `smart`                   |
| base_url      | string    | `https://sss.sabira-iibs.id`                      |
| client_id     | string    | unik, dipakai OAuth2                              |
| client_secret | string    | rahasia, dipakai OAuth2                           |
| redirect_uri  | string    | callback URL utama                                |
| category      | string    | `Akademik`, `Sarana`, `Keuangan`, `LMS`           |
| icon          | string    | path/icon (mis. `heroicon-academic-cap`)          |
| is_active     | boolean   | aplikasi diaktifkan/tidak                         |
| description   | text      | penjelasan aplikasi                               |
| created_at    | timestamp |                                                   |
| updated_at    | timestamp |                                                   |

> Secara teknis, Laravel Passport akan punya tabel `oauth_clients`; bisa:
>
> * pakai `applications` sebagai wrapper UI
> * atau merge dengan `oauth_clients` (tambah kolom UI di tabel itu).

## F.5. Tabel `application_role`

Mapping role → aplikasi:

| Kolom          | Tipe      | Keterangan           |
| -------------- | --------- | -------------------- |
| id             | bigInt PK |                      |
| application_id | bigInt FK | ke `applications.id` |
| role_id        | bigInt FK | ke `roles.id`        |

Portal nanti pakai ini untuk menentukan card apa saja yang tampil.

## F.6. Tabel `login_logs`

| Kolom      | Tipe      | Keterangan               |
| ---------- | --------- | ------------------------ |
| id         | bigInt PK |                          |
| user_id    | bigInt FK |                          |
| ip_address | string    |                          |
| user_agent | string    |                          |
| login_at   | datetime  |                          |
| client_app | string    | `portal` / slug aplikasi |

---

# G. ENDPOINT & API SPEC (DETAIL)

## G.1. Endpoint Web (Portal & Auth)

### 1. `GET /login`

* Menampilkan halaman login Sabira Connect.
* Jika user sudah login (session ada) → redirect ke `/dashboard`.
* Field:

  * `username`
  * `password`
* Tombol:

  * “Masuk”
  * “Lupa kata sandi”
* Jika datang dari `oauth/authorize`, selesai login lanjut ke proses authorize (tidak ke dashboard).

### 2. `POST /login`

* Input:

  * `username`, `password`
* Proses:

  * Cari user by `username` (atau email).
  * Validasi password.
  * Cek `status = active`.
  * Set session web Laravel.
  * Update `last_login_at`.
* Output:

  * Jika ada param `continue` (mis. dari SSO flow), redirect ke sana.
  * Jika tidak, redirect ke `/dashboard`.

### 3. `POST /logout`

* Menghapus session web.
* Redirect ke `/login` atau halaman landing.

### 4. `GET /dashboard`

* Hanya untuk user yang sudah login.
* Ambil roles user.
* Query ke `applications` JOIN `application_role` untuk aplikasi yang match role & `is_active = 1`.
* Render sebagai grid card:

  * Nama, icon, kategori, description, `base_url`.

### 5. `GET /profile`

* Tampilkan data user:

  * name, username, email, type, roles, NIS/NIP.
* Aksi:

  * link ke ganti password.

### 6. `POST /profile/password`

* Input:

  * `current_password`
  * `new_password`
  * `new_password_confirmation`
* Validasi & update password user.

---

## G.2. Endpoint Admin

Semua di bawah prefix `/admin/*`, hanya bisa diakses role `admin`/`superadmin`.

### 1. `GET /admin/users`

* List semua user.
* Filter:

  * role, type, status, keyword.

### 2. `GET /admin/users/create`, `POST /admin/users`

* Admin bisa create user manual (untuk staff/admin awal).
* Field:

  * name, username, email, type, roles, NIS/NIP, status.

### 3. `GET /admin/users/{id}/edit`, `PUT /admin/users/{id}`

* Edit data user.
* Bisa reset password (generate & kirim manual/email).

### 4. `POST /admin/users/import`

* Upload file Excel/CSV.
* Mapping:

  * name, username, email, type, nis/nip.
* Insert/update user.
* Assign role default sesuai type.

### 5. `GET /admin/applications`

* Tabel daftar aplikasi client.
* Tampilkan `client_id` (sebagian), `redirect_uri`.

### 6. `GET /admin/applications/create`, `POST /admin/applications`

* Form:

  * name, slug, base_url, redirect_uri, category, icon, roles visible.
* Backend:

  * Generate `client_id` random.
  * Generate `client_secret` random.
  * Buat record di `applications` & `oauth_clients`.

### 7. `GET /admin/applications/{id}/edit`, `PUT /admin/applications/{id}`

* Update UI & mapping role.

### 8. `GET /admin/roles` / `POST /admin/roles`

* List & CRUD role jika perlu.
* Pengaturan role-level permission internal Sabira Connect.

### 9. `GET /admin/logins`

* Lihat log login:

  * filter waktu, user, client_app.

---

## G.3. Endpoint OAuth2 / OpenID Connect

### 1. `GET /oauth/authorize`

**Digunakan oleh:** semua aplikasi client (SSS, Laptop, LMS, Smart, dsb).

**Parameters:**

* `response_type=code`
* `client_id`
* `redirect_uri`
* `scope` (mis. `openid profile email roles`)
* `state` (random string dari client, untuk CSRF protection)
* (Optional) `prompt=none` untuk cek silent login.

**Behaviour:**

1. Validasi `client_id` & `redirect_uri` terhadap `oauth_clients` (atau `applications`).
2. Cek session web user:

   * Jika belum login → redirect ke `/login` dengan info bahwa setelah login harus kembali ke `/oauth/authorize` ini.
3. Jika sudah login:

   * Buat record `authorization_code`:

     * user_id, client_id, scopes, expires_at.
   * Redirect ke `redirect_uri`:

```text
302 Found
Location: {redirect_uri}?code={AUTH_CODE}&state={STATE}
```

---

### 2. `POST /oauth/token`

**Digunakan oleh:** backend aplikasi client.

**Request (Authorization Code Grant):**

* `grant_type=authorization_code`
* `code`
* `redirect_uri`
* `client_id`
* `client_secret`

**Response (200):**

```json
{
  "token_type": "Bearer",
  "expires_in": 3600,
  "access_token": "eyJhbGciOi...",
  "refresh_token": "def50200...",
  "id_token": "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9..."
}
```

`id_token` adalah JWT yang di-sign (RS256) berisi claim:

* `iss` → `https://gate.sabira-iibs.id`
* `sub` → ID user di Sabira Connect
* `aud` → `client_id`
* `exp`, `iat`
* `name`, `email`
* `type` (`student`/`teacher`/`parent`/`staff`/`admin`)
* `roles` (array)
* `nis`, `nip` (opsional, disarankan)
* (Opsional) `preferred_username`

---

### 3. `GET /oauth/userinfo`

**Request:**

* Header: `Authorization: Bearer {access_token}`

**Response:**

```json
{
  "sub": "123",
  "name": "Ahmad Sabira",
  "email": "ahmad@example.com",
  "type": "student",
  "roles": ["student"],
  "nis": "2025001"
}
```

---

### 4. `GET /.well-known/openid-configuration`

Agar **Moodle dan klien OIDC lain** gampang integrasi.

Berisi JSON:

* `issuer`
* `authorization_endpoint`
* `token_endpoint`
* `userinfo_endpoint`
* `jwks_uri`
* `response_types_supported`
* `subject_types_supported`
* `id_token_signing_alg_values_supported`
* dll.

Moodle cukup diisi:

* OIDC Issuer: `https://gate.sabira-iibs.id`
* Client ID & secret: dari admin Sabira Connect.
* Scope: `openid profile email`.

---

### 5. `GET /.well-known/jwks.json`

Berisi public keys untuk verifikasi `id_token` JWT.

---

# H. ALUR LENGKAP (FLOW SUPER DETAIL)

## H.1. Flow 1 – User Login ke Portal Sabira Connect

1. User buka `https://gate.sabira-iibs.id`.
2. Laravel cek: user unauthenticated → redirect ke `/login`.
3. User isi username & password → submit.
4. Backend:

   * Cek user aktif.
   * Hash password check.
   * Set session.
   * `last_login_at` di-update.
5. Redirect ke `/dashboard`.
6. Dashboard render kartu aplikasi berdasarkan role user.

---

## H.2. Flow 2 – SSO dari Aplikasi Client (contoh: SSS)

**Step Client-side (SSS)**

1. User buka `https://sss.sabira-iibs.id`.
2. SSS cek session:

   * belum login → tampilkan halaman login dengan tombol **“Login dengan Sabira Connect”**.
3. User klik tombol → SSS:

   * generate `state` random,
   * simpan di session,
   * redirect ke:

```text
GET https://gate.sabira-iibs.id/oauth/authorize
    ?client_id=sss_app
    &redirect_uri=https://sss.sabira-iibs.id/sabiraconnect/callback
    &response_type=code
    &scope=openid+profile+email+roles
    &state=RANDOM
```

**Step di Sabira Connect**

4. Endpoint `/oauth/authorize`:

   * validasi `client_id` & `redirect_uri`.
   * cek session user:

     * kalau belum login → redirect ke `/login?continue=/oauth/authorize...`.
5. Setelah user login:

   * generate `AUTH_CODE` (disimpan di DB).
   * redirect ke `redirect_uri`:

```text
302 → https://sss.sabira-iibs.id/sabiraconnect/callback?code=AUTH_CODE&state=RANDOM
```

**Step di SSS – callback**

6. SSS menerima `code` & `state`.

   * cek `state` = nilai di session.
7. SSS buat POST ke `/oauth/token` di Sabira Connect.
8. Sabira Connect memvalidasi:

   * `code` valid, belum expire.
   * `client_id` & `client_secret` cocok.
9. Sabira Connect return `access_token` + `id_token`.

**Step SSS – mapping user**

10. SSS decode `id_token` JWT:

    * ambil `sub`, `type`, `nis`/`nip`, `email`, `roles`.
11. SSS cari user lokal (lihat dokumen SSS yang kamu kirim):

    * jika `type=student`:

      * cari `users.sso_sub = sub`, jika kosong:
      * cari by `nis` → join ke `students` → `users`.
      * mapping `sub` ke `users.sso_sub`.
    * jenis lain sesuai type.
12. SSS set session:

    * jika student → set `$_SESSION['student']` sesuai pola existing.
    * jika staff → set `$_SESSION['admin']`.
13. Redirect ke dashboard SSS.

**Dari sisi user:**

* terasa: buka SSS → dilempar sebentar ke Sabira Connect → kembali sudah login.

---

## H.3. Flow 3 – Integrasi dengan Laravel App (contoh: Laptop)

Mirip SSS, tapi di Laravel:

1. User buka `https://laptop.sabira-iibs.id`.
2. Middleware `auth` redirect ke `/login`.
3. Route `/login` tidak menampilkan form, tapi redirect ke `/oauth/authorize` di gate.
4. Laptop punya route `/auth/callback` untuk menerima `code`.
5. Laptop tukar `code` → `id_token`, decode, cari/make user (kolom `sso_sub`), lalu `auth()->login($user)`.

Secara konsep sama 100% dengan SSS, hanya beda framework.

---

## H.4. Flow 4 – Integrasi dengan Moodle (LMS)

Moodle sudah mendukung OIDC:

1. Di Sabira Connect:

   * pastikan OIDC endpoints tersedia:

     * `/.well-known/openid-configuration`
     * `/.well-known/jwks.json`
     * `oauth/authorize`, `oauth/token`, `oauth/userinfo`.
2. Di Moodle (Site administration → Server → OAuth 2 services):

   * Tambah provider OIDC custom:

     * Issuer: `https://gate.sabira-iibs.id`
     * Authorization endpoint: `/oauth/authorize`
     * Token endpoint: `/oauth/token`
     * Userinfo: `/oauth/userinfo`
     * Client ID & Secret: dari Sabira Connect (aplikasi `lms`).
3. Di Moodle (Authentication → Manage authentication):

   * Enable “OAuth 2” auth plugin, pilih provider Sabira Connect.
4. Map field:

   * `id_token.sub` → Moodle user idnumber atau mapping lain.
   * `email` → email.
   * `name` → fullname / firstname+lastname.

User sekolah akan:

* klik “Login dengan Sabira Connect” di Moodle,
* diarahkan ke gate,
* kembali ke Moodle dengan `code` → login otomatis.

---

## H.5. Flow 5 – Reset Password

1. User di halaman login Sabira Connect klik “Lupa kata sandi”.
2. Input: `email` atau `username`.
3. Backend:

   * Generate token reset unik.
   * Simpan di tabel `password_resets`.
   * Kirim email berisi link ke `https://gate.sabira-iibs.id/password/reset/{token}`.
4. User buka link:

   * Tampilkan form new password.
5. Setelah reset:

   * Password Sabira Connect berubah → berlaku untuk semua aplikasi client (karena client tidak simpan password).

---

# I. STANDAR KEAMANAN

* Semua endpoint hanya diakses via **HTTPS**.
* Password hash menggunakan `bcrypt`/`argon2`.
* `id_token` di-sign dengan algoritma asimetris (mis. RS256).
* `access_token` pendek umur (mis. 1 jam).
* `refresh_token` opsional; untuk sebagian besar aplikasi web berbasis session, cukup gunakan `id_token` sekali di callback.
* CSRF:

  * Flow OAuth: gunakan `state` dan cek di callback.
  * Web form: standar Laravel CSRF token.
* Rate limit untuk:

  * percobaan login.
  * endpoint /oauth/token.

---

# J. MIGRASI DARI SISTEM LAMA

1. **Inventaris identitas**

   * Pastikan NIS, NIP, email unik & konsisten di seluruh sistem (SSS sudah jadi master).

2. **Load user ke Sabira Connect**

   * Import siswa, guru, staff, wali dari SSS (via export / DB).
   * Tetapkan `username` & `type` sesuai.

3. **Integrasi per aplikasi**

   * Gelombang 1: SSS, Laptop, LMS, Smart.
   * Setiap integrasi:

     * Tambah `sso_sub` di tabel user aplikasi tersebut.
     * Mapping satu kali berdasarkan NIS/NIP/email.

4. **Rollout**

   * Awal: semua aplikasi menyediakan **login lokal + login Sabira Connect**.
   * Setelah stabil: login lokal untuk user biasa bisa dimatikan; dibiarkan hanya untuk superadmin/emergency.

---

# K. RENCANA IMPLEMENTASI (HIGH-LEVEL)

1. **Bangun Sabira Connect (Laravel + Passport + Vue)**

   * Auth web dasar (login/logout).
   * Model User & Roles.
   * Admin panel (users, applications).
   * OAuth2 endpoints siap.

2. **Implement OIDC discovery & JWKS**

   * Untuk kompatibilitas Moodle & klien modern.

3. **Integrasi Pilot – Laptop (Laravel)**

   * Paling gampang dulu karena sama-sama Laravel.

4. **Integrasi SSS (CI3)**

   * Pakai flow yang sudah kita desain sebelumnya:

     * controller `Sabiraconnect`
     * mapping ke `users` & `staff`.

5. **Integrasi LMS Moodle**

   * Konfigurasi OIDC provider di Moodle.

6. **Integrasi Smart (POS)**

   * Pola sama seperti Laptop (Laravel / framework apapun).

---

* **draft struktur folder & daftar route Laravel penuh** untuk Sabira Connect (biar tinggal generate controller), **atau**
* **contoh konkret payload `id_token` dan bagaimana sebaiknya klaim-klaim disusun** (supaya integrasi ke SSS, LMS, POS benar-benar enak dan konsisten).
