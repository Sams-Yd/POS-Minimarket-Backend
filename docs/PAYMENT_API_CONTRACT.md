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