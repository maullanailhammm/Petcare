### -===-===- system booking -===-===-
chat admin via wa
	↓
kirim nama hewan dan nama owner (untuk mendapatkan uuid)
	↓
booking dengan pilih nama hewan dan nama owner
	↓
masukan uuid (jika uuid salah maka tidak akan bisa submit booking)
	↓
pilih layanan
	↓
pilih tanggal dan jam
	↓
isi catatan(opsional)

### -==-=-==- run website via terminal -==-=-==-
npm run dev / npm run build
php artisan build

php artisan serve - terminal 1
npm run dev - terminal 2

start laragon (dilaragpn)

### -==-===- url -==-===-
http://localhost:8000/ -> Landingpage
http://localhost:8000/login -> menu untuk login
http://localhost:8000/register -> menu untuk register
http://localhost:8000/user/dasboard -> web company profile user
http://localhost:8000/admin/dasboard -> web admin

http://petcare.test/ -> utamanya live



### -==-=-==- login admin -==-=-==-
admin@petcare.com
admin123

### -==-=-==- login user -==-=-==-
allan@gmail.com
123456

### -==- perbaikan -==-
saat menekan home dan Kembali ke landing page seharusnya masih login dengan akun yang sama terakhir kali login
dan di landing page juga seharusnya ada tombol untuk ke company profile tampa login terlebih dahulu misal tombol get started atau apa dari landing page ke company profile

pada our service di company profile masih belum berfungsi seharusnya jika menekan book menampilkan penjelasan 

# --perbaiki our service--
menambahkan didalam misal didalam grooming terdapat petugasnya juga 

# --admin database company profile (our profile)--
maksud saya bukan seperti ini, maksud saya berikan tombol di bawah nya misal Veterinarian Dokter Hewan dan dibawahnya ada tombol yang nanti diarahkan ke tampilan baru menggunakan slug dan uuid seperti book 

# --login/register--
login menggunakan google/fb/GitHub masih belum berfungsi dengan sempurna
lupa password sudah bisa namun link nya belum terkirim di gmail

# --==-- UI Login --==--
saat login tulisan Logging in ganti menjadi warna putih biar keliatan

# -==-=-==- booking -==-=-==-
booking layanan masih belum berfungsi dengan sempurna karna setelah submit bookingan tidak tersimpan di database  **(done 27 may 2024 12:47)** 

perbagus ui dari riwayat booking

perbaiki juga isi dari riwayat boking seharusnya berisi juga nama hewan user hewan tersebut 

seharusnya data hewan yang sudah diinput booking sekali akan di hilangkan dari dropdown hewan di bookingan selanjutnya
jadi user tidak bisa booking hewan yang sama lebih dari sekali sebelum bookingan sebelumnya selesai
jadi misal user punya 2 hewan A dan B
user booking hewan A
maka di bookingan selanjutnya hanya muncul hewan B saja
dan setelah bookingan hewan A selesai maka hewan A akan muncul kembali di dropdown hewan

setelah booking seharusnya ada notifikasi di email user yang berisi detail bookingan
dan di admin juga ada notifikasi bookingan baru
dan di halaman dashboard user ada menu my booking yang berisi riwayat bookingan user tersebut
yang sudah selesai dan yang masih pending
dan di halaman dashboard admin ada menu all booking yang berisi semua bookingan user yang sudah selesai dan yang masih pending
dan di halaman all booking admin ada tombol untuk mengubah status bookingan dari pending menjadi selesai

# ui user dashboard -
beberaopa masih belum responsive 

# --ui admin -
service management ui nya masih ada yang kurang rapi
team management ui nya juga masih ada yang kurang rapi

buat edit di admin menjadi dropdown bukan input text (pets management, appointment management, service management, team management)

# --home--
saat sudah login mencoba log out masih belum berfungsi

