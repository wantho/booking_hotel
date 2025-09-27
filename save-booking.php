<?php
// Buat / buka database SQLite
$db = new SQLite3('db.sqlite');

// Buat tabel booking jika belum ada
$db->exec("CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hotel TEXT,
    location TEXT,
    name TEXT,
    checkin TEXT,
    checkout TEXT,
    guests INTEGER,
    price INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Ambil data dari POST
$hotel = $_POST['hotel'];
$location = $_POST['location'];
$name = $_POST['name'];
$checkin = $_POST['checkin'];
$checkout = $_POST['checkout'];
$guests = (int) $_POST['guests'];
$price = (int) $_POST['price'];

// Simpan ke database
$stmt = $db->prepare("INSERT INTO bookings (hotel, location, name, checkin, checkout, guests, price)
                      VALUES (:hotel, :location, :name, :checkin, :checkout, :guests, :price)");
$stmt->bindValue(':hotel', $hotel, SQLITE3_TEXT);
$stmt->bindValue(':location', $location, SQLITE3_TEXT);
$stmt->bindValue(':name', $name, SQLITE3_TEXT);
$stmt->bindValue(':checkin', $checkin, SQLITE3_TEXT);
$stmt->bindValue(':checkout', $checkout, SQLITE3_TEXT);
$stmt->bindValue(':guests', $guests, SQLITE3_INTEGER);
$stmt->bindValue(':price', $price, SQLITE3_INTEGER);
$stmt->execute();

// Redirect ke halaman konfirmasi
header("Location: confirmation.php?success=1");
exit;
