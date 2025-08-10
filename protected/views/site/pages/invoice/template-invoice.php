<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    table, th, td {
        border: 1px solid black;
        padding: 5px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
</style>

<h2>INVOICE PEMBAYARAN</h2>
<p><strong>Pasien:</strong> <?= CHtml::encode($transaksi->pasien->nama); ?></p>
<p><strong>Dokter:</strong> <?= CHtml::encode($transaksi->user->nama_lengkap); ?></p>
<p><strong>Tanggal:</strong> <?= date('Y-m-d H:i:s', strtotime($transaksi->tanggal_kunjungan)); ?></p>

<h3>Detail Tindakan</h3>
<table>
    <tr>
        <th>Nama Tindakan</th>
        <th>Harga</th>
    </tr>
    <tr>
        <td><?= CHtml::encode($transaksi->tindakan->nama_tindakan); ?></td>
        <td>Rp <?= number_format($transaksi->tindakan->harga, 0, ',', '.'); ?></td>
    </tr>
</table>

<h3>Obat</h3>
<table>
    <tr>
        <th>No</th>
        <th>Nama Obat</th>
        <th>Jumlah</th>
        <th>Harga Total</th>
    </tr>
    <?php foreach ($transaksi->transaksiObats as $index => $to): ?>
        <tr>
            <td><?= $index + 1; ?></td>
            <td><?= CHtml::encode($to->obat->nama_obat); ?></td>
            <td><?= $to->jumlah; ?></td>
            <td>Rp <?= number_format($to->total_harga, 0, ',', '.'); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p><strong>Total Bayar:</strong> Rp <?= number_format($invoice->total_bayar, 0, ',', '.'); ?></p>
<p><strong>Metode Bayar:</strong> <?= CHtml::encode($invoice->metode_bayar); ?></p>

<p>-- Terima kasih telah berkunjung --</p>
