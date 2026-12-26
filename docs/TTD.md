# Backend Technical Design Document

Version: 0.1
Status: DRAFT
Baseline: PRD v2.2 dan CR-001

## Technology Stack

- PHP 8.3.x
- Laravel 13.x
- MySQL 8.4.x
- Laravel Sanctum
- Eloquent ORM
- REST API dan JSON
- PHPUnit

## Architecture

Modular Monolith dengan Layered Architecture.

### Request Flow

Frontend
-> API Route
-> Middleware
-> Form Request
-> Controller
-> Service
-> Eloquent Model
-> MySQL Database

API Resource digunakan untuk membentuk response yang dikirimkan kepada Frontend.

## Responsibilities

- Route: menentukan jalur akses API.
- Middleware: autentikasi, otorisasi, dan request processing.
- Form Request: validasi input.
- Controller: mengatur alur request dan response.
- Service: menjalankan aturan bisnis dan transaksi database.
- Model: mengelola data dan relasi Eloquent.
- Resource: membentuk representasi data API.

## API Architecture

- REST API dengan prefix /api/v1.
- Request dan response menggunakan JSON.
- Authentication menggunakan Laravel Sanctum.
- Authorization diterapkan pada Backend.
- Kontrak API mengikuti OpenAPI yang disepakati bersama.
- Endpoint dan payload yang belum disepakati tetap DRAFT.

## Business Modules

- Authentication and Authorization
- Master Data
- Inventory and Purchases
- Shift and Sales
- Cash and QRIS Payment
- Dashboard and Reports
- Additional P1 Features

## Data Integrity

- Stok tidak boleh negatif.
- Mutasi stok wajib memiliki sumber transaksi.
- Penerimaan dan penjualan menggunakan transaksi database.
- Idempotency mencegah transaksi ganda.
- Backend menentukan nominal transaksi final.
- Harga transaksi disimpan sebagai snapshot.
- QRIS pending memerlukan mekanisme reservasi stok.
- Webhook pembayaran wajib diverifikasi.
- QRIS tidak menambah kas fisik shift.

## Security

- Hash password dan validasi input.
- Authentication dan authorization pada Backend.
- Kredensial disimpan di environment.
- CORS menggunakan origin yang disetujui.
- Log tidak boleh mengandung password, token, atau secret key.

## Testing

- Unit Testing
- Feature Testing
- Database Integrity Testing
- API Integration Testing
- Payment Sandbox Testing
- User Acceptance Testing

Pengujian mengikuti Backend Master Test Plan v1.0.

## Open Decisions

- Detail database schema dan DECIMAL.
- Pembulatan nominal dan metode HPP.
- Detail autentikasi dan authorization.
- Mekanisme stock reservation.
- Scope idempotency.
- Midtrans Snap atau Core API.
- Payment status, webhook dan reconciliation.
- Expiration, cancellation dan refund.
- Konfigurasi staging dan CORS.

Keputusan terbuka diselesaikan sebelum implementasi
modul yang bergantung pada keputusan tersebut.


# Payment API Contract

Version: 0.1
Status: DRAFT
Baseline: PRD v2.2 dan CR-001

## Scope

- Cash dan QRIS merupakan metode pembayaran P0.
- Midtrans merupakan kandidat payment gateway.
- Sandbox merupakan environment awal.

## Required Capabilities

- Inisialisasi pembayaran.
- Verifikasi nominal oleh Backend.
- Identitas transaksi dan pembayaran.
- Dynamic QR Code.
- Pemeriksaan status pembayaran.
- Expiration dan cancellation.
- Webhook yang terverifikasi.
- Idempotency dan retry.
- Stock reservation dan release.
- Payment recovery dan reconciliation.
- Finalisasi transaksi dan struk setelah pembayaran sah.

## Open Decisions

- Pemilihan Midtrans Snap atau Core API.
- Endpoint, HTTP method dan payload.
- Representasi QR Code.
- Detail status dan transisi pembayaran.
- Struktur database pembayaran dan reservasi.
- Expiration, cancellation dan late payment.
- Refund serta biaya gateway.
- Kebijakan penutupan shift saat pembayaran pending.

## Security

- Server Key hanya tersedia pada Backend.
- Frontend tidak menentukan status pembayaran final.
- Webhook harus diverifikasi sebelum finalisasi.
- Pembayaran, transaksi dan perubahan stok tidak boleh tercatat ganda.
- QRIS tidak menambah kas fisik shift.

Kontrak final membutuhkan persetujuan kedua developer.
Belum ada endpoint payment yang dinyatakan READY.