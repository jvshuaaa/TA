<?php
require "include/conn.php"; // Pastikan file koneksi database ini benar

// Ambil data dari POST
// Gunakan operator null coalescing (??) untuk menghindari error jika POST tidak ada
$id_alternative = $_POST['id_alternative'] ?? null;
$id_criteria = $_POST['id_criteria'] ?? null;
$value = $_POST['value'] ?? null;

// --- Validasi Input (Opsional tapi direkomendasikan) ---
// Pastikan semua input ada dan tidak kosong
if ($id_alternative === null || $id_criteria === null || $value === null || $id_alternative === '' || $id_criteria === '' || $value === '') {
    die("Error: Semua data (ID Alternatif, ID Kriteria, Nilai) harus diisi.");
}

// Konversi nilai ke tipe data yang sesuai jika perlu
// Misalnya, jika 'value' di database adalah angka (DECIMAL/INT), pastikan ini juga angka
// FILTER_VALIDATE_FLOAT untuk angka desimal, FILTER_VALIDATE_INT untuk angka bulat
$value = filter_var($value, FILTER_VALIDATE_FLOAT); // Atau FILTER_VALIDATE_INT
if ($value === false) {
    die("Error: Nilai yang dimasukkan tidak valid (bukan angka).");
}
// --------------------------------------------------------

// Query menggunakan INSERT ... ON DUPLICATE KEY UPDATE
// Ini akan meng-INSERT jika kombinasi id_alternative dan id_criteria belum ada.
// Jika sudah ada, ia akan meng-UPDATE kolom 'value' dengan nilai yang baru.
// Asumsi: Primary Key Anda adalah (id_alternative, id_criteria)
$sql = "INSERT INTO saw_evaluations (id_alternative, id_criteria, value)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
        value = VALUES(value)"; // VALUES(value) mengambil nilai 'value' yang baru dari klausa INSERT

// Siapkan Prepared Statement
// "sii" adalah tipe data untuk bind_param:
// s = string (untuk id_alternative, karena bisa jadi VARCHAR)
// i = integer (untuk id_criteria)
// d = double/float (untuk value, jika tipe data kolom 'value' di DB adalah DECIMAL atau FLOAT)
// Jika id_alternative di DB adalah INT, ganti "s" jadi "i".
// Jika value di DB adalah INT, ganti "d" jadi "i".

if ($stmt = $db->prepare($sql)) {
    // Sesuaikan tipe data bind_param dengan tipe data kolom di database Anda
    // Misalnya, jika id_alternative INT, id_criteria INT, value DECIMAL(5,2), gunakan "iid"
    // Saya contohkan di sini "sii" karena id_alternative seringkali VARCHAR, dan "d" untuk value
    $stmt->bind_param("iid", $id_alternative, $id_criteria, $value); // Asumsi: id_alternative INT, id_criteria INT, value DECIMAL/FLOAT

    if ($stmt->execute()) {
        header("location:./matrik.php");
        exit(); // Penting untuk menghentikan eksekusi setelah header redirect
    } else {
        echo "Error saat menyimpan/memperbarui data: " . $stmt->error;
    }
    $stmt->close(); // Tutup statement
} else {
    echo "Error menyiapkan statement: " . $db->error;
}

$db->close(); // Tutup koneksi database setelah selesai
?>