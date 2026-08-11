# Database Design — Aplikasi Si Tumbuh

## 1. Gambaran Umum

**Si Tumbuh** adalah aplikasi monitoring tumbuh kembang anak yang digunakan untuk:

- mencatat data ibu dan anak;
- mencatat faktor risiko kehamilan dan kondisi saat lahir;
- mencatat pertumbuhan anak secara berkala;
- menampilkan grafik pertumbuhan;
- melakukan prediksi risiko stunting menggunakan Machine Learning;
- memberikan hasil prediksi dalam kategori **rendah, sedang, atau tinggi**;
- membantu kader melakukan pemantauan;
- memberikan akses monitoring kepada ibu;
- memberikan dashboard agregasi kepada admin;
- menampilkan persebaran data berdasarkan puskesmas menggunakan peta berbasis OpenStreetMap.

Teknologi yang direncanakan:

- Laravel
- Laravel Breeze
- Tailwind Css
- AJAX
- Python Machine Learning
- Linear Regression
- XGBoost
- OpenStreetMap API
- Database Mysql/Maria db

---

# 2. Analisis File Excel

File sumber:

`rekapitulasi data BBLR.xlsx`

Sheet yang ditemukan:

1. `BBLR SIDOREKSO`
2. `BBLR KALIWUNGU`
3. `NON BBLR SIDOREKSO`
4. `NON BBLR KALIWUNGU`
5. `BBLR NGEMPLAK`
6. `NON BBLR NGEMPLAK`
7. `BBLR UNDAAN`
8. `NON BBLR UNDAAN`

Struktur Excel memperlihatkan bahwa data utama dapat dikelompokkan menjadi:

### A. Data ibu

- Nama ibu
- Usia ibu
- Pendidikan ibu
- Paritas
- Pekerjaan
- Jarak kehamilan
- Kadar Hb awal kehamilan
- Kadar Hb trimester 3
- LILA
- Kunjungan ANC
- Konsumsi tablet
- Hipertensi / pre-eklampsia
- TFU
- Usia kehamilan saat persalinan
- Kehamilan ganda
- Riwayat infeksi saat hamil

### B. Data anak saat lahir

- Nama bayi
- Berat badan lahir
- Panjang badan lahir
- Lingkar kepala
- Tempat lahir
- Status BBLR / non-BBLR

### C. Data pertumbuhan

Excel memiliki kolom pertumbuhan berdasarkan bulan ke-1 sampai bulan ke-18 untuk:

- berat badan;
- panjang badan.

Pada database aplikasi, data tersebut **tidak disimpan sebagai 36 kolom terpisah**. Data dinormalisasi menjadi baris pada tabel `growth_measurements`.

Contoh:

```text
child_id | age_month | weight_kg | height_cm
---------|-----------|-----------|----------
1        | 1         | 4.60      | 52.30
1        | 2         | 4.80      | 54.00
1        | 3         | 6.10      | 56.50
```

Pendekatan ini lebih fleksibel jika nanti aplikasi melakukan monitoring sampai 24, 36, atau 60 bulan.

---

# 3. Prinsip Desain Database

Database dirancang menggunakan prinsip:

- Relational Database
- Normalisasi sampai **3NF**
- Primary Key menggunakan `BIGINT UNSIGNED`
- Foreign Key untuk menjaga integritas relasi
- `created_at` dan `updated_at` pada tabel transaksi utama
- data master dipisahkan dari data transaksi
- data pengukuran pertumbuhan dibuat **time-series**
- hasil prediksi ML disimpan sebagai histori, bukan menimpa hasil sebelumnya

---

# 4. Entitas Utama

Entitas utama Si Tumbuh:

```text
users
roles
puskesmas
mothers
children
pregnancies
birth_records
growth_measurements
stunting_predictions
prediction_models
child_monitoring_notes
```

Entitas pendukung:

```text
mother_education
occupations
measurement_officers
puskesmas_locations
```

---

# 5. Relasi Utama

Relasi bisnis utama:

```text
ROLE
  |
  | 1:N
  v
USERS
  |
  | N:1
  v
PUSKESMAS
  |
  | 1:N
  v
MOTHERS
  |
  | 1:N
  v
PREGNANCIES
  |
  | 1:1 / 1:N
  v
CHILDREN
  |
  +------ 1:1 ------> BIRTH_RECORDS
  |
  +------ 1:N ------> GROWTH_MEASUREMENTS
  |
  +------ 1:N ------> STUNTING_PREDICTIONS
  |
  +------ 1:N ------> CHILD_MONITORING_NOTES
```

---

