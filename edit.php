<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM film WHERE id_film='$id'");
    $film = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_film   = $_POST['id_film'];

    $nama_film = mysqli_real_escape_string($koneksi, $_POST['nama_film']);
    $genre     = mysqli_real_escape_string($koneksi, $_POST['genre']);
    $sutradara = mysqli_real_escape_string($koneksi, $_POST['sutradara']);
    $durasi    = mysqli_real_escape_string($koneksi, $_POST['durasi']);
    $sinopsis  = mysqli_real_escape_string($koneksi, $_POST['sinopsis']);
    $status    = mysqli_real_escape_string($koneksi, $_POST['status']);

    if (!empty($_FILES['poster']['name'])) {
        $poster = $_FILES['poster']['name'];
        $tmp = $_FILES['poster']['tmp_name'];
        move_uploaded_file($tmp, "poster/" . $poster);
    } else {
        $poster = $_POST['poster_lama']; 
    }

    $sql = "UPDATE film SET 
                nama_film='$nama_film',
                genre='$genre',
                sutradara='$sutradara',
                durasi='$durasi',
                sinopsis='$sinopsis',
                status='$status',
                poster='$poster'
            WHERE id_film='$id_film'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark">
          <h4 class="mb-0">Edit Film</h4>
        </div>
        <div class="card-body">
          <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_film" value="<?= $film['id_film']; ?>">
            <input type="hidden" name="poster_lama" value="<?= $film['poster']; ?>">

            <div class="mb-3">
              <label class="form-label">Nama Film</label>
              <input type="text" class="form-control" name="nama_film" value="<?= $film['nama_film']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Genre</label>
              <input type="text" class="form-control" name="genre" value="<?= $film['genre']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Sutradara</label>
              <input type="text" class="form-control" name="sutradara" value="<?= $film['sutradara']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Durasi</label>
              <input type="text" class="form-control" name="durasi" value="<?= $film['durasi']; ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Sinopsis</label>
              <textarea class="form-control" name="sinopsis" rows="4" required><?= $film['sinopsis']; ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status" required>
                <option value="now playing" <?= $film['status']=='now playing' ? 'selected' : ''; ?>>Now Playing</option>
                <option value="upcoming" <?= $film['status']=='upcoming' ? 'selected' : ''; ?>>Upcoming</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Poster</label>
              <input type="file" class="form-control" name="poster">
              <div class="mt-2">
                <small class="text-muted">Poster lama:</small><br>
                <img src="poster/<?= $film['poster']; ?>" alt="Poster" class="img-thumbnail" style="max-height:150px;">
              </div>
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary">Kembali</a>
              <button type="submit" class="btn btn-warning">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>