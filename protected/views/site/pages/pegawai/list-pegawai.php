<?php $this->pageTitle = 'Data Pegawai'; ?>

<div class="url-section">
    <h2>Data Pegawai</h2>
</div>

<div class="add-btn">
    <a href="<?php echo Yii::app()->createUrl('site/addPegawai'); ?>" class="btn-add-user">
        Tambah Data
    </a>
</div>

<div class="table-container">
    <table class="table-style display" id="pegawai-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th>Phone</th>
                <th>Email</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pegawai as $index => $item): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= CHtml::encode($item->nama); ?></td>
                    <td><?= CHtml::encode($item->jabatan); ?></td>
                    <td><?= CHtml::encode($item->alamat); ?></td>
                    <td><?= CHtml::encode($item->phone); ?></td>
                    <td><?= CHtml::encode($item->email); ?></td>
                    <td style="text-align: center;">
                        <div class="action-btns">
                            <a href="<?php echo Yii::app()->createUrl('site/editPegawai', ['id' => $item->id]); ?>" title="Edit">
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
        $('#pegawai-table').DataTable({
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
            const deleteUrl = '<?php echo Yii::app()->createUrl("site/deletePegawai"); ?>';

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
