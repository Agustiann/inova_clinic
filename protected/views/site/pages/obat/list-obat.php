<?php $this->pageTitle = 'Data Obat'; ?>

<div class="url-section">
    <h2>Data Obat</h2>
</div>

<div class="add-btn">
    <a href="<?php echo Yii::app()->createUrl('site/addObat'); ?>" class="btn-add-user">
        Tambah Data
    </a>
</div>

<div class="table-container">
    <table class="table-style display" id="obat-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($obat as $index => $item): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= CHtml::encode($item->nama_obat); ?></td>
                    <td><?= CHtml::encode($item->satuan); ?></td>
                    <td><?= number_format($item->harga, 0, ',', '.'); ?></td>
                    <td><?= $item->stok; ?></td>
                    <td style="text-align: center;">
                        <div class="action-btns">
                            <a href="<?php echo Yii::app()->createUrl('site/editObat', ['id' => $item->id]); ?>" title="Edit">
                                <button><i class="fa-regular fa-pen-to-square"></i></button>
                            </a>
                            <a href="javascript:void(0);" class="btn-delete" data-id="<?= $item->id; ?>" title="Delete">
                                <button><i class="fas fa-trash"></i></button>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#obat-table').DataTable({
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

        $('.btn-delete').on('click', function() {
            const id = $(this).data('id');
            const deleteUrl = '<?php echo Yii::app()->createUrl("site/deleteObat"); ?>';

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#76BA99',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(deleteUrl, { id: id }, function() {
                        location.reload();
                    });
                }
            });
        });
    });
</script>
