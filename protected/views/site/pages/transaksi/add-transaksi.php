<?php
$this->pageTitle = "Tambah Transaksi - " . Yii::app()->name;
?>

<h2>Tambah Transaksi</h2>

<?php if ($model->hasErrors()): ?>
    <div class="error-message" style="color:red;margin-bottom:15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(['site/addTransaksi'], 'post'); ?>

<div class="form-group">
    <?php echo CHtml::label('Pasien', 'pasien_id'); ?>
    <?php
    echo CHtml::dropDownList(
        'pasien_id',
        null,
        CHtml::listData($pasien, 'id', 'nama'),
        ['prompt' => ' Pilih Pasien ', 'required' => true, 'id' => 'pasien_id']
    );
    ?>
</div>

<div class="form-group">
    <?php echo CHtml::label('Tindakan', 'tindakan_id'); ?>
    <?php
    echo CHtml::dropDownList(
        'tindakan_id',
        null,
        CHtml::listData($tindakan, 'id', function ($data) {
            return $data->nama_tindakan . ' (Rp ' . number_format($data->harga, 0, ',', '.') . ')';
        }),
        ['prompt' => ' Pilih Tindakan ', 'required' => true, 'id' => 'tindakan_id']
    );
    ?>
</div>

<div class="form-group">
    <label>Obat:</label>
    <div id="obat-list">
        <div class="obat-item">
            <div class="nama-obat">
                <?php
                echo CHtml::dropDownList(
                    'obat_id[]',
                    null,
                    CHtml::listData($obat, 'id', function ($data) {
                        return $data->nama_obat . ' (Rp ' . number_format($data->harga, 0, ',', '.') . ')';
                    }),
                    ['prompt' => ' Pilih Obat ', 'required' => true]
                );
                ?>
            </div>
            <div class="jumlah-obat">
                <input type="number" name="jumlah[]" value="1" min="1">
            </div>

        </div>
    </div>
    <button type="button" onclick="addObat()" class="add-obat-btn">Tambah Obat</button>
</div>

<br>

<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>


<script>
    function addObat() {
        const container = document.getElementById('obat-list');
        const newItem = document.createElement('div');
        newItem.className = 'obat-item';
        newItem.innerHTML = `<div class="nama-obat">
                <?php
                echo CHtml::dropDownList(
                    'obat_id[]',
                    null,
                    CHtml::listData($obat, 'id', function ($data) {
                        return $data->nama_obat . ' (Rp ' . number_format($data->harga, 0, ',', '.') . ')';
                    }),
                    ['prompt' => ' Pilih Obat ', 'required' => true]
                );
                ?>
            </div>
    <div class="jumlah-obat">
                <input type="number" name="jumlah[]" value="1" min="1">
            </div>
    <button type="button" onclick="removeObat(this)"><i class="fa-solid fa-minus"></i></button>`;
        container.appendChild(newItem);
    }

    function removeObat(button) {
        button.parentElement.remove();
    }
</script>