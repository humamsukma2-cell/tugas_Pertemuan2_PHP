<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Informasi Buku</h1>

        <?php
        //data buku
        $judul = "Pemrograman Web dengan PHP";
        $pengarang = "Budi Raharjo";
        $penerbit = "Informatika";
        $tahun_terbit = 2023;
        $harga = 110000;
        $stok = 10;
        $isbn = "506-602_1084-56-7";
        $kategori = "Pemrograman";
        $bahasa = "Indonesia";
        $halaman = 358;
        $berat = 440;
        ?>

        <?php
        //data buku 2
        $judul2 = "Pemrograman Python";
        $pengarang2 = "Kusuma Wibowo";
        $penerbit2 = "Gramedia";
        $tahun_terbit2 = 2022;
        $harga2 = 69000;
        $stok2 = 23;
        $isbn2 = "092-692-9934-61-8";
        $kategori2 = "Pemrograman";
        $bahasa2 = "Indonesia";
        $halaman2 = 276;
        $berat2 = 380;
        ?>

        <?php
        //data buku 3
        $judul3 = "Mengenal HTML & CSS";
        $pengarang3 = "Siti Aminah";
        $penerbit3 = "Gramedia";
        $tahun_terbit3 = 2023;
        $harga3 = 167000;
        $stok3 = 5;
        $isbn3 = "789-699-1234-56-7";
        $kategori3 = "Web Design";
        $bahasa3 = "Inggris";
        $halaman3 = 220;
        $berat3 = 390;
        ?>

        <?php
        //data buku 4
        $judul4 = "Belajar Database dengan MySQL";
        $pengarang4 = "Arhan Maulana";
        $penerbit4 = "Gramedia";
        $tahun_terbit4 = 2021;
        $harga4 = 138000;
        $stok4 = 15;
        $isbn4 = "123-456-7899-22_0";
        $kategori4 = "Database";
        $bahasa4 = "Indonesia";
        $halaman4 = 500;
        $berat4 = 500;
        ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul; ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang; ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit; ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit; ?></td>
                    </tr>
                    <tr>
                        <th> ISBN</th>
                        <td>: <?php echo $isbn; ?></td>
                    </tr>
                    <tr>
                        <th> Harga</th>
                        <td>: Rp <?php echo number_format($harga, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th> Stok</th>
                        <td>: <?php echo $stok; ?> buku</td>
                    </tr>
                    <tr>
                        <th> Kategori </th>
                        <td>: <span class="badge bg-primary"><?php echo $kategori; ?></span></td>
                    </tr>
                    <tr>
                        <th> Bahasa </th>
                        <td>: <?php echo $bahasa; ?></td>
                    </tr>
                    <tr>
                        <th> Halaman</th>
                        <td>: <?php echo $halaman; ?></td>
                    </tr>
                    <tr>
                        <th> Berat</th>
                        <td>: <?php echo $berat; ?> Gram</td>
                    </tr>

                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul2; ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang2; ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit2; ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit2; ?></td>
                    </tr>
                    <tr>
                        <th> ISBN</th>
                        <td>: <?php echo $isbn2; ?></td>
                    </tr>
                    <tr>
                        <th> Harga</th>
                        <td>: Rp <?php echo number_format($harga2, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th> Stok</th>
                        <td>: <?php echo $stok2; ?> buku</td>
                    </tr>
                    <tr>
                        <th> Kategori </th>
                        <td>: <span class="badge bg-primary"><?php echo $kategori2; ?></span></td>
                    </tr>
                    <tr>
                        <th> Bahasa </th>
                        <td>: <?php echo $bahasa2; ?></td>
                    </tr>
                    <tr>
                        <th> Halaman</th>
                        <td>: <?php echo $halaman2; ?></td>
                    </tr>
                    <tr>
                        <th> Berat</th>
                        <td>: <?php echo $berat2; ?> Gram</td>
                    </tr>

                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul3; ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang3; ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit3; ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit3; ?></td>
                    </tr>
                    <tr>
                        <th> ISBN</th>
                        <td>: <?php echo $isbn3; ?></td>
                    </tr>
                    <tr>
                        <th> Harga</th>
                        <td>: Rp <?php echo number_format($harga3, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th> Stok</th>
                        <td>: <?php echo $stok3; ?> buku</td>
                    </tr>
                    <tr>
                        <th> Kategori </th>
                        <td>: <span class="badge bg-danger"><?php echo $kategori3; ?></span></td>
                    </tr>
                    <tr>
                        <th> Bahasa </th>
                        <td>: <?php echo $bahasa3; ?></td>
                    </tr>
                    <tr>
                        <th> Halaman</th>
                        <td>: <?php echo $halaman3; ?></td>
                    </tr>
                    <tr>
                        <th> Berat</th>
                        <td>: <?php echo $berat3; ?> Gram</td>
                    </tr>

                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul4; ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang4; ?></td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit4; ?></td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit4; ?></td>
                    </tr>
                    <tr>
                        <th> ISBN</th>
                        <td>: <?php echo $isbn4; ?></td>
                    </tr>
                    <tr>
                        <th> Harga</th>
                        <td>: Rp <?php echo number_format($harga4, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th> Stok</th>
                        <td>: <?php echo $stok4; ?> buku</td>
                    </tr>
                    <tr>
                        <th> Kategori </th>
                        <td>: <span class="badge bg-warning"><?php echo $kategori4; ?></span></td>
                    </tr>
                    <tr>
                        <th> Bahasa </th>
                        <td>: <?php echo $bahasa4; ?></td>
                    </tr>
                    <tr>
                        <th> Halaman</th>
                        <td>: <?php echo $halaman4; ?></td>
                    </tr>
                    <tr>
                        <th> Berat</th>
                        <td>: <?php echo $berat4; ?> Gram</td>
                    </tr>

                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>