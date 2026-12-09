# Pemrograman Web Service — Tugas 1 & 2 (REST API Wilayah)

- **Nama:** M. Taufik Zikri
- **NIM:** 24010110094

## Perhitungan Nomor Provinsi
- **Rumus:** `(dua digit terakhir NIM mod 38) + 1`
- **Perhitungan:** `(94 mod 38) + 1 = 18 + 1 = 19`
- **Provinsi:** Nomor 19 — **Nusa Tenggara Timur** (Kode Kemendagri: `53`, Kode Provinsi: `NTT`)

## Daftar Endpoint API

### City (`/api/cities`)
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/cities` | Daftar semua kota/kabupaten (paginasi 10, urut `code`) |
| `GET` | `/api/provinces/{province}/cities` | Daftar kota/kabupaten berdasarkan provinsi |
| `GET` | `/api/cities/{city}` | Detail kota/kabupaten beserta data `province` |
| `POST` | `/api/cities` | Tambah data kota/kabupaten baru |
| `PUT` / `PATCH` | `/api/cities/{city}` | Ubah data kota/kabupaten |
| `DELETE` | `/api/cities/{city}` | Hapus data kota/kabupaten (soft delete, `409` jika masih punya kecamatan) |

### District (`/api/districts`)
| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| `GET` | `/api/districts` | Daftar semua kecamatan (paginasi 10, urut `code`) |
| `GET` | `/api/cities/{city}/districts` | Daftar kecamatan berdasarkan kota/kabupaten |
| `GET` | `/api/districts/{district}` | Detail kecamatan beserta data `city` |
| `POST` | `/api/districts` | Tambah data kecamatan baru |
| `PUT` / `PATCH` | `/api/districts/{district}` | Ubah data kecamatan |
| `DELETE` | `/api/districts/{district}` | Hapus data kecamatan (soft delete) |