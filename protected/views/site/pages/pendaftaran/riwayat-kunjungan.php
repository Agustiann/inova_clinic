<?php $this->pageTitle = 'Riwayat Kunjungan Pasien'; ?>

<div class="url-section">
    <h2>Riwayat Kunjungan Pasien</h2>
</div>

<div class="add-btn">
    <a href="<?php echo Yii::app()->createUrl('site/addPasien'); ?>" class="btn-add-user">
        Tambah Data
    </a>
</div>

<div class="table-container">
    <table class="table-style display" id="pasien-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Jenis Kunjungan</th>
                <th>Keterangan Kunjungan</th>
                <th>Tanggal Kunjungan</th>
                <th>Dokter</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pasien as $index => $p): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= CHtml::encode($p->nama); ?></td>
                    <td><?= CHtml::encode($p->nik); ?></td>
                    <td><?= CHtml::encode($p->wilayah ? $p->wilayah->provinsi . " - " . $p->wilayah->kabupaten . " - " . $p->wilayah->kecamatan : ''); ?></td>
                    <td><?= CHtml::encode($p->tanggal_lahir); ?></td>
                    <td><?= CHtml::encode($p->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan'); ?></td>
                    
                    <td><?= CHtml::encode($p->kunjungan ? $p->kunjungan->jenis_kunjungan : ''); ?></td>
                    <td><?= CHtml::encode($p->keterangan_kunjungan); ?></td>
                    <td>
                        <?php 
                            date_default_timezone_set('Asia/Jakarta'); 
                            echo date('d-m-Y H:i:s', strtotime($p->created_at)); 
                        ?>
                    </td>
                    <td><?= CHtml::encode($p->dokter ? $p->dokter->nama_lengkap : ''); ?></td>
                    
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        $('#pasien-table').DataTable({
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
