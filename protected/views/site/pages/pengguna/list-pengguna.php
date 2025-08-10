<?php $this->pageTitle = 'Data Pengguna'; ?>

<div class="url-section">
    <h2>Data Pengguna</h2>
</div>

<div class="add-btn">
    <a href="<?php echo Yii::app()->createUrl('site/addPengguna'); ?>" class="btn-add-user">
        Tambah Data
    </a>
</div>

<div class="table-container">
    <table class="table-style display" id="user-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Role</th>
                <th>Nama Lengkap</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $index => $user): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= CHtml::encode($user->username); ?></td>
                    <td><?= CHtml::encode($user->role); ?></td>
                    <td><?= CHtml::encode($user->nama_lengkap); ?></td>
                    <td style="text-align: center;">
                        <?php if ($user->role !== 'Admin'): ?>
                            <div class="action-btns">
                                <a href="<?php echo Yii::app()->createUrl('site/editPengguna', ['id' => $user->id]); ?>" title="Edit">
                                    <button><i class="fa-regular fa-pen-to-square"></i></button>
                                </a>
                                <a href="javascript:void(0);" class="btn-delete" data-id="<?= $user->id; ?>" title="Delete">
                                    <button><i class="fas fa-trash"></i></button>
                                </a>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#user-table').DataTable({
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
            const deleteUrl = '<?php echo Yii::app()->createUrl("site/deletePengguna"); ?>';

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
