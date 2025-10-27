<?php
session_start();
require_once 'koneksi.php';

if (!isset($_POST['username'], $_POST['password'])) {
    exit('Mohon isi username dan password!');
}

// Siapkan query untuk mencari user
$stmt = $koneksi->prepare('SELECT id, password FROM users WHERE username = ?');
$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$stmt->store_result();

// Cek jika user ditemukan
if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $password_hash_from_db);
    $stmt->fetch();

    // Verifikasi password yang diinput dengan yang ada di database
    if (password_verify($_POST['password'], $password_hash_from_db)) {
        // Jika berhasil, buat session dan redirect
        session_regenerate_id();
        $_SESSION['loggedin'] = TRUE;
        $_SESSION['name'] = $_POST['username'];
        $_SESSION['id'] = $id;
        header('Location: app.php');
        exit();
    }
}

// Jika username tidak ditemukan atau password salah, kembalikan ke login
header('Location: login.php?error=1');
exit();

?>