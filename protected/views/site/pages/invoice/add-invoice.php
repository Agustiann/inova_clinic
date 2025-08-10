<?php
$this->pageTitle = 'Tambah Invoice';
?>

<h2>Data Invoice</h2>

<?php echo CHtml::beginForm('', 'post', ['enctype' => 'multipart/form-data']); ?>
<div class="data-invoice">
    <div class="subtitle-invoice">
        <p class="subtitle-name"><strong>Nama Pasien</strong></p>
        <p class="subtitle-point">:</p>
        <p class="subtitle-subname"><?= CHtml::encode($transaksi->pasien->nama); ?></p>
    </div>
    <div class="subtitle-invoice">
        <p class="subtitle-name"><strong>Nama Dokter</strong></p>
        <p class="subtitle-point">:</p>
        <p class="subtitle-subname"><?= CHtml::encode($transaksi->user->nama_lengkap); ?></p>
    </div>
    <div class="subtitle-invoice">
        <p class="subtitle-name"><strong>Tanggal Kunjungan</strong></p>
        <p class="subtitle-point">:</p>
        <p class="subtitle-subname"><?= date('Y-m-d H:i:s', strtotime($transaksi->tanggal_kunjungan)); ?></p>
    </div>

    <div class="subtitle-invoice">
        <div class="obat-title">
            <p class="subtitle-name"><strong>Tindakan</strong></p>
        </div>

        <div class="obat-subtitle">
            <p><?= CHtml::encode($transaksi->tindakan->nama_tindakan) ?></p>
        </div>
        <p class="obat-point">:</p>
        <div class="obat-price">
            <p><?= 'Rp ' . number_format($transaksi->tindakan->harga, 0, ',', '.'); ?></p>
        </div>
    </div>
    <div class="subtitle-invoice">
        <div class="obat-title">
            <p><strong>Obat</strong></p>
        </div>

        <div class="obat-subtitle">
            <ul>
                <?php foreach ($transaksi->transaksiObats as $index => $to): ?>
                    <li>
                        <?= CHtml::encode($to->obat->nama_obat) . ' x' . $to->jumlah; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p class="obat-point">:</p>
        <div class="obat-price">
            <ul>
                <?php foreach ($transaksi->transaksiObats as $index => $to): ?>
                    <li>
                        <?= 'Rp ' . number_format($to->total_harga, 0, ',', '.'); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="subtitle-invoice">
        <p class="subtitle-name"><strong>Total Tagihan</strong></p>
        <p class="subtitle-point">:</p>
        <p class="subtitle-subname">Rp <?= number_format($transaksi->total_harga, 0, ',', '.'); ?></p>
    </div>
</div>

<?php if ($model->hasErrors()): ?>
    <div class="error-message" style="color:red; margin-bottom: 15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<input type="hidden" id="total_tagihan" value="<?= (int)$transaksi->total_harga; ?>">
<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'total_bayar'); ?>
    <?php echo CHtml::activeTextField($model, 'total_bayar', [
        'id' => 'total_bayar_input',
        'required' => true,
        'autocomplete' => 'off',
        'style' => 'border:1px solid #ccc;'
    ]); ?>
    <small id="total_bayar_error" style="color:red; display:none;">Harap input dana sesuai total tagihan!</small>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'metode_bayar'); ?>
    <?php echo CHtml::activeTextField($model, 'metode_bayar', ['required' => true]); ?>
</div>

<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalBayarInput = document.getElementById('total_bayar_input');
        const totalTagihan = parseInt(document.getElementById('total_tagihan').value);
        const errorText = document.getElementById('total_bayar_error');
        const submitButton = document.getElementById('submit_button');
        const form = document.getElementById('invoice_form');

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function validateTotalBayar() {
            const inputVal = totalBayarInput.value.replace(/\D/g, '');
            const entered = inputVal ? parseInt(inputVal) : 0;

            if (entered === totalTagihan) {
                totalBayarInput.style.border = '2px solid green';
                errorText.style.display = 'none';
                submitButton.disabled = false;
            } else {
                totalBayarInput.style.border = '2px solid red';
                errorText.style.display = 'inline';
                submitButton.disabled = true;
            }
        }

        totalBayarInput.addEventListener('input', validateTotalBayar);
        form.addEventListener('submit', function(e) {
            validateTotalBayar();
            if (submitButton.disabled) {
                e.preventDefault();
            }
        });
    });
</script>