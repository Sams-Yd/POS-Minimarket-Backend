# Authentication & Authorization API Contract

## 1. Document Information

- Project: POS Minimarket Backend
- PRD: v2.2
- Change Request: CR-001
- Phase: B05 — Authentication & Authorization
- API Version: v1
- Authentication: Laravel Sanctum
- Status: DRAFT — PENDING FRONTEND APPROVAL

## 2. Base URL

### Local Development

http://127.0.0.1:8000/api/v1

### Railway Staging

https://pos-minimarket-backend-production.up.railway.app/api/v1

Staging authentication deployment: PENDING.

## 3. Authentication Method

- Login menggunakan username dan password.
- Authentication menggunakan Sanctum Bearer Token.
- Token disimpan dalam memory browser pada MVP.
- Token tidak disimpan dalam localStorage atau sessionStorage.
- Logout mencabut token yang digunakan pada request.
- Token kedaluwarsa tidak dapat digunakan kembali.
- Akun tidak aktif tidak diperbolehkan mengakses API.

## 4. User Roles

| Role | Identifier |
|---|---|
| Administrator | admin |
| Kasir | kasir |

Authorization diperiksa oleh Backend menggunakan Role Middleware.

Frontend role guard tidak menggantikan Backend authorization.

## 5. Login

POST /auth/login

Authentication: Not Required

### Request Headers

Accept: application/json
Content-Type: application/json

### Request Body

```json
{
  "username": "admin_demo",
  "password": "<PASSWORD>"
}
```

### Validation

| Field | Type | Rules |
|---|---|---|
| username | string | required, max:64 |
| password | string | required, max:255 |

### Success Response

HTTP 200 OK

```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin Demo",
      "username": "admin_demo",
      "email": "admin@example.test",
      "role": "admin",
      "is_active": true
    },
    "token": "<ACCESS_TOKEN>",
    "token_type": "Bearer",
    "expires_at": "2026-12-28T06:00:00+00:00"
  }
}
```

## 6. Get Authenticated Profile

GET /auth/me

Authentication: Required

### Request Headers

Accept: application/json
Authorization: Bearer <ACCESS_TOKEN>

### Success Response

HTTP 200 OK

```json
{
  "success": true,
  "message": "Data pengguna berhasil ditampilkan.",
  "data": {
    "id": 1,
    "name": "Admin Demo",
    "username": "admin_demo",
    "email": "admin@example.test",
    "role": "admin",
    "is_active": true
  }
}
```

## 7. Logout

POST /auth/logout

Authentication: Required

### Request Headers

Accept: application/json
Authorization: Bearer <ACCESS_TOKEN>

### Success Response

HTTP 200 OK

```json
{
  "success": true,
  "message": "Logout berhasil.",
  "data": null
}
```

Token yang digunakan untuk logout tidak dapat digunakan kembali.

## 8. HTTP Status Codes

| Status | Description |
|---|---|
| 200 | Request berhasil |
| 401 | Kredensial salah atau token tidak valid |
| 403 | Akses ditolak atau akun tidak aktif pada protected endpoint |
| 422 | Request validation gagal |
| 429 | Rate limit terlampaui |
| 500 | Internal server error |

Contoh response menggunakan data ilustrasi.
Frontend menggunakan HTTP status dan struktur response,
bukan mencocokkan teks message secara mutlak.

## 9. Rate Limiting

| Configuration | Initial Value |
|---|---|
| Username and IP Limit | 5 requests/minute |
| IP Limit | 30 requests/minute |
| HTTP Status | 429 |
| Retry Header | Retry-After |

Rate limiting berlaku pada endpoint login.

Konfigurasi ini merupakan baseline development
dan masih dapat disempurnakan.

## 10. Frontend Integration Rules

- Login menggunakan endpoint POST /auth/login.
- Simpan access token dalam memory browser.
- Sertakan Bearer Token pada protected request.
- Gunakan GET /auth/me untuk mendapatkan profile.
- Gunakan role admin atau kasir untuk navigasi.
- HTTP 401 memerlukan penanganan autentikasi ulang.
- HTTP 403 menampilkan pesan akses ditolak.
- HTTP 422 menampilkan validation errors.
- HTTP 429 menangani pembatasan request.
- Logout menghapus token dari memory browser.
- Jangan mencatat password atau token ke console log.

## 11. Security Requirements

- HTTPS wajib pada staging.
- APP_DEBUG=false pada staging.
- Password disimpan menggunakan hashing.
- Password tidak dikembalikan melalui API.
- Token tidak dicatat pada request logger.
- Credentials tidak disimpan pada repository Public.
- Backend merupakan sumber kebenaran authorization.
- Role dan status akun diperiksa pada protected endpoint.

## 12. Open Decisions

- Final token expiration policy: OPEN.
- Session persistence beyond memory-based MVP: OPEN.
- Rate limit production configuration: OPEN.
- Railway proxy and client IP verification: PENDING.
- Final frontend integration acceptance: PENDING.

## 13. Testing Status

| Testing | Status |
|---|---|
| Manual Authentication Testing | 7/7 PASS |
| Role Authorization Testing | 8/8 PASS |
| Rate Limiting Testing | 4/4 PASS |
| Authentication Regression Testing | 9/9 PASS |
| Staging Authentication Testing | NOT RUN |
| Frontend Integration Testing | NOT RUN |
| Integration Gate IG-01 | PENDING |

## 14. Change Request Preservation

CR-001 remains applicable.

- Cash: P0.
- QRIS: P0.
- FR-26: P0.
- UAT-18: Mandatory P0.
- Payment API Contract: DRAFT.
- Payment Testing: 28 NOT RUN.

B05 does not finalize any outstanding payment decisions.