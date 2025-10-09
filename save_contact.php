<?php
include 'koneksi.php';

$nama   = trim($_POST['nama']);
$email  = trim($_POST['email']);
$subjek = trim($_POST['subjek']);
$pesan  = trim($_POST['pesan']);

if ($nama && $email && $pesan) {
  $stmt = $conn->prepare("INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nama, $email, $subjek, $pesan);

  if ($stmt->execute()) {
    echo '<div class="alert alert-success">✅ Thank you, your message has been sent successfully!</div>';
  } else {
    echo '<div class="alert alert-danger">❌ Failed to send your message. Please try again later.</div>';
  }

  $stmt->close();
} else {
  echo '<div class="alert alert-warning">⚠️ Please fill all required fields.</div>';
}

$conn->close();
?>
