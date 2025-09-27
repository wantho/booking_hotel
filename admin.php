<?php
$db = new SQLite3('db.sqlite');
$result = $db->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Daftar Booking</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Daftar Booking</h1>
    <table class="w-full bg-white shadow rounded-lg">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="p-3">Nama</th>
          <th class="p-3">Hotel</th>
          <th class="p-3">Lokasi</th>
          <th class="p-3">Check-in</th>
          <th class="p-3">Check-out</th>
          <th class="p-3">Tamu</th>
          <th class="p-3">Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)): ?>
          <tr class="border-b">
            <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['hotel']) ?></td>
            <td class="p-3"><?= htmlspecialchars($row['location']) ?></td>
            <td class="p-3"><?= $row['checkin'] ?></td>
            <td class="p-3"><?= $row['checkout'] ?></td>
            <td class="p-3"><?= $row['guests'] ?></td>
            <td class="p-3">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