# 6. ERD

```mermaid
erDiagram

    ROLES ||--o{ USERS : has
    PUSKESMAS ||--o{ USERS : employs
    PUSKESMAS ||--o{ MOTHERS : serves

    MOTHERS ||--o{ PREGNANCIES : has
    PREGNANCIES ||--o{ CHILDREN : produces

    CHILDREN ||--|| BIRTH_RECORDS : has
    CHILDREN ||--o{ GROWTH_MEASUREMENTS : measured
    CHILDREN ||--o{ STUNTING_PREDICTIONS : predicted
    CHILDREN ||--o{ CHILD_MONITORING_NOTES : monitored

    USERS ||--o{ GROWTH_MEASUREMENTS : records
    USERS ||--o{ CHILD_MONITORING_NOTES : creates
    USERS ||--o{ STUNTING_PREDICTIONS : requests

    PREDICTION_MODELS ||--o{ STUNTING_PREDICTIONS : uses

    ROLES {
        bigint id PK
        varchar name UK
        varchar description
    }

    USERS {
        bigint id PK
        bigint role_id FK
        bigint puskesmas_id FK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        boolean is_active
    }

    PUSKESMAS {
        bigint id PK
        varchar name
        varchar code UK
        text address
        varchar village
        varchar district
        varchar regency
        decimal latitude
        decimal longitude
    }

    MOTHERS {
        bigint id PK
        bigint user_id FK
        bigint puskesmas_id FK
        varchar nik UK
        varchar name
        date birth_date
        int age_at_registration
        bigint education_id FK
        bigint occupation_id FK
    }

    PREGNANCIES {
        bigint id PK
        bigint mother_id FK
        int pregnancy_number
        int pregnancy_spacing_months
        decimal hb_first_trimester
        decimal hb_third_trimester
        decimal lila_cm
        int anc_visits
        boolean iron_tablet_consumption
        varchar hypertension_status
        decimal tfu_cm
        int gestational_age_weeks
        boolean multiple_pregnancy
        text infection_history
    }

    CHILDREN {
        bigint id PK
        bigint mother_id FK
        bigint pregnancy_id FK
        varchar nik UK
        varchar name
        enum gender
        date birth_date
        varchar birth_place
        boolean bblr_status
    }

    BIRTH_RECORDS {
        bigint id PK
        bigint child_id FK
        decimal birth_weight_gram
        decimal birth_length_cm
        decimal birth_head_circumference_cm
        int gestational_age_weeks
        date birth_date
    }

    GROWTH_MEASUREMENTS {
        bigint id PK
        bigint child_id FK
        bigint recorded_by FK
        date measurement_date
        int age_month
        decimal weight_kg
        decimal height_cm
        decimal head_circumference_cm
        decimal bmi
        varchar measurement_source
    }

    PREDICTION_MODELS {
        bigint id PK
        varchar name
        varchar algorithm
        varchar version
        varchar target
        text features
        decimal accuracy
        decimal precision_score
        decimal recall_score
        decimal f1_score
        boolean is_active
    }

    STUNTING_PREDICTIONS {
        bigint id PK
        bigint child_id FK
        bigint model_id FK
        bigint requested_by FK
        bigint measurement_id FK
        datetime prediction_date
        decimal predicted_height
        decimal predicted_probability
        enum risk_level
        varchar recommendation
        text input_snapshot
    }

    CHILD_MONITORING_NOTES {
        bigint id PK
        bigint child_id FK
        bigint user_id FK
        date monitoring_date
        text notes
        text intervention
        varchar follow_up_status
    }

    MOTHER_EDUCATIONS {
        bigint id PK
        varchar name UK
    }

    OCCUPATIONS {
        bigint id PK
        varchar name UK
    }
```

---

# 7. Detail Tabel Database

## 7.1 `roles`

Menyimpan role pengguna.

| Field | Type | Key | Keterangan |
|---|---|---|---|
| id | BIGINT | PK | ID role |
| name | VARCHAR(50) | UNIQUE | admin/kader/ibu |
| description | VARCHAR(255) | | Deskripsi role |
| created_at | TIMESTAMP | | |
| updated_at | TIMESTAMP | | |

Data awal:

```text
1 | admin | Administrator
2 | kader | Kader Posyandu/Puskesmas
3 | ibu   | Ibu/Wali Anak
```

---

## 7.2 `users`

Digunakan oleh Laravel Breeze untuk autentikasi.

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| role_id | BIGINT | FK |
| puskesmas_id | BIGINT NULL | FK |
| name | VARCHAR(150) | |
| email | VARCHAR(150) | UNIQUE |
| password | VARCHAR(255) | |
| phone | VARCHAR(30) NULL | |
| is_active | BOOLEAN | |
| email_verified_at | TIMESTAMP NULL | |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### Aturan

