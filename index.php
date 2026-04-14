<?php
// Ambil data dari API
$json = file_get_contents("http://universities.hipolabs.com/search?country=Indonesia");

// Ubah JSON ke array
$data = json_decode($json, true);

// Validasi data
if (!$data) {
    die("Gagal mengambil data universitas.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Universitas Di Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h1 class="text-center">Daftar Universitas Di Indonesia</h1>

  <div class="row">
    <?php foreach (array_slice($data, 0, 90) as $row) { ?>
      <div class="col-md-4 mt-3">
        <div class="card shadow-lg h-100">
          <div class="card-body">
            <h5 class="card-title"><?= $row['name'] ?></h5>
            <p class="card-text">
              <strong>Domain:</strong> <?= $row['domains'][0] ?><br>
              <strong>Website:</strong>
              <a href="<?= $row['web_pages'][0] ?>" target="_blank">
                <?= $row['web_pages'][0] ?>
              </a>
            </p>
            <a href="<?= $row['web_pages'][0] ?>" target="_blank" class="btn btn-primary">
              Kunjungi Website
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

</body>
</html>