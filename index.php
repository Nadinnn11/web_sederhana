<?php
// Data produk yang dijual
$produk = [
    [
        "nama" => "Paket single",
        "harga" => "100000",
        "durasi" => "60 menit",
        "benefit" => "5 free foto editing, 1 free strip cetak",
        "gambar" => "self.jpeg",
    ],
    [
        "nama" => "Paket duo",
        "harga" => "150000",
        "durasi" => "30 menit",
        "benefit" => "10 free foto editing, 2 free strip cetak",
        "gambar" => "duo.jpeg",
    ],
    [
        "nama" => "Paket circle (5-10 orang)",
        "harga" => "350000",
        "durasi" => "60 menit",
        "benefit" => "15 free foto editing,  free strip cetak",
        "gambar" => "circle.jpeg",
    ],
    [
        "nama" => "Paket indor (bebas custom 3 background)",
        "harga" => "250000",
        "durasi" => "30 menit",
        "benefit" => "10 free foto editing,  free strip cetak",
        "gambar" => "indor.jpeg",
    ],
    [
        "nama" => "Paket outdor",
        "harga" => "500000",
        "durasi" => "60 menit",
        "benefit" => "20 free foto editing,  free strip cetak",
        "gambar" => "outdor.jpeg",
    ],
    [
        "nama" => "Paket custom",
        "harga" => "400000",
        "durasi" => "40 menit",
        "benefit" => "15 free foto editing,  free strip cetak",
        "gambar" => "custom.jpeg",
    ]
];
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nandini studios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- START NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-info fixed-top">
      <div class="container">
          <a class="navbar-brand fw-bold" href="#">NANDINI STUDIOS</a>
            <button
              class="navbar-toggler"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#navbarContent"
            >
              <span class="navbar-toggler-icon"></span>
            </button>
      </div>
    </nav>
    <!-- END NAVBAR -->

    <!-- START HERO SECTION -->
    <section class="p-5 text-center" id="hero" style="margin-top: 70px">
        <h2>Nandini Studios</h2>
        <small class="lead"> Photobooth | Photostudio | Photography</small>
    </section>
    <!-- END HERO SECTION -->

    <!-- PRODUCT SECTION -->
    <div class="container text-center mb-4" id="filter-buttons">
      <button class="btn btn-outline-primary btn-cat active" data-cat="semua">Semua</button>
      <button class="btn btn-outline-primary btn-cat" data-cat="dibawah">Dibawah 300k</button>
      <button class="btn btn-outline-primary btn-cat" data-cat="diatas">Diatas 300k</button>
    </div>

    <div class="container p-5" id="product"> 
      <h3 class="fw-bold text-center mt-4 mb-5">PRODUCT</h3> 
      <div class="row">
          <?php foreach($produk as $item): 
              $cat = $item['harga'] < 300000 ? 'dibawah' : 'diatas';
          ?>
              <div class="col-md-4 mb-4 produk-card" data-cat="<?php echo $cat; ?>">
                <div class="card h-100">
                  <img src="img/<?php echo htmlspecialchars($item['gambar']); ?>" alt="<?php echo htmlspecialchars($item['nama']); ?>" class="card-img-top" />
                  <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($item['nama']); ?></h3>
                    <small class="card-text">Durasi <?php echo htmlspecialchars($item['durasi']); ?></small><br>
                    <small class="card-text"> <?php echo htmlspecialchars($item['benefit']); ?></small>
                    <p class="card-text fw-bold">Harga: Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                    <button class="btn btn-success btn-add" data-nama="<?php echo htmlspecialchars($item['nama']); ?>" data-harga="<?php echo $item['harga']; ?>">Tambah ke Keranjang</button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <!-- END PRODUCT SECTION -->

    <!-- KERANJANG -->
    <div class="container p-5">
      <h3>KERANJANG</h3>
      <ul id="keranjang-list" class="list-produk mb-3"></ul>
      <p id="total-harga" style="font-weight:bold;"></p>
    </div>
    <!-- END KERANJANG -->

    <!-- FOOTER -->
    <footer class="p-5 text-center">
      <small><p>Copyright &copy; Nandini Studios</p></small>
    </footer>
    <!-- END FOOTER -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="script.js"></script>
</body>
</html>