- Admin dapat mengakses seluruh wilayah.
- Kader dibatasi berdasarkan `puskesmas_id`.
- Ibu hanya dapat melihat data anak yang terkait dengannya.

---

# 7.3 `puskesmas`

Menyimpan data fasilitas kesehatan.

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| code | VARCHAR(30) | UNIQUE |
| name | VARCHAR(150) | |
| address | TEXT | |
| village | VARCHAR(100) | |
| district | VARCHAR(100) | |
| regency | VARCHAR(100) | |
| latitude | DECIMAL(10,7) | |
| longitude | DECIMAL(10,7) | |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Latitude dan longitude digunakan untuk dashboard peta.

Contoh:

```text
Puskesmas A
latitude  = -6.xxxxxxx
longitude = 110.xxxxxxx
```

---

# 7.4 `mothers`

Data identitas ibu.

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| user_id | BIGINT NULL | FK |
| puskesmas_id | BIGINT | FK |
| nik | VARCHAR(20) NULL | UNIQUE |
| name | VARCHAR(150) | |
| birth_date | DATE NULL | |
| age_at_registration | SMALLINT NULL | |
| education_id | BIGINT NULL | FK |
| occupation_id | BIGINT NULL | FK |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

`user_id` menghubungkan data ibu dengan akun login.

---

# 7.5 `mother_educations`

Master pendidikan ibu.

Contoh:

```text
SD
SMP
SMA
SMK
D3
S1
S2
S3
Tidak Sekolah
```

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| name | VARCHAR(100) | UNIQUE |

---

# 7.6 `occupations`

Master pekerjaan ibu.

Contoh dari Excel:

```text
IRT
Karyawan
Swasta
Buruh
Djarum
Karyawan Swasta
```

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| name | VARCHAR(100) | UNIQUE |

---

# 7.7 `pregnancies`

Menyimpan data kehamilan.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| mother_id | BIGINT FK | Ibu |
| pregnancy_number | INT | Kehamilan ke- |
| pregnancy_spacing_months | INT NULL | Jarak kehamilan |
| hb_first_trimester | DECIMAL(4,2) NULL | Hb awal |
| hb_third_trimester | DECIMAL(4,2) NULL | Hb TM3 |
| lila_cm | DECIMAL(5,2) NULL | LILA |
| anc_visits | INT NULL | Jumlah ANC |
| iron_tablet_consumption | BOOLEAN NULL | Konsumsi tablet |
| hypertension_status | VARCHAR(100) NULL | Hipertensi/PE |
| tfu_cm | DECIMAL(5,2) NULL | TFU |
| gestational_age_weeks | INT NULL | Usia kehamilan |
| multiple_pregnancy | BOOLEAN NULL | Kehamilan ganda |
| infection_history | TEXT NULL | Riwayat infeksi |

---

# 7.8 `children`

Data utama anak.

| Field | Type | Key |
|---|---|---|
| id | BIGINT | PK |
| mother_id | BIGINT | FK |
| pregnancy_id | BIGINT | FK |
| nik | VARCHAR(20) NULL | UNIQUE |
| name | VARCHAR(150) | |
| gender | ENUM | L/P |
| birth_date | DATE | |
| birth_place | VARCHAR(150) NULL | |
| bblr_status | BOOLEAN | |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

### Catatan BBLR

Jangan menyimpan BBLR hanya berdasarkan nama sheet Excel.

Status BBLR sebaiknya dihitung berdasarkan berat lahir:

```text
birth_weight_gram < 2500
    => BBLR = TRUE

birth_weight_gram >= 2500
    => BBLR = FALSE
```

Dengan begitu data lebih konsisten.

---

# 7.9 `birth_records`

Data antropometri saat lahir.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| child_id | BIGINT FK | Anak |
| birth_weight_gram | DECIMAL(7,2) | Berat lahir gram |
| birth_length_cm | DECIMAL(5,2) | Panjang lahir |
| birth_head_circumference_cm | DECIMAL(5,2) NULL | Lingkar kepala |
| gestational_age_weeks | INT NULL | Usia kehamilan |
| birth_date | DATE | Tanggal lahir |

### Normalisasi satuan berat

Excel memiliki data dengan format berbeda.

Contoh:

```text
2.17
1.94
2.36
2450
2990
3200
```

Sebagian data terlihat menggunakan kg dan sebagian menggunakan gram.

