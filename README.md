# Laporan Praktikum: Membuat Halaman Web Pertama dengan Laravel ("Halo Bro")

**Nama:** Denzel Daniels  
**NRP:** 5025241228  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja  

---

## Deskripsi Latihan
Latihan ini bertujuan untuk memahami alur kerja dasar konsep **MVC (Model-View-Controller)** pada framework Laravel dengan cara membuat dua buah *endpoint* sederhana:
1. **`/halo`** — Menampilkan teks langsung melalui fungsi *closure* pada *Route* tanpa menggunakan *Controller* maupun *View*.
2. **`/halo-juga`** — Menerapkan pemisahan logika dan tampilan menggunakan alur **Route $\rightarrow$ Controller $\rightarrow$ View**.

---

## Komponen & Tools yang Digunakan

* **Environment:** macOS, Visual Studio Code, PHP, Composer, dan Laravel (Arisan Server).
* **Route (`routes/web.php`):** Bertugas menerima *request* URL dari browser dan mengarahkannya ke fungsi *closure* (`/halo`) atau method pada *Controller* (`/halo-juga`).
* **Controller (`app/Http/Controllers/SiteController.php`):** Menangani logika permintaan dari rute `/halo-juga` melalui method `haloJuga()` dan meneruskannya ke file tampilan (*View*).
* **View (`resources/views/site/halo_juga.blade.php`):** Menyimpan kerangka HTML yang dirender menjadi halaman web saat pengguna mengakses `/halo-juga`.

## Dokumentasi

* **Halaman /halo ([http://127.0.0.1:8000/halo](http://127.0.0.1:8000/halo)**: Menampilkan teks "Halo, bro" secara langsung dari Route.
   
<img width="731" height="580" alt="Screenshot 2026-12-14 at 01 36 54" src="https://github.com/user-attachments/assets/40932a41-608d-4559-b6ef-fdcd07ba7444" />

*Keterangan gambar: Pengujian endpoint /halo yang mengembalikan string langsung dari routes/web.php.*

* **Halaman /halo-juga ([http://127.0.0.1:8000/halo-juga](http://127.0.0.1:8000/halo-juga)**: Menampilkan teks "halo juga, bro" dengan judul tab browser "Halo Bro".Keterangan gambar: Pengujian endpoint /halo-juga menggunakan alur lengkap Route $\rightarrow$ SiteController $\rightarrow$ View halo_juga.blade.php.
  
<img width="572" height="397" alt="Screenshot 2026-12-14 at 01 38 53" src="https://github.com/user-attachments/assets/ae3a1cd4-9c19-41d4-9203-eb5d3f39de65" />

*Keterangan gambar: Pengujian endpoint /halo-juga menggunakan alur lengkap Route $\rightarrow$ SiteController $\rightarrow$ View halo_juga.blade.php.*

