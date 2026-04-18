# CLT Toolbox Feature Test Submission

Yth. reviewer,

Perkenalkan, saya **Dicky Zulkarnaen**. Terima kasih atas kesempatan yang telah diberikan untuk mengerjakan technical assignment ini.

Repository ini berisi implementasi aplikasi **CLT Toolbox** untuk mengelola data **Supplier**, **CLT Layup**, dan **CLT Layer** dalam satu alur kerja yang terstruktur. Dalam pengerjaan ini saya berusaha menjaga tiga hal utama: alur data yang jelas, antarmuka yang konsisten, dan codebase yang tetap rapi saat fiturnya mulai bertambah.

README ini saya susun agar mudah dipahami oleh reviewer dari sisi bisnis maupun teknis. Di dalamnya ada penjelasan mengenai fitur yang sudah selesai, arsitektur aplikasi, alur import/export, strategi conflict resolution, cara menjalankan project, serta ringkasan automated testing.

## Ringkasan Hasil Pengerjaan

Fitur yang sudah saya implementasikan:

- CRUD **Suppliers**
- CRUD **CLT Layups** yang berada di bawah Supplier
- CRUD **CLT Layers** yang berada di bawah Layup
- Export data per supplier dalam format **JSON** dan **CSV**
- Import data per supplier dalam format **JSON**
- Deteksi conflict sesuai aturan assignment
- Empat strategi conflict resolution:
  - **Manual Review**
  - **Overwrite Existing**
  - **Skip Conflicts**
  - **Reject Entire Import**
- Manual conflict review dalam bentuk **popup modal** yang tetap konsisten dengan UI dashboard
- Repository pattern dan service layer
- Binding interface melalui service provider
- Form Request validation
- Policy-based authorization
- Scoped route model binding
- Unit test dan feature test

Tambahan improvement yang saya sertakan:

- tampilan dashboard konsisten di seluruh halaman, termasuk halaman login
- breadcrumb untuk halaman selain dashboard
- visualisasi struktur layup berdasarkan layer yang tersimpan
- popup import yang tetap berada di halaman supplier
- feedback hasil import yang dibedakan per strategi

## Preview Aplikasi

Demo video:

[Tonton Demo Aplikasi di YouTube](https://youtu.be/l9BT5_Qa7Qs?feature=shared)

### Dashboard / Supplier Workspace

![Dashboard Preview](./Dashboard.png)

### Layup Detail & Structure Visualizer

![Layup Preview](./LayUP.png)

### Manual Review Conflict

![Manual Review Conflict - Overview](./conflictrev1.png)

![Manual Review Conflict - Comparison](./conflictrev2.png)

## Struktur Data

Relasi data utama pada aplikasi ini mengikuti hierarki:

`Supplier -> Layups -> Layers`

Artinya:

- satu **Supplier** dapat memiliki banyak **Layup**
- satu **Layup** hanya dimiliki oleh satu **Supplier**
- satu **Layup** dapat memiliki banyak **Layer**
- satu **Layer** hanya dimiliki oleh satu **Layup**

ERD yang digunakan:

![ERD](./erd-new.png)

Tabel utama:

- `suppliers`
  - `id`
  - `name`
- `clt_layups`
  - `id`
  - `supplier_id`
  - `name`
- `clt_layers`
  - `id`
  - `layup_id`
  - `layer_order`
  - `thickness`
  - `width`
  - `angle`

## Fitur Utama

### 1. Supplier Management

Halaman supplier menjadi root dari seluruh data. Dari sini user dapat:

- melihat daftar supplier
- menambah supplier baru
- mengubah supplier
- menghapus supplier
- membuka detail supplier untuk mengelola layup

### 2. Layup Management

Di halaman detail supplier, user dapat:

- melihat semua layup milik supplier tersebut
- menambah layup baru
- mengubah data layup
- menghapus layup
- masuk ke halaman detail layup untuk mengelola layer

### 3. Layer Management

Di halaman detail layup, user dapat:

- melihat komposisi layer
- menambah layer berdasarkan `layer_order`
- mengubah `thickness`, `width`, dan `angle`
- menghapus layer
- melihat visualisasi struktur layup berdasarkan susunan layer yang ada

### 4. Export by Supplier

Export dilakukan dari halaman supplier. Sistem menyiapkan dua format:

- **JSON**
  - cocok untuk backup data
  - cocok untuk import ulang
  - mempertahankan struktur nested `supplier -> layups -> layers`
- **CSV**
  - cocok untuk audit cepat
  - mudah dibuka di spreadsheet
  - setiap baris merepresentasikan satu layer

Data yang ikut dalam export:

- informasi supplier
- seluruh layup milik supplier
- seluruh layer yang berada di dalam setiap layup

### 5. Import by Supplier

Import dilakukan dari halaman detail supplier melalui modal. Flow-nya sebagai berikut:

1. user memilih file JSON
2. sistem melakukan parsing dan normalisasi payload
3. sistem mencocokkan layup berdasarkan nama
4. sistem memeriksa kemungkinan conflict pada layer
5. user memilih strategi penyelesaian conflict
6. sistem menjalankan import sesuai keputusan tersebut

## Rules Conflict Detection

Aturan conflict yang saya terapkan mengikuti brief assignment.

### Layup-Level Matching

Jika dalam supplier yang sama sudah ada layup dengan **nama yang sama**, maka layup tersebut dianggap sebagai kandidat record yang sama. Sistem tidak akan langsung membuat layup baru.

### Layer-Level Conflict

Conflict dianggap terjadi bila:

- pada layup yang sama terdapat layer dengan `layer_order` yang sama
- lalu salah satu atau lebih dari nilai berikut berbeda:
  - `thickness`
  - `width`
  - `angle`

## Strategi Conflict Resolution

Sistem mendukung empat strategi conflict resolution.

### 1. Manual Review

Strategi ini memberi kontrol penuh kepada user. Ketika conflict ditemukan:

- sistem membuka popup manual review
- existing record dan incoming record ditampilkan berdampingan
- field yang berbeda ditandai
- JSON path juga ditampilkan agar reviewer tahu bagian payload mana yang menimbulkan conflict
- user dapat memilih:
  - **Keep Existing**
  - **Accept Incoming**

Strategi ini paling cocok saat user ingin meninjau conflict satu per satu.

### 2. Overwrite Existing

Jika conflict ditemukan, data incoming akan menggantikan data existing.

Strategi ini cocok jika file import dianggap sebagai sumber data terbaru.

### 3. Skip Conflicts

Jika conflict ditemukan, data existing tetap dipertahankan dan hanya data yang tidak conflict yang akan di-import.

Strategi ini cocok jika data yang sudah ada dianggap lebih terpercaya.

### 4. Reject Entire Import

Jika ada conflict, seluruh import dibatalkan. Sistem menampilkan ringkasan conflict tanpa menyimpan perubahan apa pun.

Strategi ini cocok jika integritas data harus dijaga secara ketat dan tidak boleh ada perubahan parsial.

## Format Data

### Contoh JSON Export

```json
{
  "supplier": {
    "id": 1,
    "name": "Nordic Timber Co."
  },
  "exported_at": "2026-04-18T10:00:00+00:00",
  "layups": [
    {
      "id": 1,
      "name": "Standard 3-Ply Wall",
      "layers": [
        {
          "id": 1,
          "layer_order": 1,
          "thickness": 40,
          "width": 1200,
          "angle": 0
        }
      ]
    }
  ]
}
```

### Kolom CSV Export

CSV export menggunakan struktur flat dengan kolom berikut:

- `exported_at`
- `supplier_id`
- `supplier_name`
- `layup_id`
- `layup_name`
- `layer_id`
- `layer_order`
- `thickness`
- `width`
- `angle`

### Contoh JSON Import

```json
{
  "supplier": {
    "name": "Nordic Timber Co."
  },
  "layups": [
    {
      "name": "Standard 3-Ply Wall",
      "layers": [
        { "layer_order": 1, "thickness": 40, "width": 1200, "angle": 0 },
        { "layer_order": 2, "thickness": 20, "width": 1200, "angle": 90 }
      ]
    }
  ]
}
```

Catatan:

- import selalu berjalan di dalam context supplier yang sedang dibuka
- nama supplier pada payload disimpan sebagai informasi tambahan
- pencocokan data dilakukan pada layup dan layer di bawah supplier aktif

## Contoh File Import untuk Review Conflict

Saya juga menyiapkan file contoh import di folder berikut:

`examples/imports/massivwood-ltd/`

Isi folder tersebut:

- `manual-review-conflict.json`
- `overwrite-conflict.json`
- `skip-conflict.json`
- `reject-conflict.json`

File-file ini bisa langsung dipakai untuk mendemokan masing-masing strategi conflict resolution pada supplier **MassivWood Ltd.** hasil seeding.

## Arsitektur Aplikasi

Saya membagi tanggung jawab aplikasi agar tetap mudah dibaca dan mudah dimaintenance saat fitur bertambah.

### Presentation Layer

Berisi view dan komponen antarmuka:

- `resources/views/...`
- Blade components
- `public/css/dashboard.css`
- `public/js/dashboard.js`

Layer ini bertanggung jawab untuk menampilkan data dan menjaga konsistensi pengalaman pengguna.

### HTTP Layer

Berisi:

- `app/Http/Controllers/...`
- `app/Http/Requests/...`

Tugas utamanya menerima request, menjalankan validasi, lalu meneruskan proses ke service yang tepat.

### Service Layer

Berisi:

- `app/Services/SupplierService.php`
- `app/Services/LayupService.php`
- `app/Services/LayerService.php`
- `app/Services/SupplierImportService.php`
- `app/Services/SupplierExportService.php`
- `app/Services/DashboardService.php`

Service layer saya gunakan untuk menaruh business logic agar controller tetap ringan dan tidak mencampur bisnis logic dan data pada controller.

### Repository Layer

Berisi:

- `app/Contracts/Repositories/...`
- `app/Repositories/...`

Tujuannya memisahkan data access dari business logic. Binding interface dilakukan melalui:

- `app/Providers/RepositoryServiceProvider.php`

### Domain Layer

Berisi model utama:

- `app/Models/Supplier.php`
- `app/Models/CltLayup.php`
- `app/Models/CltLayer.php`

Layer ini mendefinisikan relasi dan struktur data utama aplikasi.

### Security Layer

Keamanan aplikasi ditangani menggunakan:

- authentication dari Laravel Breeze
- policy untuk Supplier, Layup, dan Layer
- middleware auth

### Testing Layer

Testing dibagi menjadi:

- `tests/Unit/...`
- `tests/Feature/...`

## Alur Singkat

Secara sederhana, alur aplikasi berjalan seperti ini:

```text
View / Form
-> Controller
-> Form Request Validation
-> Service
-> Repository Interface
-> Repository Implementation
-> Model / Database
-> Response / View / Download
```

Pola ini membantu saya menjaga agar:

- controller tetap ringan
- query database tidak bercampur dengan role logic bisnis
- logic lebih mudah diuji
- codebase lebih mudah dikembangkan

## Cara Menjalankan Project

### Kebutuhan Minimum

Pastikan environment lokal memiliki:

- PHP 8.2+
- Composer
- Node.js
- NPM
- MySQL atau SQLite

### 1. Clone Repository

```bash
git clone <repository-url>
cd candidate-test
```

### 2. Install Dependency

```bash
composer install
npm install
```

### 3. Siapkan File Environment

Linux / macOS:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Atur Database

Contoh konfigurasi MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=candidate_test
DB_USERNAME=root
DB_PASSWORD=
```

Jika menggunakan Laragon, konfigurasi di atas biasanya sudah cukup dan tinggal menyesuaikan nama database.

### 6. Migrasi dan Seeder

```bash
php artisan migrate --seed
```

Seeder akan membuat:

- user demo
- supplier demo
- layup demo
- layer demo

### 7. Jalankan Aplikasi

Mode development:

```bash
npm run dev
php artisan serve
```

Atau build asset terlebih dahulu:

```bash
npm run build
php artisan serve
```

## Akun Demo

Setelah seeder dijalankan, login dapat menggunakan:

- **Email:** `admin@example.com`
- **Password:** `password`

## Ringkasan Cara Pakai

### Login

- buka halaman login
- gunakan akun demo atau akun yang sudah terdaftar

### Mengelola Supplier

- buka menu **Suppliers**
- tambah supplier baru
- edit atau hapus supplier sesuai kebutuhan

### Mengelola Layup

- buka detail supplier
- klik **Add Layup**
- isi nama layup

### Mengelola Layer

- buka detail layup
- tambah layer sesuai urutan
- isi `layer_order`, `thickness`, `width`, dan `angle`

### Export

- buka detail supplier
- pilih **Export JSON** untuk struktur nested lengkap
- pilih **Export CSV** untuk versi flat per layer

### Import

- buka detail supplier
- klik **Import JSON**
- upload file JSON
- pilih strategi conflict yang diinginkan
- jika memilih **Manual Review**, review conflict satu per satu di popup

## Automated Testing

Semua automated test dapat dijalankan dengan:

```bash
php artisan test
```

Status terakhir saat saya verifikasi:

- **51 tests passed**
- **157 assertions**

### Unit Test yang Paling Penting

| Unit Test | Fokus Pengujian | Tujuan |
| --- | --- | --- |
| `SupplierImportServiceTest` | validasi payload, deteksi conflict, manual resolution, default keep existing | memastikan proses import aman dan sesuai aturan bisnis |
| `SupplierExportServiceTest` | struktur export JSON, flattening CSV, serta urutan data | memastikan hasil export konsisten |
| `EloquentSupplierRepositoryTest` | filtering dan pagination supplier | memastikan data supplier yang ditampilkan sesuai query |
| `DashboardNavigationTest` | state menu aktif berdasarkan route | memastikan navigasi tetap konsisten di setiap halaman |

### Feature Test yang Paling Penting

| Feature Test | Fokus Pengujian | Tujuan |
| --- | --- | --- |
| `SupplierCrudTest` | create, update, delete supplier | memastikan parent entity berjalan baik |
| `LayupLayerCrudTest` | CRUD layup dan layer | memastikan hierarki `Supplier -> Layup -> Layer` benar-benar bekerja |
| `SupplierImportExportTest` | export JSON, export CSV, import overwrite, reject conflict, manual review popup | memastikan alur pertukaran data paling krusial berjalan aman |
| `ProfileTest` | update profile dan delete account | memastikan area akun tetap berfungsi setelah integrasi UI dashboard |
| `AuthenticationTest` | login dan logout | memastikan akses sistem hanya untuk user yang valid |

## Catatan untuk Reviewer

Jika ingin menguji flow paling penting dengan cepat, saya sarankan urutannya seperti ini:

1. Login dengan akun demo
2. Buka menu **Suppliers**
3. Buat supplier baru
4. Tambahkan layup dan beberapa layer
5. Export supplier ke JSON dan CSV
6. Gunakan file contoh dari folder `examples/imports/massivwood-ltd`
7. Coba keempat strategi conflict resolution

## Penutup

Terima kasih atas waktu dan perhatian reviewer dalam meninjau submission ini.

Saya berharap implementasi ini dapat memberikan gambaran yang cukup jelas tentang cara saya bekerja: menjaga struktur tetap rapi, memahami alur data dengan baik, dan berusaha membuat aplikasi yang nyaman digunakan sekaligus mudah dimaintenance.

Hormat saya,  
**Dicky Zulkarnaen**
