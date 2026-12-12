# Analisis Pertemuan 6 - Rabiatul Adawiyah (24.24.032999)

## Kapan Memilih `abstract class` dan Kapan Memilih `interface`?
- **Gunakan `abstract class`** ketika beberapa class memiliki hubungan pewarisan (*is-a*) yang erat serta berbagi properti/state atau implementasi method bawaan yang sama (misalnya `BangunDatar` sebagai induk bentuk geometri).
- **Gunakan `interface`** ketika ingin mendefinisikan kontrak perilaku (*can-do*) yang dapat diterapkan oleh berbagai class yang tidak harus satu keluarga pewarisan (misalnya `Notifikasi` dengan method `kirim(string $pesan)` yang diimplementasikan oleh `Email`, `WhatsApp`, dan `SMS`).
  