Database sebaiknya menggunakan satuan baku:

```text
birth_weight_gram
```

Contoh:

```text
2.17 kg -> 2170 gram
1.94 kg -> 1940 gram
2450     -> 2450 gram
2990     -> 2990 gram
```

Proses konversi dilakukan pada tahap import/ETL, bukan pada database.

---

# 7.10 `growth_measurements`

Tabel paling penting untuk monitoring bulanan.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| child_id | BIGINT FK | Anak |
| recorded_by | BIGINT FK | User pencatat |
| measurement_date | DATE | Tanggal pengukuran |
| age_month | INT | Usia anak dalam bulan |
| weight_kg | DECIMAL(6,3) NULL | Berat |
| height_cm | DECIMAL(6,2) NULL | Tinggi/panjang |
| head_circumference_cm | DECIMAL(6,2) NULL | Lingkar kepala |
| bmi | DECIMAL(6,3) NULL | BMI jika relevan |
| measurement_source | VARCHAR(50) NULL | Posyandu/Puskesmas/dll |
| notes | TEXT NULL | Catatan |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Tambahkan unique constraint:

```text
UNIQUE(child_id, measurement_date)
```

atau jika sistem benar-benar menggunakan satu data per bulan:

```text
UNIQUE(child_id, age_month)
```

Lebih disarankan `child_id + measurement_date`, karena anak bisa diukur lebih dari satu kali pada bulan yang sama.

---

# 7.11 `prediction_models`

Menyimpan versi model Machine Learning.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| name | VARCHAR(100) | Nama model |
| algorithm | VARCHAR(50) | Linear Regression/XGBoost |
| version | VARCHAR(50) | Versi |
| target | VARCHAR(100) | Target prediksi |
| features | JSON | Fitur model |
| accuracy | DECIMAL(6,4) NULL | Accuracy |
| precision_score | DECIMAL(6,4) NULL | Precision |
| recall_score | DECIMAL(6,4) NULL | Recall |
| f1_score | DECIMAL(6,4) NULL | F1 |
| is_active | BOOLEAN | Model aktif |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

Contoh:

```text
XGBoost Stunting Risk
algorithm = XGBoost
version   = 1.0.0
target    = stunting_risk
```

---

# 7.12 `stunting_predictions`

Menyimpan histori hasil prediksi.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| child_id | BIGINT FK | Anak |
| model_id | BIGINT FK | Model ML |
| requested_by | BIGINT FK | User |
| measurement_id | BIGINT FK | Data pengukuran |
| prediction_date | DATETIME | Waktu prediksi |
| predicted_height | DECIMAL(6,2) NULL | Prediksi tinggi |
| predicted_probability | DECIMAL(8,6) NULL | Probabilitas |
| risk_level | ENUM | rendah/sedang/tinggi |
| recommendation | TEXT NULL | Rekomendasi |
| input_snapshot | JSON NULL | Input model |

### Kenapa `input_snapshot` perlu?

Model dapat berubah di masa depan.

Dengan menyimpan snapshot:

```json
{
  "age_month": 12,
  "weight_kg": 7.2,
  "height_cm": 68.5,
  "birth_weight_gram": 2200,
  "anc_visits": 5
}
```

hasil prediksi lama tetap dapat diaudit.

---

# 7.13 `child_monitoring_notes`

Digunakan kader untuk mencatat hasil pemantauan.

| Field | Type | Keterangan |
|---|---|---|
| id | BIGINT PK | ID |
| child_id | BIGINT FK | Anak |
| user_id | BIGINT FK | Kader |
| monitoring_date | DATE | Tanggal |
| notes | TEXT | Hasil pemantauan |
| intervention | TEXT NULL | Intervensi |
| follow_up_status | VARCHAR(50) NULL | Status tindak lanjut |
| created_at | TIMESTAMP | |
| updated_at | TIMESTAMP | |

---

# 8. Normalisasi Database

## Unnormalized Form / UNF

Data Excel memiliki bentuk seperti:

```text
Nama Bayi
Nama Ibu
Usia Ibu
Pendidikan Ibu
Pekerjaan
BB Lahir
PB Lahir
BB Bulan 1
BB Bulan 2
BB Bulan 3
...
BB Bulan 18
PB Bulan 1
PB Bulan 2
...
PB Bulan 18
```

Masalah:

- terdapat repeating group;
- jumlah kolom bertambah setiap ada bulan baru;
- data ibu berulang pada setiap anak;
- data puskesmas berulang;
- sulit melakukan query monitoring;
- sulit membuat grafik dinamis.

---

## First Normal Form / 1NF

