# 🔐 Setup Social Login (Google, Facebook, GitHub)

Fitur social login telah diimplementasikan! Ikuti langkah-langkah berikut untuk mengaktifkannya.

## 📋 Yang Sudah Diinstall

✅ Laravel Socialite Package  
✅ Database Migration (kolom provider, provider_id, avatar)  
✅ SocialAuthController  
✅ Routes untuk OAuth  
✅ UI dengan tombol social login

## 🚀 Cara Setup

### 1. **Google OAuth Setup**

1. Buka [Google Cloud Console](https://console.developers.google.com/)
2. Buat project baru atau pilih existing project
3. Aktifkan **Google+ API**
4. Pergi ke **Credentials** → **Create Credentials** → **OAuth 2.0 Client ID**
5. Pilih **Web Application**
6. Tambahkan **Authorized redirect URIs**:
   ```
   http://localhost:8000/auth/google/callback
   ```
7. Copy **Client ID** dan **Client Secret**
8. Paste ke `.env`:
   ```env
   GOOGLE_CLIENT_ID=your_client_id_here
   GOOGLE_CLIENT_SECRET=your_client_secret_here
   ```

### 2. **Facebook OAuth Setup**

1. Buka [Facebook Developers](https://developers.facebook.com/)
2. Buat aplikasi baru → pilih **Consumer**
3. Tambahkan **Facebook Login** product
4. Pergi ke **Settings** → **Basic**
5. Copy **App ID** dan **App Secret**
6. Pergi ke **Facebook Login** → **Settings**
7. Tambahkan **Valid OAuth Redirect URIs**:
   ```
   http://localhost:8000/auth/facebook/callback
   ```
8. Paste ke `.env`:
   ```env
   FACEBOOK_CLIENT_ID=your_app_id_here
   FACEBOOK_CLIENT_SECRET=your_app_secret_here
   ```

### 3. **GitHub OAuth Setup**

1. Buka [GitHub Settings](https://github.com/settings/developers)
2. Klik **New OAuth App**
3. Isi form:
   - **Application name**: PetCare
   - **Homepage URL**: `http://localhost:8000`
   - **Authorization callback URL**: `http://localhost:8000/auth/github/callback`
4. Register application
5. Copy **Client ID** dan generate **Client Secret**
6. Paste ke `.env`:
   ```env
   GITHUB_CLIENT_ID=your_client_id_here
   GITHUB_CLIENT_SECRET=your_client_secret_here
   ```

## 📝 File .env Configuration

Setelah mendapatkan credentials dari ketiga provider, file `.env` Anda harus terlihat seperti ini:

```env
# Google OAuth
GOOGLE_CLIENT_ID=123456789-abc.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abc123def456
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback

# Facebook OAuth
FACEBOOK_CLIENT_ID=1234567890123456
FACEBOOK_CLIENT_SECRET=abc123def456ghi789jkl012mno345pq
FACEBOOK_REDIRECT_URL=http://localhost:8000/auth/facebook/callback

# GitHub OAuth
GITHUB_CLIENT_ID=Iv1.a1b2c3d4e5f6g7h8
GITHUB_CLIENT_SECRET=abc123def456ghi789jkl012mno345pqr678stu9
GITHUB_REDIRECT_URL=http://localhost:8000/auth/github/callback
```

## 🧪 Testing

1. **Clear config cache**:
   ```bash
   php artisan config:clear
   ```

2. **Buka halaman login**: `http://localhost:8000/login`

3. **Klik salah satu tombol social login**:
   - Login dengan Google
   - Login dengan Facebook
   - Login dengan GitHub

4. **Authorize aplikasi** di provider yang dipilih

5. **Selesai!** User akan otomatis:
   - Dibuat di database jika belum ada
   - Login otomatis
   - Redirect ke dashboard sesuai role

## 🔍 Troubleshooting

### Error: "Invalid Client"
- Pastikan Client ID dan Client Secret benar
- Run `php artisan config:clear`

### Error: "Redirect URI Mismatch"
- Pastikan callback URL di provider settings sama persis dengan yang di `.env`
- Perhatikan `http` vs `https`
- Perhatikan `localhost` vs `127.0.0.1`

### Error: "The client_id is invalid"
- Pastikan sudah menambahkan credentials di `.env`
- Restart Laravel server

### User tidak redirect setelah login
- Pastikan route `/user/dashboard` atau `/admin/dashboard` sudah dibuat
- Check console browser untuk error JavaScript

## 📊 Database Schema

Tabel `users` sekarang memiliki kolom tambahan:

| Column | Type | Description |
|--------|------|-------------|
| provider | string | OAuth provider (google/facebook/github) |
| provider_id | string | User ID dari provider |
| avatar | string | URL foto profil dari provider |

## 🎯 How It Works

1. User klik tombol social login
2. Redirect ke provider (Google/Facebook/GitHub)
3. User authorize aplikasi
4. Provider redirect kembali ke `/auth/{provider}/callback`
5. Laravel mengambil data user dari provider
6. Check apakah email sudah terdaftar:
   - **Sudah ada**: Update provider info & login
   - **Belum ada**: Buat user baru & login
7. Generate JWT token
8. Redirect ke dashboard

## 🔒 Security Notes

- Password untuk social login user adalah random string
- Email otomatis verified
- Provider info disimpan untuk tracking
- Avatar URL disimpan untuk display

## 📱 Production Setup

Untuk production, ubah callback URL di:
1. `.env` file
2. Provider settings (Google/Facebook/GitHub)

Example untuk production:
```env
GOOGLE_REDIRECT_URL=https://petcare.com/auth/google/callback
FACEBOOK_REDIRECT_URL=https://petcare.com/auth/facebook/callback
GITHUB_REDIRECT_URL=https://petcare.com/auth/github/callback
```

---

**🎉 Selamat! Social login sudah siap digunakan!**

Jika ada pertanyaan atau error, silakan check dokumentasi:
- [Laravel Socialite](https://laravel.com/docs/socialite)
- [Google OAuth2](https://developers.google.com/identity/protocols/oauth2)
- [Facebook Login](https://developers.facebook.com/docs/facebook-login)
- [GitHub OAuth Apps](https://docs.github.com/en/developers/apps/building-oauth-apps)
