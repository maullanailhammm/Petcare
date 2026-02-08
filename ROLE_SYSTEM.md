# 🔐 ROLE & HAK AKSES - PET CARE UAP

## 📋 Overview
Sistem PetCare memiliki 2 role utama: **Admin** dan **User** dengan hak akses yang berbeda.

---

## 👑 ROLE: ADMIN

### Deskripsi
Admin adalah pengelola sistem Pet Care (owner/staff) yang memiliki akses penuh ke semua fitur.

### ✅ Hak Akses Admin

#### 1. Manajemen Data Master
- **CRUD Services**
  - ✅ Tambah layanan baru (Grooming, Vaksinasi, dll)
  - ✅ Edit harga dan deskripsi layanan
  - ✅ Aktifkan/nonaktifkan layanan
  - ✅ Hapus layanan
  - **Endpoint**: `/api/admin/services/*`

#### 2. Manajemen Pets
- ✅ Melihat **semua pet** dari **semua user**
- ✅ Update status pet (pending, in_progress, done, canceled)
- ✅ Hapus pet
- **Endpoint**: `/api/pets/*`

#### 3. Manajemen Appointments
- ✅ Melihat **semua appointment** dari **semua user**
- ✅ Update status appointment
- ✅ Edit atau hapus appointment
- **Endpoint**: `/api/appointments/*`

#### 4. Dashboard Admin
- ✅ Badge "Admin" dengan crown icon
- ✅ Section "Services Management" (khusus admin)
- ✅ Total pet dari semua user
- ✅ Total appointment dari semua user

### ❌ Pembatasan Admin
- ❌ Login tanpa JWT token (harus autentikasi)

---

## 👤 ROLE: USER

### Deskripsi
User adalah pelanggan Pet Care yang hanya bisa mengelola data miliknya sendiri.

### ✅ Hak Akses User

#### 1. Data Milik Sendiri
- ✅ **CRUD Pet** - Hanya pet yang `user_id` sesuai dengan user login
- ✅ **CRUD Appointment** - Hanya appointment yang dibuat sendiri
- ✅ Melihat daftar service (read-only)

#### 2. Proteksi Data
- ✅ User **TIDAK bisa** melihat pet user lain
- ✅ User **TIDAK bisa** melihat appointment user lain
- ✅ User **TIDAK bisa** edit/hapus data user lain

### ❌ Pembatasan User
- ❌ Akses `/api/admin/services/*` (403 Forbidden)
- ❌ Melihat semua pet (hanya miliknya)
- ❌ Melihat semua appointment (hanya miliknya)
- ❌ CRUD service (read-only via `/api/services`)
- ❌ Dashboard tidak menampilkan "Services Management" section

---

## 🔧 Implementasi Teknis

### 1. Database Schema
```sql
-- users table
ALTER TABLE users ADD COLUMN role ENUM('admin', 'user') DEFAULT 'user';

-- pets table
ALTER TABLE pets ADD COLUMN user_id BIGINT UNSIGNED;
ALTER TABLE pets ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
```

### 2. Middleware
- **RoleMiddleware**: Cek role user sebelum akses route
  ```php
  Route::middleware(['auth:api', 'role:admin'])->group(function () {
      // Admin only routes
  });
  ```

### 3. Authorization di Controller
```php
// PetController - User hanya lihat pet miliknya
if ($user && !$user->isAdmin()) {
    $query->where('user_id', $user->id);
}

// AppointmentController - User hanya bisa create appointment untuk pet miliknya
if (!$user->isAdmin() && $pet->user_id !== $user->id) {
    return response()->json(['message' => 'Forbidden'], 403);
}
```

### 4. Frontend Conditional Rendering
```javascript
// Dashboard.js - Tampilkan Services section hanya untuk admin
if (userRole === 'admin') {
    document.getElementById('servicesSection').classList.remove('hidden');
}
```

---

## 🚀 Testing

### Login sebagai Admin
```
Email: admin@petcare.com
Password: admin123
```

**Expected:**
- Badge "👑 Admin" di navbar
- Section "Services Management" muncul
- Bisa CRUD services
- Melihat semua pet dan appointment

### Login sebagai User
```
Email: user@petcare.com
Password: user123
```

**Expected:**
- Badge "👤 User" di navbar
- Section "Services Management" **TIDAK muncul**
- Hanya melihat pet & appointment miliknya
- Error 403 jika akses `/api/admin/services`

---

## 📊 API Endpoints Summary

### Public Routes
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/api/services` | View services (read-only) | No |

### User Routes (JWT Required)
| Method | Endpoint | Description | Role |
|--------|----------|-------------|------|
| GET | `/api/pets` | List own pets | User |
| POST | `/api/pets` | Create pet | User |
| PATCH | `/api/pets/{uuid}` | Update own pet | User |
| DELETE | `/api/pets/{uuid}` | Delete own pet | User |
| GET | `/api/appointments` | List own appointments | User |
| POST | `/api/appointments` | Create appointment | User |
| PATCH | `/api/appointments/{uuid}` | Update own appointment | User |
| DELETE | `/api/appointments/{uuid}` | Delete own appointment | User |

### Admin Routes (JWT + Role:Admin)
| Method | Endpoint | Description | Role |
|--------|----------|-------------|------|
| GET | `/api/admin/services` | List all services | Admin |
| POST | `/api/admin/services` | Create service | Admin |
| PATCH | `/api/admin/services/{uuid}` | Update service | Admin |
| DELETE | `/api/admin/services/{uuid}` | Delete service | Admin |

**Note**: Admin juga bisa akses semua User Routes tapi melihat data dari **semua user**.

---

## 🔒 Security Features

1. **JWT Authentication** - Semua protected routes butuh JWT token
2. **Role-Based Access Control (RBAC)** - Middleware `role:admin` untuk admin routes
3. **Ownership Validation** - User hanya bisa CRUD data miliknya
4. **Foreign Key Cascade** - Hapus user akan hapus pet & appointment terkait
5. **403 Forbidden** - Response jika user mencoba akses admin route

---

## 📝 Notes

- Default role saat register adalah **user**
- Admin bisa dibuat via seeder atau manual update database
- JWT token include role claim untuk frontend conditional rendering
- Frontend otomatis hide/show fitur berdasarkan role

---

**Dibuat untuk UAP Pemrograman Web**
**Petcare Dashboard - Laravel 12 + JWT + Tailwind CSS**
