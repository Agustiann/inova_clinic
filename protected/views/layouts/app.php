<?php
function isActive($controller, $actions = []) {
    $currentController = Yii::app()->controller->id;
    $currentAction = Yii::app()->controller->action->id;

    if ($currentController !== $controller) {
        return '';
    }

    if (!is_array($actions)) {
        $actions = [$actions];
    }

    if (empty($actions)) {
        return 'active';
    }

    return in_array($currentAction, $actions) ? 'active' : '';
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="language" content="en">
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>

<body>

    <div class="app">
        <!-- Sidebar -->
        <aside class="sidebar" aria-label="Sidebar">
            <div class="brand">
                <div class="logo">
                    <img src="<?php echo Yii::app()->request->baseUrl; ?>/css/logo.png" alt="Logo Image" alt="">
                </div>
                <div>
                    <div style="font-size:13px;color:#2b9cff;font-weight:700">Inova Medika</div>
                    <div style="font-size:12px;color:var(--muted)">Klinik</div>
                </div>
            </div>

            <?php
            $role = Yii::app()->user->role;

            if ($role === 'Admin'): ?>
                <nav class="nav" aria-label="Main navigation">
                    <a class="<?php echo isActive('site', 'dashboard'); ?>" href="<?php echo Yii::app()->createUrl('site/dashboard'); ?>">
                        <i class="fa fa-chart-pie"></i> Dashboard
                    </a>
                    <p>MASTER DATA</p>
                    <a class="<?php echo isActive('site', ['listWilayah', 'addWilayah', 'editWilayah']); ?>" href="<?php echo Yii::app()->createUrl('site/listWilayah'); ?>">
                        <i class="fa-solid fa-map-location"></i> Wilayah
                    </a>
                    <a class="<?php echo isActive('site', ['listPengguna', 'addPengguna', 'editPengguna']); ?>" href="<?php echo Yii::app()->createUrl('site/listPengguna'); ?>">
                        <i class="fa-solid fa-user"></i> Pengguna
                    </a>
                    <a class="<?php echo isActive('site', ['listPegawai', 'addPegawai', 'editPegawai']); ?>" href="<?php echo Yii::app()->createUrl('site/listPegawai'); ?>">
                        <i class="fa-solid fa-user-tie"></i> Pegawai
                    </a>
                    <a class="<?php echo isActive('site', ['listKunjungan', 'addKunjungan', 'editKunjungan']); ?>" href="<?php echo Yii::app()->createUrl('site/listKunjungan'); ?>">
                        <i class="fa-solid fa-file-medical"></i> Kunjungan
                    </a>
                    <a class="<?php echo isActive('site', ['listTindakan', 'addTindakan', 'editTindakan']); ?>" href="<?php echo Yii::app()->createUrl('site/listTindakan'); ?>">
                        <i class="fa-solid fa-table-list"></i> Tindakan
                    </a>
                    <a class="<?php echo isActive('site', ['listObat', 'addObat', 'editObat']); ?>" href="<?php echo Yii::app()->createUrl('site/listObat'); ?>">
                        <i class="fa-solid fa-pills"></i> Obat
                    </a>
                </nav>
            <?php elseif ($role === 'Petugas_pendaftaran'): ?>
                <nav class="nav" aria-label="Main navigation">
                    <a class="<?php echo isActive('site', 'dashboard'); ?>" href="<?php echo Yii::app()->createUrl('site/dashboard'); ?>">
                        <i class="fa fa-chart-pie"></i> Dashboard
                    </a>
                    <p>PENDAFTARAN PASIEN</p>
                    <a class="<?php echo isActive('site', 'addPasien'); ?>" href="<?php echo Yii::app()->createUrl('site/addPasien'); ?>">
                        <i class="fa-solid fa-rectangle-list"></i> Formulir
                    </a>
                    <a class="<?php echo isActive('site', 'listPasien'); ?>" href="<?php echo Yii::app()->createUrl('site/listPasien'); ?>">
                        <i class="fa-solid fa-laptop-medical"></i> Riwayat
                    </a>
                </nav>
            <?php elseif ($role === 'Dokter'): ?>
                <nav class="nav" aria-label="Main navigation">
                    <a class="<?php echo isActive('site', 'dashboard'); ?>" href="<?php echo Yii::app()->createUrl('site/dashboard'); ?>">
                        <i class="fa fa-chart-pie"></i> Dashboard
                    </a>
                    <p>TINDAKAN</p>
                    <a class="<?php echo isActive('site', 'addTransaksi'); ?>" href="<?php echo Yii::app()->createUrl('site/addTransaksi'); ?>">
                        <i class="fa-solid fa-notes-medical"></i> Tindakan
                    </a>
                    <a class="<?php echo isActive('site', 'listTransaksi'); ?>" href="<?php echo Yii::app()->createUrl('site/listTransaksi'); ?>">
                        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat
                    </a>
                </nav>
            <?php elseif ($role === 'Kasir'): ?>
                <nav class="nav" aria-label="Main navigation">
                    <a class="<?php echo isActive('site', 'dashboard'); ?>" href="<?php echo Yii::app()->createUrl('site/dashboard'); ?>">
                        <i class="fa fa-chart-pie"></i> Dashboard
                    </a>
                    <p>INVOICE</p>
                    <a class="<?php echo isActive('site', 'listInvoice'); ?>" href="<?php echo Yii::app()->createUrl('site/listInvoice'); ?>">
                        <i class="fa-solid fa-file-invoice"></i> List Invoice
                    </a>
                </nav>
            <?php endif; ?>

            <div class="new-transaction">
                <a class="btn" href="<?php echo Yii::app()->createUrl('site/logout'); ?>">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </aside>

        <main class="main" role="main">
            <div class="header">

                <?php
                $username    = Yii::app()->user->getState('username');
                $namaLengkap = Yii::app()->user->getState('nama_lengkap');
                $roleUser    = Yii::app()->user->getState('role');
                $avatar      = strtoupper(substr($namaLengkap, 0, 1));
                ?>
                <div class="icons">
                    <div class="profile">
                        <div style="text-align:right;margin-right:6px">
                            <div style="font-weight:700;font-size:13px">
                                Hi, <?php echo $namaLengkap; ?>
                            </div>
                            <div class="muted" style="font-size:12px">
                                <?php echo $roleUser; ?>
                            </div>
                        </div>
                        <div class="avatar"><?php echo $avatar; ?></div>
                    </div>
                </div>

            </div>

            <div class="content">
                <?php echo $content; ?>
            </div>
        </main>
    </div>

</body>

</html>
