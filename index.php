<?php
include "koneksi.php";

$upcoming = $koneksi->query("SELECT * FROM film WHERE status='upcoming'");
$nowplaying = $koneksi->query("SELECT * FROM film WHERE status='now playing'");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_film = $_POST['nama_film'];
    $genre = $_POST['genre'];
    $sutradara = $_POST['sutradara'];
    $durasi = $_POST['durasi'];
    $sinopsis = $_POST['sinopsis'];
    $status = $_POST['status'];

    $poster = "";
    if (!empty($_FILES["poster"]["name"])) {
        $targetDir = "poster/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $filename = time() . "_" . basename($_FILES["poster"]["name"]);
        $poster = $filename;
        move_uploaded_file($_FILES["poster"]["tmp_name"], $targetDir . $filename);
    }

    $sql = "INSERT INTO film (nama_film, genre, sutradara, durasi, poster, sinopsis, status) 
            VALUES ('$nama_film', '$genre', '$sutradara', '$durasi', '$poster', '$sinopsis', '$status')";
    $koneksi->query($sql);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Film App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="text-center mb-4">Film App</h2>

  <!-- Form Tambah Film -->
  <div class="card p-4 mb-4 shadow-sm">
    <h5>Tambah Film Baru</h5>
    <form method="POST" enctype="multipart/form-data" class="mb-5">
      <div class="mb-3">
        <label class="form-label">Nama Film</label>
        <input type="text" class="form-control" name="nama_film" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Genre</label>
        <select class="form-select" name="genre" required>
          <option value="">-- Pilih Genre --</option>
          <option value="Action">Action</option>
          <option value="Drama">Drama</option>
          <option value="Comedy">Comedy</option>
          <option value="Romance">Romance</option>
          <option value="Horror">Horror</option>
          <option value="Thriller">Thriller</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Sutradara</label>
        <input type="text" class="form-control" name="sutradara" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Durasi (HH:MM:SS)</label>
        <input type="time" class="form-control" name="durasi" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Poster</label>
        <input type="file" class="form-control" name="poster" accept="image/*" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Sinopsis</label>
        <textarea class="form-control" name="sinopsis" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select class="form-select" name="status" required>
          <option value="now_playing">Now Playing</option>
          <option value="upcoming">Upcoming</option>
        </select>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>

  <!-- Now Playing -->
  <h2 class="mb-3">Now Playing</h2>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php while($row = mysqli_fetch_assoc($nowplaying)) : ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <img src="poster/<?= $row['poster']; ?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="<?= $row['nama_film']; ?>">
          <div class="card-body">
            <h6 class="card-title"><?= $row['nama_film']; ?></h6>
            <p class="mb-1"><b>Genre:</b> <?= $row['genre']; ?></p>
            <p class="mb-1"><b>Sutradara:</b> <?= $row['sutradara']; ?></p>
            <p class="mb-1"><b>Durasi:</b> <?= $row['durasi']; ?></p>
            <p class="small text-muted"><?= substr($row['sinopsis'], 0, 60); ?>...</p>
          </div>
          <div class="card-footer text-center">
            <a href="edit.php?id=<?= $row['id_film']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
            <a href="hapus.php?id=<?= $row['id_film']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
<br>
  <hr>

  <h2 class="mt-5 mb-3">Upcoming</h2>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3">
    <?php while($row = mysqli_fetch_assoc($upcoming)) : ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <img src="poster/<?= $row['poster']; ?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="<?= $row['nama_film']; ?>">
          <div class="card-body">
            <h6 class="card-title"><?= $row['nama_film']; ?></h6>
            <p class="mb-1"><b>Genre:</b> <?= $row['genre']; ?></p>
            <p class="mb-1"><b>Sutradara:</b> <?= $row['sutradara']; ?></p>
            <p class="mb-1"><b>Durasi:</b> <?= $row['durasi']; ?></p>
            <p class="small text-muted"><?= substr($row['sinopsis'], 0, 60); ?>...</p>
          </div>
          <div class="card-footer text-center">
            <a href="edit.php?id=<?= $row['id_film']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
            <a href="hapus.php?id=<?= $row['id_film']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus film ini?')">Hapus</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body>
</html>