Syarat:

- setiap field harus atomic;
- tidak ada repeating group.

Maka:

```text
BB Bulan 1
BB Bulan 2
BB Bulan 3
...
```

diubah menjadi:

```text
growth_measurements
```

dengan:

```text
age_month
weight_kg
height_cm
```

Contoh:

```text
child_id | age_month | weight_kg | height_cm
1        | 1         | 4.60      | 52.30
1        | 2         | 4.80      | 54.00
1        | 3         | 5.10      | 56.50
```

---

## Second Normal Form / 2NF

Menghilangkan ketergantungan parsial.

Data ibu tidak perlu disimpan berulang pada setiap pengukuran.

Sebelum:

```text
growth_measurement
- child
- mother_name
- mother_age
- education
- occupation
- weight
- height
```

Sesudah:

```text
mothers
children
growth_measurements
```

Relasi:

```text
mother
  |
  +--- children
          |
          +--- growth_measurements
```

---

## Third Normal Form / 3NF

Menghilangkan ketergantungan transitif.

Contoh:

Jangan:

```text
users
- user_id
- role_name
- puskesmas_name
- puskesmas_address
```

Pisahkan:

```text
roles
users
puskesmas
```

Contoh lain:

```text
mothers
- education_name
- occupation_name
```

diubah menjadi:

```text
mother_educations
occupations
mothers
```

Dengan demikian:

```text
mothers.education_id -> mother_educations.id

mothers.occupation_id -> occupations.id
```

---

# 9. Relasi Database

## Role → User

```text
roles 1 ---- N users
```

Satu role dapat digunakan banyak user.

---

## Puskesmas → User

```text
puskesmas 1 ---- N users
```

Satu puskesmas dapat memiliki banyak kader.

Admin dapat memiliki `puskesmas_id = NULL` karena cakupan admin bersifat global.

---

## Puskesmas → Mother

```text
puskesmas 1 ---- N mothers
```

Satu puskesmas melayani banyak ibu.

---

## Mother → Pregnancy

```text
mothers 1 ---- N pregnancies
```

Satu ibu dapat memiliki beberapa riwayat kehamilan.

---

## Pregnancy → Children

```text
pregnancies 1 ---- N children
```

Relasi ini mendukung kehamilan ganda.

---

## Mother → Children

```text
mothers 1 ---- N children
```

Satu ibu dapat memiliki beberapa anak.

---

## Child → Birth Record

```text
children 1 ---- 1 birth_records
```

Setiap anak mempunyai satu catatan kondisi saat lahir.

---

## Child → Growth Measurements

```text
children 1 ---- N growth_measurements
```

Satu anak mempunyai banyak pengukuran.

Contoh:

```text
Anak A
 ├── 1 bulan
 ├── 2 bulan
 ├── 3 bulan
 ├── 4 bulan
 └── 5 bulan
```

---

## Child → Stunting Predictions

```text
children 1 ---- N stunting_predictions
```

Prediksi dibuat berkali-kali seiring bertambahnya data pengukuran.

---

# 10. Hak Akses Berdasarkan Role

## Admin

Admin dapat:

- CRUD user;
- CRUD kader;
- CRUD ibu;
- CRUD anak;
- CRUD puskesmas;
- melihat seluruh data;
- melihat grafik pertumbuhan;
- melihat histori prediksi;
- melihat statistik BBLR;
- melihat statistik risiko stunting;
- melihat persebaran data;
- melihat peta puskesmas;
- melihat detail data berdasarkan wilayah;
- mengelola model ML;
- melihat performa model.

Dashboard:

```text
Total Anak
Total Ibu
Total Kader
Total Puskesmas

BBLR
Non-BBLR

Risiko Rendah
Risiko Sedang
Risiko Tinggi

Peta Persebaran
```

---

## Kader

Kader dapat:

- login;
- melihat anak di wilayah/puskesmasnya;
- menambah data ibu;
- menambah data anak;
- input data pengukuran;
- melihat grafik pertumbuhan;
- melihat hasil prediksi;
- mencatat monitoring;
- memberikan catatan/intervensi;
- melihat riwayat pengukuran.

Kader **tidak boleh melihat data puskesmas lain**.

---

## Ibu

Ibu memiliki akses read-only terhadap data anaknya.

Dapat melihat:

- profil anak;
- berat badan;
- tinggi/panjang badan;
- lingkar kepala;
- grafik pertumbuhan;
- histori pengukuran;
- hasil prediksi risiko;
- rekomendasi;
- histori monitoring.

Ibu tidak dapat:

