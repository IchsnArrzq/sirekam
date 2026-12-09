# SIREKAM — Sistem Informasi Rekam Medis

Aplikasi rekam medis rawat jalan: pendaftaran pasien, kunjungan per poliklinik, pemeriksaan format SOAP dengan diagnosa ICD-10, serta hak akses berbasis role (RBAC).

**Stack:** Laravel 13 · Livewire 4 · Tailwind CSS 4 + daisyUI 5 · Spatie Permission 8 · PostgreSQL 17 · Docker

## Menjalankan

Semua perintah PHP/Composer/Node dijalankan di dalam container.

```bash
cp .env.example .env
docker compose up -d                          # app (php-fpm), web (nginx), db (postgres)
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose run --rm node npm install
docker compose run --rm node npm run build    # atau: docker compose --profile dev up -d node (HMR)
```

Buka http://localhost:8080. Port bisa diubah lewat `APP_PORT`, `FORWARD_DB_PORT` (default 5433), `VITE_PORT`.

`vendor/` disimpan di named volume Docker karena bind mount dari drive Windows sangat lambat; container `app` otomatis menjalankan `composer install` bila volume masih kosong.

### Akun demo (seeder, khusus development)

| Role | Email | Kata sandi |
|---|---|---|
| Super Admin | superadmin@sirekam.test | password |
| Admin (pendaftaran) | admin@sirekam.test | password |
| Dokter | dokter@sirekam.test | password |
| Perekam Medis | rekammedis@sirekam.test | password |

### Test & format

```bash
docker compose exec app php artisan test      # memakai database sirekam_test
docker compose exec app vendor/bin/pint
```

## Deploy ke VPS (Docker)

Production berjalan di VPS bersama (`ichsnarrzq.my.id`) di belakang reverse proxy dan PostgreSQL milik repo `server-infra`:

```
internet ─443─> reverse-proxy-nginx ─> sirekam-nginx-prod (web) ─> sirekam-prod (app, PHP-FPM) ─> postgres-main
```

Stack `docker-compose.prod.yml` hanya berisi `app` (kode dan aset dibundel ke image) dan `web` (Nginx). TLS, sertifikat, dan database **tidak** didefinisikan di sini; keduanya dijangkau lewat network eksternal `app-network`. Tidak ada port host yang dibuka.

| Yang | Letak di VPS |
|---|---|
| Kode + `.env` | `/opt/app/sirekam` |
| Storage Laravel (log, cache) | `/opt/data/sirekam/storage` (milik UID 82) |
| Database | `sirekam` di `postgres-main`, user `sirekam` |
| Config proxy | `server-infra/reverse-proxy/conf.d/sirekam.conf` |

**Pemasangan pertama.** Record A `sirekam` di DNS `ichsnarrzq.my.id` harus sudah menunjuk ke IP VPS, lalu jalankan dari `server-infra`:

```bash
cd /opt/infra && git pull
bash scripts/11-sirekam.sh    # database, storage, sertifikat, reload proxy, build, migrasi
```

Script itu menyiapkan database dan user `sirekam`, folder storage, sertifikat Let's Encrypt, `.env` (password database, `APP_KEY`), lalu build dan migrasi. Pada database kosong ia mengisi role, izin, dan master data, lalu mencetak perintah membuat superadmin pertama. Kode diambil dengan `git clone` dari `GIT_BASE/sirekam.git`; bila belum ada repo di GitHub, salin source code ke `/opt/app/sirekam` (mis. lewat `scp`) sebelum menjalankan script.

**Update aplikasi:**

```bash
cd /opt/app/sirekam
git pull                # atau salin kode terbaru
bash deploy.sh          # build ulang image, jalankan container, migrasi database
```

`bash deploy.sh --seed` mengisi akun per role dan data demo berpassword `password`. Karena situsnya publik, pakai hanya untuk demo dan segera ganti password-nya.

## Arsitektur

```
Route ─► Controller (halaman + otorisasi) ─► Blade wrapper: index / create / edit / show
                                                  └─ <livewire:{modul}.table> / <livewire:{modul}.form>
Livewire Table/Form (state UI, validasi, otorisasi aksi)
   └─► DTO ─► Service (aturan bisnis modul) / UseCase (alur lintas modul)
                 └─► Action (operasi tunggal) ─► Repository (query Eloquent) ─► Model
```

| Lapisan | Lokasi | Tanggung jawab |
|---|---|---|
| Controller | `app/Http/Controllers` | Tipis: mengembalikan view; `ModuleController` memetakan aksi ke permission `{modul}.view/create/update` |
| Livewire | `app/Livewire/{Modul}/Table.php`, `Form.php` | Semua logika UI: pencarian, filter, sort, paginasi, validasi, modal hapus |
| DTO | `app/DTOs` | Data tervalidasi bertipe dari form ke service/use case |
| Service | `app/Services` | Aturan bisnis per modul (mis. pasien yang punya kunjungan tidak boleh dihapus) |
| UseCase | `app/UseCases` | `RegisterVisitUseCase`, `SaveMedicalRecordUseCase` (transaksi lintas modul) |
| Action | `app/Actions` | Penomoran No. RM/kunjungan (aman dari race condition), perubahan status kunjungan, login |
| Repository | `app/Repositories` | `BaseRepository`: search (termasuk kolom relasi), whitelist sort, filter, paginate |

### RBAC

Permission didefinisikan di `config/rbac.php` dengan format `{modul}.{aksi}` (contoh `patient.create`, `medical-record.update`). Role bawaan: `super-admin` (semua akses lewat `Gate::before`), `admin`, `dokter`, `perekam-medis`. Menambah modul cukup menambah entri di `config/rbac.php` lalu `php artisan db:seed --class=RolePermissionSeeder`; matriks hak akses di halaman Role ikut menyesuaikan.

### Komponen UI reusable (`resources/views/components/ui`)

`page-header`, `card`, `button`, `input`, `textarea`, `select`, `search-select` (statis & pencarian remote), `datepicker` (flatpickr, opsi jam), `radio-group`, `toggle`, `table`, `th` (sortable), `table-toolbar`, `filter-select`, `row-actions` (sadar permission), `confirm-modal`, `pagination`, `badge`, `stat`, `detail-list`, `detail-item`, `alert`, `toaster`.
