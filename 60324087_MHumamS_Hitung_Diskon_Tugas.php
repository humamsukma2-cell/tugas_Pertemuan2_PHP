<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Diskon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-lg border-0">

                    <!-- HEADER -->
                    <div class="card-header bg-success text-white text-center">
                        <h4 class="mb-0">🧾 Sistem Perhitungan Diskon</h4>
                        <small>Ringkasan Pembelian</small>
                    </div>

                    <?php
                    $nama_pembeli = "Budi Santoso";
                    $judul_buku = "Laravel Advanced";
                    $harga_satuan = 150000;
                    $jumlah_beli = 4;
                    $is_member = true;

                    $subtotal = $harga_satuan * $jumlah_beli;

                    if ($jumlah_beli >= 1 && $jumlah_beli <= 2) {
                        $persentase_diskon = 0;
                    } elseif ($jumlah_beli >= 3 && $jumlah_beli <= 5) {
                        $persentase_diskon = 10;
                    } elseif ($jumlah_beli >= 6 && $jumlah_beli <= 10) {
                        $persentase_diskon = 15;
                    } else {
                        $persentase_diskon = 20;
                    }

                    $diskon = $subtotal * ($persentase_diskon / 100);
                    $total_setelah_diskon1 = $subtotal - $diskon;

                    $diskon_member = 0;
                    if ($is_member) {
                        $diskon_member = $total_setelah_diskon1 * 0.05;
                    }

                    $total_setelah_diskon = $total_setelah_diskon1 - $diskon_member;
                    $ppn = $total_setelah_diskon * 0.11;
                    $total_akhir = $total_setelah_diskon + $ppn;
                    $total_hemat = $diskon + $diskon_member;
                    ?>

                    <div class="card-body">

                        <!-- INFO -->
                        <div class="mb-4">
                            <div class="row mb-2">
                                <div class="col-5 fw-bold">Nama Pembeli</div>
                                <div class="col-7">: <?php echo $nama_pembeli; ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 fw-bold">Judul Buku</div>
                                <div class="col-7">: <?php echo $judul_buku; ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 fw-bold">Harga Satuan</div>
                                <div class="col-7">: Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 fw-bold">Jumlah</div>
                                <div class="col-7">: <?php echo $jumlah_beli; ?> buku</div>
                            </div>
                            <div class="row">
                                <div class="col-5 fw-bold">Status</div>
                                <div class="col-7">:
                                    <?php if ($is_member): ?>
                                        <span class="badge bg-success">Member</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Non-member</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- TABEL -->
                        <h5 class="mb-3">Detail Perhitungan</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">

                                <tr>
                                    <td>Subtotal</td>
                                    <td class="text-end">
                                        Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Diskon (<?php echo $persentase_diskon; ?>%)</td>
                                    <td class="text-end text-danger">
                                        - Rp <?php echo number_format($diskon, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                                <?php if ($is_member): ?>
                                    <tr>
                                        <td>Diskon Member (5%)</td>
                                        <td class="text-end text-danger">
                                            - Rp <?php echo number_format($diskon_member, 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>

                                <tr>
                                    <td>Total setelah diskon</td>
                                    <td class="text-end">
                                        Rp <?php echo number_format($total_setelah_diskon, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>PPN (11%)</td>
                                    <td class="text-end">
                                        Rp <?php echo number_format($ppn, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                                <tr class="table-success">
                                    <td><strong>Total Akhir</strong></td>
                                    <td class="text-end fw-bold">
                                        Rp <?php echo number_format($total_akhir, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Total Hemat</td>
                                    <td class="text-end fw-bold text-danger">
                                        Rp <?php echo number_format($total_hemat, 0, ',', '.'); ?>
                                    </td>
                                </tr>

                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>