- mengubah hasil prediksi;
- mengubah data pengukuran;
- melihat anak milik ibu lain;
- melihat dashboard puskesmas lain.

---

# 11. Alur Data Aplikasi

```text
Kader
  |
  v
Input Data Ibu
  |
  v
Input Data Kehamilan
  |
  v
Input Data Anak
  |
  v
Input Data Lahir
  |
  v
Input Pengukuran Berkala
  |
  v
Laravel
  |
  +------------------+
  |                  |
  v                  v
MySQL            Python ML
                     |
                     v
              Linear Regression
                     +
                  XGBoost
                     |
                     v
              Hasil Prediksi
                     |
                     v
             stunting_predictions
                     |
                     v
              Dashboard React
```

---

# 12. Arsitektur Integrasi Python ML

Disarankan Python ML tidak langsung mengakses database dari browser.

Arsitektur:

```text
React JS
   |
   | AJAX / API
   v
Laravel
   |
   | HTTP Request
   v
Python ML Service
   |
   +-- Linear Regression
   |
   +-- XGBoost
   |
   v
Prediction Result
   |
   v
Laravel
   |
   v
MySQL
```

Contoh:

```text
POST /api/predictions
```

Laravel mengirim fitur:

```json
{
  "child_id": 10,
  "age_month": 12,
  "weight_kg": 7.1,
  "height_cm": 67.8,
  "birth_weight_gram": 2200,
  "birth_length_cm": 46,
  "gestational_age_weeks": 37,
  "mother_age": 29,
  "anc_visits": 5,
  "lila_cm": 24.5
}
```

Python mengembalikan:

```json
{
  "predicted_height": 69.2,
  "probability": 0.72,
  "risk_level": "tinggi"
}
```

Laravel kemudian menyimpan hasil tersebut ke:

```text
stunting_predictions
```

---

# 13. Peran Linear Regression

Linear Regression dapat digunakan untuk memprediksi nilai numerik, misalnya:

```text
Prediksi panjang/tinggi badan
```

Input:

```text
usia
berat badan
tinggi badan sebelumnya
berat lahir
panjang lahir
usia kehamilan
```

Output:

```text
predicted_height
```

Contoh:

```text
Usia 12 bulan
Tinggi aktual : 67.8 cm
Prediksi       : 69.2 cm
```

---

# 14. Peran XGBoost

XGBoost dapat digunakan untuk klasifikasi risiko.

Contoh output:

```text
LOW
MEDIUM
HIGH
```

atau:

```text
Rendah
Sedang
Tinggi
```

Contoh:

```text
Probability:
0.15 -> Rendah
0.52 -> Sedang
0.83 -> Tinggi
```

**Catatan penting:** threshold 0.15/0.52/0.83 di atas hanya contoh desain aplikasi. Threshold final harus ditentukan dari hasil training, validasi, dan evaluasi model.

---

# 15. Fitur Machine Learning

Dari struktur Excel, kandidat fitur dapat meliputi:

### Faktor ibu

```text
usia_ibu
pendidikan_ibu
paritas
pekerjaan
jarak_kehamilan
hb_awal
hb_tm3
lila
kunjungan_anc
konsumsi_tablet
hipertensi_preeklampsia
```

### Faktor kehamilan

```text
tfu
usia_kehamilan
kehamilan_ganda
riwayat_infeksi
```

### Faktor kelahiran

```text
berat_lahir
panjang_lahir
lingkar_kepala
status_bblr
```

### Faktor pertumbuhan

```text
usia_bulan
berat_badan
tinggi_badan
lingkar_kepala
```

Jangan memasukkan kolom identitas seperti:

```text
nama bayi
nama ibu
NIK
```

sebagai fitur model.

---

# 16. Dashboard Admin dan OpenStreetMap

Tabel `puskesmas` menyediakan:

```text
latitude
longitude
```

React dapat menggunakan koordinat tersebut untuk menampilkan marker.

Contoh konsep:

```text
Peta
 |
 +-- Puskesmas A
 |      ├── Total Anak: 100
 |      ├── BBLR: 15
 |      ├── Risiko Tinggi: 8
 |
 +-- Puskesmas B
        ├── Total Anak: 80
        ├── BBLR: 10
        └── Risiko Tinggi: 4
```

Untuk implementasi frontend dapat menggunakan OpenStreetMap sebagai sumber peta dan library seperti Leaflet.

**Catatan:** jangan menyimpan tile peta di database. Database cukup menyimpan koordinat dan data wilayah.

---

# 17. Index Database

Index yang disarankan:

