<?php
$this->pageTitle = "Dashboard - " . Yii::app()->name;
?>

<h1>Dashboard Klinik</h1>

<div class="cards">
    <div class="card">
        <h3>Jumlah Obat Tersedia</h3>
        <p><?= CHtml::encode($totalObat) ?></p>
    </div>
    <div class="card">
        <h3>Pasien Hari Ini</h3>
        <p><?= CHtml::encode($jumlahPasienHariIni) ?></p>
    </div>
    <div class="card">
        <h3>Kunjungan Bulan Ini</h3>
        <p><?= CHtml::encode($jumlahPasienBulanIni) ?></p>
    </div>
    <div class="card">
        <h3>Total Tindakan</h3>
        <p><?= CHtml::encode($totalTindakan) ?></p>
    </div>

</div>

<!-- Grafik -->
<div class="charts">
    <div class="chart-card">
        <h3 style="text-align:center;">Obat Paling Sering Diresepkan</h3>
        <canvas id="obatChart"></canvas>
    </div>

    <div class="chart-card">
        <h3 style="text-align:center;">Kunjungan Pasien per Bulan</h3>
        <canvas id="kunjunganChart"></canvas>
    </div>
</div>

<div class="charts">
    <div class="chart-card">
        <h3 style="text-align:center;">Pasien Terbaru</h3>
        <ul>
            <?php foreach ($pasienTerbaru as $pasien): ?>
                <li><?= CHtml::encode($pasien['nama']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="chart-card pie-chart-card">
        <h3 style="text-align:center;">Tindakan Medis Terbanyak</h3>
        <canvas id="tindakanChart"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const dataObat = {
        labels: <?= json_encode(array_column($obatSering, 'nama_obat')) ?>,
        data: <?= json_encode(array_map(fn($item) => (int)$item['total_resep'], $obatSering)) ?>
    };

    const dataKunjungan = {
        labels: <?= json_encode(array_column($kunjunganBulan, 'bulan')) ?>,
        data: <?= json_encode(array_map(fn($item) => (int)$item['jumlah'], $kunjunganBulan)) ?>
    };

    const dataTindakan = {
        labels: <?= json_encode(array_column($tindakanTerbanyak, 'nama_tindakan')) ?>,
        data: <?= json_encode(array_map(fn($item) => (int)$item['jumlah'], $tindakanTerbanyak)) ?>
    };

    new Chart(document.getElementById('obatChart'), {
        type: 'bar',
        data: {
            labels: dataObat.labels,
            datasets: [{
                label: 'Jumlah Resep',
                data: dataObat.data,
                backgroundColor: '#2b9cff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('kunjunganChart'), {
        type: 'line',
        data: {
            labels: dataKunjungan.labels,
            datasets: [{
                label: 'Jumlah Pasien',
                data: dataKunjungan.data,
                borderColor: '#305f72',
                backgroundColor: 'rgba(48,95,114,0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });


    new Chart(document.getElementById('tindakanChart'), {
        type: 'pie',
        data: {
            labels: dataTindakan.labels,
            datasets: [{
                data: dataTindakan.data,
                backgroundColor: ['#2b9cff', '#27c29a', '#F4EBC1', '#ff6b6b', '#9aa6b2']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>