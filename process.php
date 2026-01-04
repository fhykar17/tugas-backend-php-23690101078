<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
  echo "Akses tidak valid";
  exit;
}

$name = trim(htmlspecialchars($_POST['name']));
$message = trim(htmlspecialchars($_POST['message']));

if (strlen($name) < 3) {
  echo "Nama minimal 3 karakter<br><a href='index.php'>Kembali</a>";
  exit;
}

if (strlen($message) < 10) {
  echo "Pesan minimal 10 karakter<br><a href='index.php'>Kembali</a>";
  exit;
}

echo "Terima kasih <b>$name</b>, pesan Anda: <i>$message</i>";
?>