```text
users:
- email UNIQUE
- role_id
- puskesmas_id

mothers:
- nik UNIQUE
- puskesmas_id
- user_id

children:
- nik UNIQUE
- mother_id
- pregnancy_id
- birth_date
- bblr_status

growth_measurements:
- child_id
- measurement_date
- age_month
- UNIQUE(child_id, measurement_date)

stunting_predictions:
- child_id
- model_id
- prediction_date
- risk_level

child_monitoring_notes:
- child_id
- user_id
- monitoring_date

puskesmas:
- code UNIQUE
- latitude
- longitude
```

---

# 18. Foreign Key dan Delete Rule

Rekomendasi:

```text
roles
  -> users
  ON DELETE RESTRICT

puskesmas
  -> users
  ON DELETE RESTRICT

mothers
  -> children
  ON DELETE RESTRICT

children
  -> growth_measurements
  ON DELETE CASCADE

children
  -> stunting_predictions
  ON DELETE CASCADE

children
  -> child_monitoring_notes
  ON DELETE CASCADE
```

Untuk data kesehatan/monitoring, penghapusan data sebaiknya tidak dilakukan sembarangan. Dalam aplikasi produksi lebih baik menggunakan **soft delete** pada data penting seperti:

```text
users
mothers
children
```

---

# 19. Laravel Migration Order

Urutan migration yang disarankan:

```text
01_create_roles_table
02_create_puskesmas_table
03_create_mother_educations_table
04_create_occupations_table
05_create_users_table
06_create_mothers_table
07_create_pregnancies_table
08_create_children_table
09_create_birth_records_table
10_create_growth_measurements_table
11_create_prediction_models_table
12_create_stunting_predictions_table
13_create_child_monitoring_notes_table
```

Urutan ini memudahkan pembuatan Foreign Key.

---

# 20. Rekomendasi Struktur Folder Laravel

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Kader/
│   │   ├── Ibu/
│   │   ├── ChildController.php
│   │   ├── GrowthMeasurementController.php
│   │   └── PredictionController.php
│   │
│   └── Requests/
│       ├── StoreMotherRequest.php
│       ├── StoreChildRequest.php
│       └── StoreGrowthMeasurementRequest.php
│
├── Models/
│   ├── Role.php
│   ├── User.php
│   ├── Puskesmas.php
│   ├── Mother.php
│   ├── Pregnancy.php
│   ├── Child.php
│   ├── BirthRecord.php
│   ├── GrowthMeasurement.php
│   ├── PredictionModel.php
│   ├── StuntingPrediction.php
│   └── ChildMonitoringNote.php
│
└── Services/
    └── MachineLearningService.php
```

React:

```text
resources/js/
├── components/
├── layouts/
├── pages/
│   ├── Admin/
│   ├── Kader/
│   └── Ibu/
├── services/
│   └── api.js
└── charts/
```

---

# 21. Contoh Query Dashboard

## Total anak

```sql
SELECT COUNT(*) AS total_children
FROM children;
```

## Total BBLR

```sql
SELECT COUNT(*) AS total_bblr
FROM children
WHERE bblr_status = 1;
```

## Distribusi risiko stunting

```sql
SELECT
    risk_level,
    COUNT(*) AS total
FROM stunting_predictions
GROUP BY risk_level;
```

## Persebaran per puskesmas

```sql
SELECT
    p.name AS puskesmas,
    COUNT(c.id) AS total_children
FROM puskesmas p
LEFT JOIN mothers m ON m.puskesmas_id = p.id
LEFT JOIN children c ON c.mother_id = m.id
GROUP BY p.id, p.name;
```

---

# 22. Import Excel ke Database

Excel sebaiknya **tidak di-copy langsung menjadi struktur tabel database**.

Gunakan proses:

```text
Excel
  |
  v
Cleaning
  |
  +-- normalisasi nama kolom
  +-- normalisasi satuan berat
  +-- normalisasi Ya/Tidak
  +-- normalisasi pendidikan
  +-- normalisasi pekerjaan
  +-- validasi angka
  +-- validasi tanggal
  |
  v
ETL / Import
  |
  +--> puskesmas
  +--> mothers
  +--> pregnancies
  +--> children
  +--> birth_records
  +--> growth_measurements
```

### Contoh transformasi

Excel:

```text
BBLR NGEMPLAK
```

tidak perlu menjadi tabel:

```text
bblr_ngemplak
```

melainkan:

```text
puskesmas
    name = Ngemplak

children
    bblr_status = true
```

Demikian pula:

```text
NON BBLR NGEMPLAK
```

menjadi:

```text
puskesmas
    name = Ngemplak

