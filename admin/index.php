<?php
$conn = new mysqli(
    "db.fr-pari1.bengt.wasmernet.com",
    "a890400970b4800092c62a05eeea",
    "0694a890-4009-71fc-8000-31acc0d66b54",
    "userfeedbacks",
    10272
);

if ($conn->connect_error) {
    die("Database connection failed");
}

$sql = "
    SELECT id, name, email, phone, subject, message, created_at
    FROM contact_messages_two
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10 bg-white shadow-xl rounded-xl p-6">
  <h1 class="text-2xl font-bold mb-6">Contact Messages</h1>

  <div class="overflow-x-auto">
    <table class="w-full border border-gray-300 text-sm">
      <thead>
        <tr>
          <th class="border px-3 py-2">ID</th>
          <th class="border px-3 py-2">Name</th>
          <th class="border px-3 py-2">Email</th>
          <th class="border px-3 py-2">Phone</th>
          <th class="border px-3 py-2">Subject</th>
          <th class="border px-3 py-2">Message</th>
          <th class="border px-3 py-2">Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['id']) . '</td>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['name']) . '</td>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['email']) . '</td>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['phone']) . '</td>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['subject']) . '</td>';
                echo '<td class="border px-3 py-2 break-words max-w-xs">' . htmlspecialchars($row['message']) . '</td>';
                echo '<td class="border px-3 py-2">' . htmlspecialchars($row['created_at']) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr>';
            echo '<td colspan="7" class="text-center py-4">No records found</td>';
            echo '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
<?php
$conn->close();
?>
