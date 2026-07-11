# Panduan Lengkap Instalasi Flutter SDK di Windows

Dokumen ini berisi langkah-langkah detail untuk menginstal Flutter SDK dan mempersiapkan environment pengembangan aplikasi mobile untuk menjalankan proyek WebView.

## 1. Persyaratan Sistem
*   **Sistem Operasi**: Windows 10 atau lebih baru (64-bit).
*   **Ruang Disk**: Minimal 2.5 GB (belum termasuk ruang untuk IDE dan SDK Android).
*   **Tools**: [Git for Windows](https://git-scm.com/download/win) (Wajib diinstal).

---

## 2. Download dan Ekstrak Flutter SDK
1.  Buka situs [Flutter SDK Archive](https://docs.flutter.dev/release/archive?tab=windows).
2.  Pilih versi **Stable** terbaru (atau minimal versi 3.11.0 sesuai kebutuhan proyek ini).
3.  Download file `.zip` tersebut.
4.  Buat folder di `C:\src` (Jika belum ada).
5.  Ekstrak isi file zip tersebut ke dalam folder tadi. Hasil akhirnya harus berupa: `C:\src\flutter`.
    > **⚠️ PERINGATAN:** Jangan mengekstrak Flutter di `C:\Program Files\` karena akan menyebabkan masalah hak akses (permission).

---

## 3. Konfigurasi Environment Path
Agar perintah `flutter` bisa digunakan di terminal (CMD/PowerShell/Git Bash):
1.  Klik tombol **Start**, ketik `env`, lalu pilih **Edit the system environment variables**.
2.  Klik tombol **Environment Variables**.
3.  Di bawah **User variables**, cari variabel bernama **Path**, lalu klik **Edit**.
4.  Klik **New** dan masukkan alamat: `C:\src\flutter\bin`.
5.  Klik **OK** pada semua jendela yang terbuka.
6.  **Restart Terminal** kamu. Coba ketik perintah berikut untuk memastikan:
    ```powershell
    flutter --version
    ```

---

## 4. Menjalankan Flutter Doctor
Buka terminal baru dan jalankan:
```powershell
flutter doctor
```
Perintah ini akan mendiagnosa apa saja yang masih kurang di sistem kamu. Ikuti instruksi yang muncul di terminal.

---

## 5. Persiapan Android (Wajib untuk running di Android)
1.  **Instal Android Studio**: Download di [developer.android.com](https://developer.android.com/studio).
2.  **SDK Manager**: Di dalam Android Studio, buka *SDK Manager* dan pastikan hal berikut tercentang/terinstal:
    *   Android SDK Platform (versi terbaru).
    *   Android SDK Command-line Tools (latest).
    *   Android SDK Build-Tools.
3.  **Lisensi**: Jalankan perintah berikut di terminal untuk menyetujui lisensi Android:
    ```powershell
    flutter doctor --android-licenses
    ```
    *(Ketik `y` untuk semua pilihan yang muncul).*

---

## 6. Persiapan Visual Studio Code (Opsional tapi Direkomendasikan)
1.  Instal **VS Code**.
2.  Buka menu **Extensions** (Ctrl+Shift+X).
3.  Cari dan instal extension **Flutter**.
4.  Buka folder proyek kamu di VS Code.

---

## 7. Menjalankan Proyek WebView
Setelah semua langkah di atas selesai dan `flutter doctor` sudah tidak menunjukkan error (kecuali bagian yang tidak kamu butuhkan seperti iOS/Desktop), lakukan langkah berikut:

1.  Buka terminal di folder proyek (`webviewflutter-main`).
2.  Jalankan perintah untuk mengambil library:
    ```powershell
    flutter pub get
    ```
3.  Hubungkan HP Android (dengan USB Debugging menyala) atau buka Emulator.
4.  Jalankan aplikasi:
    ```powershell
    flutter run
    ```

---

## 8. Generate App Icon
Jika kamu ingin mengubah icon aplikasi, ganti file `assets/images/app_icon.png` dengan icon baru kamu, lalu jalankan perintah berikut di terminal:
```powershell
dart run flutter_launcher_icons
```
*Perintah ini akan otomatis memperbarui icon di folder Android dan iOS.*

---

## 9. Cara Build Release (Siap Pakai/Upload)
Untuk menghasilkan file aplikasi (.apk atau .aab) yang bisa diinstal di HP atau diupload ke Play Store:

### A. Build APK (Untuk instal manual di HP)
```powershell
flutter build apk --release
```
Hasil file APK bisa ditemukan di: `build\app\outputs\flutter-apk\app-release.apk`

### B. Build App Bundle (Untuk upload ke Play Store)
```powershell
flutter build appbundle --release
```
Hasil file AAB bisa ditemukan di: `build\app\outputs\bundle\release\app-release.aab`

> **Catatan Penting**: 
> *   Untuk upload ke Play Store, kamu perlu melakukan **App Signing** (Keystore). 
> *   Pastikan versi aplikasi di `pubspec.yaml` sudah dinaikkan jika ingin update aplikasi yang sudah ada.

---

*Panduan ini dibuat khusus untuk membantu setup awal proyek WebView Flutter.*