children
    bblr_status = false
```

---

# 23. Perbaikan Struktur dari Excel ke Database

| Excel | Database |
|---|---|
| Nama Bayi | children.name |
| Nama Ibu | mothers.name |
| Usia Ibu | mothers.age_at_registration |
| Pendidikan Ibu | mother_educations |
| Paritas | pregnancies.pregnancy_number |
| Pekerjaan | occupations |
| Jarak Kehamilan | pregnancies.pregnancy_spacing_months |
| Kadar Hb | pregnancies.hb_first_trimester / hb_third_trimester |
| LILA | pregnancies.lila_cm |
| Kunjungan ANC | pregnancies.anc_visits |
| Konsumsi Tablet | pregnancies.iron_tablet_consumption |
| Hipertensi/PE | pregnancies.hypertension_status |
| TFU | pregnancies.tfu_cm |
| Usia Kehamilan | pregnancies.gestational_age_weeks |
| Kehamilan Ganda | pregnancies.multiple_pregnancy |
| Riwayat Infeksi | pregnancies.infection_history |
| BB Lahir | birth_records.birth_weight_gram |
| Panjang Badan Lahir | birth_records.birth_length_cm |
| Lingkar Kepala | birth_records.birth_head_circumference_cm |
| Tempat Lahir | children.birth_place |
| Grafik Pertumbuhan Bulan 1–18 | growth_measurements |
| BBLR / Non BBLR | children.bblr_status |
| Puskesmas pada nama sheet | puskesmas |

---

# 24. Kesimpulan

Struktur database Si Tumbuh sebaiknya tidak mengikuti bentuk Excel secara mentah.

Excel lebih cocok dianggap sebagai **data sumber / dataset awal**, sedangkan database aplikasi menggunakan struktur relasional.

Struktur inti yang direkomendasikan:

```text
roles
  ↓
users ──────────────→ puskesmas
                        ↓
                      mothers
                        ↓
                   pregnancies
                        ↓
                     children
                    /    |    \
                   /     |     \
                  ↓      ↓      ↓
         birth_records  growth  predictions
                         |
                         ↓
                    monitoring
```

Dengan struktur ini:

1. Data ibu tidak berulang.
2. Data anak dapat memiliki banyak pengukuran.
3. Grafik pertumbuhan dapat dibuat dinamis.
4. Data BBLR dan non-BBLR berada dalam satu struktur.
5. Data dapat dikelompokkan berdasarkan puskesmas.
6. Model ML dapat memiliki beberapa versi.
7. Histori prediksi tidak hilang.
8. Admin dapat membuat dashboard agregasi.
9. React dapat mengambil data melalui API/AJAX.
10. Struktur siap dikembangkan menjadi aplikasi Laravel production.
11. Data dari Excel dapat diimpor melalui proses ETL tanpa mengubah desain database.
12. Database sudah memenuhi konsep normalisasi hingga **3NF**.
13. **Model algoritma prediksi dipisahkan** menjadi *service independen* berbasis Python agar komputasi tidak membebani aplikasi utama.
14. **Status service Python** selalu bisa dipantau secara real-time dari Dashboard Admin.

---

# 25. Arsitektur Machine Learning (Microservice)

Sesuai dengan kebutuhan pemisahan proses (*separation of concerns*), sistem prediksi stunting diimplementasikan secara terpisah dari core aplikasi Laravel:

1. **Service Terpisah (Python Flask):**
   - Berjalan secara independen (contoh: pada port `5050`).
   - Menjalankan algoritma **Linear Regression** dan **XGBoost** secara mandiri.
   - Menyediakan endpoint API (contoh: `/predict`) yang menerima HTTP POST request berisi parameter pengukuran anak.
   - Mengembalikan respons berupa hasil prediksi (tinggi badan, probabilitas, level risiko) dan teks rekomendasi gizi/tindak lanjut.
2. **Koneksi Laravel ke ML Service:**
   - Laravel hanya bertindak sebagai *API Consumer* (melalui `MachineLearningService.php`).
   - Hasil prediksi dari Python tetap dicatat ke tabel `stunting_predictions` di database MySQL/MariaDB oleh Laravel.
3. **Monitoring Status ML di Dashboard:**
   - Admin dapat secara transparan melihat status koneksi dari sistem ke Python service.
   - Dashboard Admin memanggil endpoint `/health` dari Python service untuk memastikan status *Running/Online* dan menampilkan *response time*.
   - Jika service terputus, sistem memberikan indikator *Offline* beserta opsi untuk me-*restart* *service* secara manual/langsung dari aplikasi.
