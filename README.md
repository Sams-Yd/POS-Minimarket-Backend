# POS Minimarket Backend

REST API backend untuk Sistem Point of Sale dan Manajemen Inventori Minimarket Berbasis Web.

Proyek ini dikembangkan sebagai bagian dari mata kuliah Proyek 3 Program Studi D4 Teknik Informatika, Universitas Logistik dan Bisnis Internasional.

## Project Overview

POS Minimarket merupakan sistem terintegrasi yang dirancang untuk mendukung pengelolaan transaksi penjualan, persediaan barang, operasional kasir, pembayaran, dan laporan minimarket.

Backend dikembangkan sebagai REST API yang terpisah dari aplikasi Frontend.

## Project Team

| Developer | Role |
| --- | --- |
| Samshi Yudha Pratama | Backend Developer |
| Mochhammad Raihan Hamdan | Frontend Developer |

## Technology Stack

| Technology | Version / Purpose |
| --- | --- |
| PHP | 8.3.x |
| Laravel | 13.x |
| MySQL | 8.4.x |
| Composer | PHP Dependency Manager |
| Laravel Sanctum | Planned Authentication |
| PHPUnit | Automated Testing |
| OpenAPI | Planned API Documentation |
| Postman | API Testing |
| Git & GitHub | Version Control |
| Laragon | Local Development Environment |

## Planned Features

- Authentication and Authorization
- Role Admin dan Kasir
- Master Data Management
- Product and Inventory Management
- Purchase and Stock Receiving
- Batch and Expiry Management
- Cashier Shift Management
- Sales Transaction
- Cash Payment
- QRIS Payment Gateway
- Dashboard and Reports

Implementasi fitur dilakukan secara bertahap. Fitur yang tercantum di atas merupakan ruang lingkup pengembangan dan belum seluruhnya tersedia.

## Architecture

Backend menggunakan pendekatan Modular Monolith dengan Layered Architecture pada tingkat perencanaan.

Alur komunikasi sistem:

Frontend React
    -> REST API Laravel
    -> MySQL Database

Frontend tidak mengakses database secara langsung.

## Getting Started

### Prerequisites

Pastikan teknologi berikut sudah tersedia:

- PHP 8.3 atau lebih tinggi
- Composer
- MySQL 8.4.x
- Git

### Installation

Instruksi clone dapat digunakan setelah source code pertama tersedia pada repository.

1. Clone repository.

   ```bash
   git clone https://github.com/Sams-Yd/POS-Minimarket-Backend.git
   cd POS-Minimarket-Backend
   ```

2. Install PHP dependencies.

   ```bash
   composer install
   ```

3. Create local environment configuration.

   Windows PowerShell:

   ```powershell
   if (-not (Test-Path ".env")) {
       Copy-Item ".env.example" ".env"
   }
   ```

4. Generate application key jika APP_KEY masih kosong.

   ```bash
   php artisan key:generate
   ```

### Database Configuration

Buat database MySQL baru khusus project ini.

```sql
CREATE DATABASE pos_minimarket_v2
CHARACTER SET utf8mb4
COLLATE utf8mb4_0900_ai_ci;
```

Sesuaikan konfigurasi database pada file `.env`.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_minimarket_v2
DB_USERNAME=root
DB_PASSWORD=
```

Gunakan username dan password sesuai environment lokal masing-masing.

Pastikan koneksi mengarah ke database project baru, bukan database proyek lain, sebelum menjalankan migration.

```bash
php artisan migrate
```

### Run Development Server

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Access the local application:

http://127.0.0.1:8000

Server tersebut hanya diperuntukkan bagi local development.

## API Documentation

Planned API version:

```text
/api/v1
```

Dokumentasi endpoint, request, response, authentication, dan OpenAPI Contract akan disusun pada phase pengembangan terkait.

Status API Contract: DRAFT.

## Development Roadmap

| Phase | Description | Status |
| --- | --- | --- |
| B01 | Project Planning | Completed |
| B02 | Project Setup | In Progress |
| B03 | Backend Architecture & API Contract | Pending |
| B04 | Staging Preparation | Pending |
| B05 | Authentication & Authorization | Pending |
| B06 | Master Data | Pending |
| B07 | Inventory | Pending |
| B08 | Shift, Sales & Payment | Pending |
| B09 | Dashboard & Reports | Pending |
| B10 | Additional Features | Pending |
| B11 | Testing & Release | Pending |

## Project Baseline

- PRD Version: v2.2
- Change Request: CR-001
- Backend Master Roadmap: v1.1
- Development Strategy: Clean Start with Legacy Reference
- Architecture: Modular Monolith & Layered Architecture
- MVP Priority: P0
- Payment Methods: Cash and QRIS
- Payment Gateway Candidate: Midtrans
- Payment Environment: Sandbox

Keputusan teknis yang belum final tetap OPEN atau DRAFT sampai disetujui pada phase terkait.

## Repository

Backend:

https://github.com/Sams-Yd/POS-Minimarket-Backend

Frontend:

https://github.com/rayhanhamdan/POS-Minimarket-Frontend

## Branching Strategy

Target branching strategy:

| Branch | Purpose |
| --- | --- |
| main | Stable version |
| develop | Development integration |
| feature/* | Feature development |

## Security

- Jangan mengunggah file .env ke repository.
- Gunakan .env.example sebagai template konfigurasi.
- Jangan menyimpan password, API key, token, atau credential di source code.
- Application key dibuat pada masing-masing environment.
- Server Key payment gateway dikelola oleh Backend.
- Debug mode hanya digunakan pada development lokal.
- Database access harus dibatasi sesuai kebutuhan environment.
- Kredensial dan konfigurasi staging maupun production dikelola secara terpisah.

## Testing

Automated testing akan dilaksanakan secara bertahap sesuai Backend Master Test Plan.

Saat ini project berada pada tahap persiapan fondasi pengembangan. Belum terdapat klaim bahwa seluruh automated test, integration test, atau UAT telah berhasil.

## Deployment

Backend direncanakan untuk deployment online dengan Railway sebagai kandidat hosting.

Konfigurasi hosting, environment variables, CORS, dan deployment akan diselesaikan pada phase terkait.

## Project Status

Status: Under Development.

Scope MVP, API Contract, dan integrasi Frontend-Backend mengikuti PRD serta persetujuan kedua developer.

## Author

Samshi Yudha Pratama

Backend Developer — POS Minimarket