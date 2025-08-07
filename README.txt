README

📌 Table of Contents
====================>

- [Introduction]
- [Features]
- [Requirements]
- [Installation]
- [Configuration]
- [Usage]

=====================>

Introduction
======================>

	Website Perisai Diri Ceuri adalah website informasi dan pendaftaran buat ekskul Perisai Diri. Jadi pengguna dapat mengetahui tentang Sejarah Perisai Diri, dan agar mempermudah pendaftaran.

Tujuan

Mempermudah pengguna untuk lebih mengerti tentang sejarah
Membantu organigram ekskul untuk mendata yang daftar.
 
======================>

Features  
======================>

- Halaman dan Tentang yang menjelaskan sejarah Perisai Diri dan pendirinya (Pak Dirdjo).
- Formulir Pendaftaran Siswa dengan validasi data (termasuk NIS unik).
- Halaman Login khusus Admin untuk mengakses fitur manajemen data ('username=admin', 'password=admin').
- Dashboard Admin yang memungkinkan melihat, mengedit, dan menghapus data siswa.


=====================>

## 📦 Requirements
=========================================>


- PHP 7.4 atau lebih baru  
- MySQL 
- Yii Framework 2.0
- Web server seperti Apache 
- Browser 

===========================>

=====================>

Installation 
=====================>

- Kunjungi: https://www.yiiframework.com/download
- Pilih versi Yii2 Basic Project Template (biasanya dalam format `.zip`)
- Ekstrak file ke dalam folder web server kamu (misalnya: htdocs/perisai-diri/)



Configuration
=======================>

 1. Buat database baru di mysql phpmyadmin dengan nama:
      -> pd_ceuri
   
   2. Import file sql pd_ceuri di dalamnya.

   3. Pergi ke file config/db.php lalu ganti bagian ini:
      ->'dsn' => 'mysql:host=localhost;dbname=yiibasic',
   
      Menjadi seperti ini :
      -> 'dsn' => 'mysql:host=localhost;dbname=pd_ceuri',

Usage
======================>

Deployment Server

-> php yii serve

Lalu akses http://localhost:8080 di browser kamu.

Untuk Login Admin:

username : admin
password : admin





















