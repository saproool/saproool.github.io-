<?php

// Ini adalah password yang kita ketik
$password_diketik = 'admin123';

// Ini adalah password terenkripsi yang kita simpan (sama seperti di database untuk user 'stance')
$password_hash = '$2y$10$7J7y5b1f3d8f9g0h1i2j3u.g.I/f1w2h3i4j5k6l7eKm.o.p.q';

echo "<h3>Tes Verifikasi Password PHP</h3>";
echo "<p>Password yang diinput: " . $password_diketik . "</p>";
echo "<p>Hash dari database: " . $password_hash . "</p>";

// Coba verifikasi
if (password_verify($password_diketik, $password_hash)) {
    echo "<h2 style='color: green;'>BERHASIL: Fungsi password_verify() bekerja!</h2>";
} else {
    echo "<h2 style='color: red;'>GAGAL: Fungsi password_verify() TIDAK bekerja!</h2>";
}

?>