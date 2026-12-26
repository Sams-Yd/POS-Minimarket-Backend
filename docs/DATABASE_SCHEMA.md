# Database Schema

Version: 0.1
Status: DRAFT
Database: pos_minimarket_v2
Engine: MySQL 8.4.x
Baseline: PRD v2.2 dan CR-001

## Entity Inventory

| Module | Entity | Purpose |
|---|---|---|
| Authentication | users | Akun dan role pengguna |
| Authentication | personal_access_tokens | Token Sanctum |
| Master Data | categories | Kategori produk |
| Master Data | units | Satuan produk |
| Master Data | suppliers | Supplier |
| Master Data | products | Data master produk |
| Inventory | purchases | Header penerimaan |
| Inventory | purchase_items | Detail penerimaan |
| Inventory | product_batches | Batch persediaan |
| Inventory | stock_movements | Riwayat mutasi stok |
| Stock Opname | stock_opnames | Header opname |
| Stock Opname | stock_opname_items | Detail opname |
| Stock Opname | stock_opname_batch_adjustments | Penyesuaian batch |
| Shift | shifts | Shift kasir |
| Sales | sales | Header penjualan |
| Sales | sale_items | Detail penjualan |
| Sales | sale_item_batch_allocations | Alokasi batch penjualan |
| Payment | payments | Pencatatan pembayaran |
| Returns | returns | Header retur |
| Returns | return_items | Detail retur |
| Settings | settings | Pengaturan toko |
| Audit | activity_logs | Riwayat aktivitas |

## Logical ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : categorizes
    UNITS ||--o{ PRODUCTS : measures
    SUPPLIERS ||--o{ PURCHASES : supplies
    USERS ||--o{ PURCHASES : records
    PURCHASES ||--o{ PURCHASE_ITEMS : contains
    PRODUCTS ||--o{ PURCHASE_ITEMS : purchased
    PRODUCTS ||--o{ PRODUCT_BATCHES : has
    PURCHASE_ITEMS ||--o{ PRODUCT_BATCHES : creates
    PRODUCTS ||--o{ STOCK_MOVEMENTS : records
    USERS ||--o{ STOCK_MOVEMENTS : performs
    USERS ||--o{ SHIFTS : opens
    SHIFTS ||--o{ SALES : contains
    SALES ||--o{ SALE_ITEMS : contains
    PRODUCTS ||--o{ SALE_ITEMS : sold
    SALES ||--o{ PAYMENTS : receives
    SALE_ITEMS ||--o{ SALE_ITEM_BATCH_ALLOCATIONS : allocates
    PRODUCT_BATCHES ||--o{ SALE_ITEM_BATCH_ALLOCATIONS : source
    STOCK_OPNAMES ||--o{ STOCK_OPNAME_ITEMS : contains
    STOCK_OPNAME_ITEMS ||--o{ STOCK_OPNAME_BATCH_ADJUSTMENTS : adjusts
    PRODUCT_BATCHES ||--o{ STOCK_OPNAME_BATCH_ADJUSTMENTS : affected
    RETURNS ||--o{ RETURN_ITEMS : contains
    USERS ||--o{ ACTIVITY_LOGS : performs
```

## Database Rules

- Primary key dan foreign key digunakan sesuai relasi.
- Kode produk dan nomor transaksi wajib unik.
- Barcode opsional dapat bernilai null.
- Kuantitas mendukung tiga angka desimal.
- Nilai uang menggunakan tipe presisi tetap.
- Stok produk dan sisa batch wajib konsisten.
- Proteksi stok negatif wajib diterapkan.
- Penerimaan dan transaksi penjualan bersifat atomik.
- Transaksi final tidak dihapus atau diedit langsung.
- Data master dengan histori transaksi dinonaktifkan.

## Payment Gateway

Cash dan QRIS merupakan kebutuhan P0.

Skema pembayaran harus mendukung:

- Identitas pembayaran.
- Referensi transaksi.
- Nominal pembayaran dari Backend.
- Status pembayaran dan status penjualan terpisah.
- Referensi payment provider.
- Pencegahan pembayaran ganda.
- Rekonsiliasi dan payment recovery.

Struktur tabel tambahan untuk reservasi stok,
idempotency, webhook, dan reconciliation tetap DRAFT.

## Migration Plan

| Phase | Target |
|---|---|
| B05 | Authentication dan Authorization |
| B06 | Master Data |
| B07 | Inventory dan Batch |
| B08 | Shift, Sales, Cash dan QRIS |
| B10 | Additional P1 Features |

## Open Decisions

- Nama dan tipe kolom final.
- Precision dan scale DECIMAL.
- Detail foreign key dan constraint.
- Detail relasi transaksi retur.
- Metode HPP dan pembulatan.
- Stock reservation schema.
- Status pembayaran dan transisinya.
- Idempotency dan webhook storage.

ERD ini merupakan rancangan relasi logis, bukan schema
fisik final atau migration yang siap dijalankan.