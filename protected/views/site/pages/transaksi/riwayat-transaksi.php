<?php $this->pageTitle = 'Data Transaksi'; ?>

<div class="url-section">
    <h2>Data Transaksi</h2>
</div>

<div class="table-container">
    <table class="table-style display" id="transaksi-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Tindakan</th>
                <th>Harga Tindakan</th>
                <th>Obat</th>
                <th>Jumlah Obat</th>
                <th>Harga Obat</th>
                <th>Total Harga</th>
                <th>Tanggal Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transaksi as $index => $item): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= CHtml::encode($item->pasien->nama); ?></td>
                    <td><?= CHtml::encode($item->user->nama_lengkap); ?></td>
                    <td><?= CHtml::encode($item->tindakan->nama_tindakan); ?></td>
                    <td>Rp <?= number_format($item->tindakan->harga, 0, ',', '.'); ?></td>
                    <td>
                        <?php
                        if (!empty($item->transaksiObats)) {
                            foreach ($item->transaksiObats as $key => $to) {
                                echo ($key + 1) . '. ' . CHtml::encode($to->obat->nama_obat) . '<br>';
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if (!empty($item->transaksiObats)) {
                            foreach ($item->transaksiObats as $to) {
                                echo CHtml::encode($to->jumlah) . '<br>';
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        if (!empty($item->transaksiObats)) {
                            foreach ($item->transaksiObats as $to) {
                                echo 'Rp ' . number_format($to->total_harga, 0, ',', '.') . '<br>';
                            }
                        }
                        ?>
                    </td>
                    <td>Rp <?= number_format($item->total_harga, 0, ',', '.'); ?></td>
                    <td>
                        <?php
                        $datetime = new DateTime($item->tanggal_kunjungan);
                        $datetime->setTimezone(new DateTimeZone('Asia/Jakarta'));
                        echo $datetime->format('d-m-Y') . '<br>';
                        echo $datetime->format('H:i:s');
                        ?>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#transaksi-table').DataTable({
            responsive: true,
            pageLength: 10,
            language: {
                search: "Cari:",
                zeroRecords: "Tidak ada data ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(difilter dari total _MAX_ data)",
                lengthMenu: "Tampilkan _MENU_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>