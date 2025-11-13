<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php?action=produk">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?action=pelanggan">Pelanggan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?action=transaksi">Transaksi</a>
        </li>
        
      </ul>
      
    </div>
  </div>
</nav>
<hr>
    <h3>Transaksi Penjualan</h3>
    <hr>
    <table class="table">
        <head>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Kode Barang</th>
                <th scope="col">ID Pelanggan</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Total Harga</th>
                <th scope="col">Aksi</th>
            </tr>
        </head>
        <tbody>
            <?php
            $nomor = 1;
            foreach ($data as $dataTransaksi): ?>
            <tr>
                <th scope="row"><?php echo $nomor++; ?></th>
                <td><?= $dataTransaksi['kode_barang']; ?></td>
                <td><?= $dataTransaksi['id_pelanggan']; ?></td>
                <td><?= $dataTransaksi['jumlah']; ?></td>
                <td><?= $dataTransaksi['total_harga']; ?></td>
                <td>
                    <a class="btn btn-outline-warning" href="">Detail Transaksi</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>