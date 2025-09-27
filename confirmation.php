<?php
$db = new SQLite3('db.sqlite');
$result = $db->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 1");
$booking = $result->fetchArray(SQLITE3_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Konfirmasi Booking</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-lg mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold mb-4">Konfirmasi Booking</h1>
      <?php if ($booking): ?>
        <p><strong>Hotel:</strong> <?= htmlspecialchars($booking['hotel']) ?></p>
        <p><strong>Lokasi:</strong> <?= htmlspecialchars($booking['location']) ?></p>
        <p><strong>Nama:</strong> <?= htmlspecialchars($booking['name']) ?></p>
        <p><strong>Check-in:</strong> <?= $booking['checkin'] ?></p>
        <p><strong>Check-out:</strong> <?= $booking['checkout'] ?></p>
        <p><strong>Jumlah Tamu:</strong> <?= $booking['guests'] ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($booking['price'], 0, ',', '.') ?></p>
      <?php else: ?>
        <p class="text-gray-500 text-center">Tidak ada data booking.</p>
      <?php endif; ?>
      <a href="index.html" class="block mt-6 text-center py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
        Kembali ke Beranda
      </a>
    </div>
  </div>
</body>
</html>
