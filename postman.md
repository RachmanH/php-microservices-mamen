# Dokumentasi Postman

Dokumen ini berisi koleksi Postman untuk menguji API Gateway pada proyek PHP Microservices MySQL.

## File Koleksi

Impor file berikut ke Postman:

- [php-microservices-mysql.postman_collection.json](php-microservices-mysql.postman_collection.json)

## Cara Import

1. Buka Postman.
2. Klik **Import**.
3. Pilih file `php-microservices-mysql.postman_collection.json`.
4. Setelah impor, pastikan environment variable `base_url` bernilai `http://localhost:8000`.

## Endpoint Yang Dicakup

Semua request mengarah ke API Gateway.

| Kelompok | Endpoint |
|---|---|
| Gateway | `GET /` |
| Gateway | `GET /status` |
| Gateway | `GET /summary` |
| User | `GET /users` |
| User | `GET /users/detail?id=1` |
| User | `POST /users` |
| Product | `GET /products` |
| Product | `GET /products/detail?id=1` |
| Product | `POST /products` |
| Order | `GET /orders` |
| Order | `GET /orders/detail?id=1` |
| Order | `POST /orders` |
| Order | `POST /orders/update-status` |

## Contoh Request Body

### 1. Tambah User

```json
{
  "name": "Rina Maharani",
  "email": "rina@example.com"
}
```

### 2. Tambah Product

```json
{
  "name": "Webcam 4K",
  "price": 950000,
  "stock": 8
}
```

### 3. Buat Order

```json
{
  "user_id": 1,
  "product_id": 1,
  "quantity": 2
}
```

### 4. Update Status Order

```json
{
  "order_id": 1,
  "status": "PAID"
}
```

## Contoh Output

### GET `/`

```json
{
  "service": "API Gateway",
  "message": "Gateway aktif",
  "available_endpoints": [
    "/users",
    "/users/detail?id=1",
    "/products",
    "/products/detail?id=1",
    "/orders",
    "/orders/detail?id=1",
    "/orders/update-status",
    "/summary",
    "/status"
  ]
}
```

### GET `/users`

```json
{
  "service": "User Service",
  "data": [
    {
      "id": 1,
      "name": "Budi Santoso",
      "email": "budi@example.com",
      "created_at": "2026-05-07 08:42:06"
    },
    {
      "id": 2,
      "name": "Siti Aminah",
      "email": "siti@example.com",
      "created_at": "2026-05-07 08:42:06"
    }
  ]
}
```

### POST `/users`

```json
{
  "message": "User berhasil dibuat",
  "data": {
    "id": 3,
    "name": "Rina Maharani",
    "email": "rina@example.com"
  }
}
```

### GET `/products`

```json
{
  "service": "Product Service",
  "data": [
    {
      "id": 1,
      "name": "Laptop Lenovo ThinkPad",
      "price": 8500000,
      "stock": 10,
      "created_at": "2026-05-07 08:42:06"
    },
    {
      "id": 2,
      "name": "Mouse Wireless Logitech",
      "price": 175000,
      "stock": 50,
      "created_at": "2026-05-07 08:42:06"
    },
    {
      "id": 3,
      "name": "Keyboard Mechanical",
      "price": 450000,
      "stock": 25,
      "created_at": "2026-05-07 08:42:06"
    }
  ]
}
```

### POST `/products`

```json
{
  "message": "Produk berhasil dibuat",
  "data": {
    "id": 4,
    "name": "Webcam 4K",
    "price": 950000,
    "stock": 8
  }
}
```

### POST `/orders`

```json
{
  "message": "Order berhasil dibuat",
  "data": {
    "id": 3,
    "user": {
      "id": 1,
      "name": "Budi Santoso",
      "email": "budi@example.com"
    },
    "product": {
      "id": 1,
      "name": "Laptop Lenovo ThinkPad",
      "price": 8500000,
      "stock": 10,
      "created_at": "2026-05-07 08:42:06"
    },
    "quantity": 2,
    "status": "PENDING",
    "stock_update": {
      "product_id": 1,
      "old_stock": 10,
      "new_stock": 8
    }
  }
}
```

### GET `/status`

```json
{
  "service": "API Gateway",
  "status": {
    "user_service": "running",
    "product_service": "running",
    "order_service": "running"
  }
}
```

## Catatan Penting

- Jalankan semua service terlebih dahulu sebelum menguji dari Postman.
- Jika endpoint `localhost:8000/users` gagal, pastikan User Service berjalan di port 8001.
- Jika endpoint `localhost:8000/products` gagal, pastikan Product Service berjalan di port 8002.
- Jika endpoint `localhost:8000/orders` gagal, pastikan Order Service berjalan di port 8003.
