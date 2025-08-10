<?php

class SiteController extends Controller
{
    public function actionIndex()
    {
        $this->layout = 'main';
        $model = new LoginForm;
        $this->render('index', array('model' => $model));
    }

    public function actionLogin()
    {
        $model = new LoginForm;

        if (isset($_POST['LoginForm'])) {
            $model->attributes = $_POST['LoginForm'];
            if ($model->validate() && $model->login()) {
                $this->redirect(array('site/dashboard'));
                Yii::app()->end();
            } else {
                $errors = $model->getErrors();
                $errorMessages = [];
                foreach ($errors as $attributeErrors) {
                    foreach ($attributeErrors as $error) {
                        $errorMessages[] = $error;
                    }
                }
                Yii::app()->user->setFlash('error', implode("<br>", $errorMessages));
            }
        }

        $this->layout = 'main';
        $this->render('index', array('model' => $model));
    }


    public function actionDashboard()
    {
        if (Yii::app()->user->isGuest) {
            $this->redirect(['site/index']);
        }

        $this->layout = 'app';

        $totalObat = Yii::app()->db->createCommand('SELECT COALESCE(SUM(stok),0) FROM obat')->queryScalar();

        $jumlahPasienHariIni = Yii::app()->db->createCommand("
        SELECT COUNT(*) FROM pasien WHERE DATE(created_at) = CURRENT_DATE
    ")->queryScalar();

        $jumlahPasienBulanIni = Yii::app()->db->createCommand("
        SELECT COUNT(*) FROM pasien
        WHERE EXTRACT(MONTH FROM created_at) = EXTRACT(MONTH FROM CURRENT_DATE)
        AND EXTRACT(YEAR FROM created_at) = EXTRACT(YEAR FROM CURRENT_DATE)
    ")->queryScalar();

        $pasienTerbaru = Yii::app()->db->createCommand("
            SELECT nama, created_at
            FROM pasien
            ORDER BY created_at DESC
            LIMIT 10
        ")->queryAll();


        $kunjunganBulan = Yii::app()->db->createCommand("
        SELECT TO_CHAR(created_at, 'Mon') AS bulan, COUNT(*) AS jumlah
        FROM pasien
        WHERE EXTRACT(YEAR FROM created_at) = EXTRACT(YEAR FROM CURRENT_DATE)
        GROUP BY bulan
        ORDER BY MIN(created_at)
    ")->queryAll();

        $totalTindakan = Yii::app()->db->createCommand("SELECT COUNT(*) FROM transaksi")->queryScalar();

        $obatSering = Yii::app()->db->createCommand("
        SELECT o.nama_obat, SUM(to_.jumlah) AS total_resep
        FROM transaksi_obat to_
        JOIN obat o ON o.id = to_.obat_id
        GROUP BY o.nama_obat
        ORDER BY total_resep DESC
        LIMIT 5
    ")->queryAll();

        $tindakanTerbanyak = Yii::app()->db->createCommand("
        SELECT t.nama_tindakan, COUNT(*) AS jumlah
        FROM transaksi tr
        JOIN tindakan t ON t.id = tr.tindakan_id
        GROUP BY t.nama_tindakan
        ORDER BY jumlah DESC
        LIMIT 5
    ")->queryAll();

        $this->render('pages/dashboard', compact(
            'totalObat',
            'jumlahPasienHariIni',
            'jumlahPasienBulanIni',
            'totalTindakan',
            'kunjunganBulan',
            'obatSering',
            'tindakanTerbanyak',
            'pasienTerbaru'
        ));
    }



    public function actionLogout()
    {
        Yii::app()->user->logout();
        $this->redirect(Yii::app()->homeUrl);
    }
    public function actionListPengguna()
    {
        $this->layout = 'app';
        $users = Pengguna::model()->findAll([
            'order' => 'created_at ASC',
        ]);
        $this->render('pages/pengguna/list-pengguna', ['users' => $users]);
    }

    public function actionAddPengguna()
    {
        $model = new Pengguna('insert');

        if (isset($_POST['Pengguna'])) {
            $model->attributes = $_POST['Pengguna'];

            if ($model->validate()) {
                if (!empty($model->password)) {
                    $model->password = password_hash($model->password, PASSWORD_DEFAULT);
                }
                if ($model->save(false)) {
                    Yii::app()->user->setFlash('success', 'Data pengguna berhasil disimpan.');
                    $this->redirect(['site/listPengguna']);
                }
            }
        }

        $this->layout = 'app';
        $this->render('pages/pengguna/add-pengguna', ['model' => $model]);
    }


    public function actionEditPengguna($id)
    {
        $model = Pengguna::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data pengguna tidak ditemukan.');
        }

        $model->scenario = 'update';

        $oldPassword = $model->password;

        if (isset($_POST['Pengguna'])) {
            $model->attributes = $_POST['Pengguna'];

            if (!empty($model->password)) {
                $model->password = password_hash($model->password, PASSWORD_DEFAULT);
            } else {
                $model->password = $oldPassword;
            }

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data pengguna berhasil diperbarui.');
                $this->redirect(['site/listPengguna']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/pengguna/edit-pengguna', ['model' => $model]);
    }


    public function actionDeletePengguna($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Pengguna::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data pengguna berhasil dihapus.');
            }
            $this->redirect(['site/listPengguna']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

    public function actionListWilayah()
    {
        $this->layout = 'app';
        $wilayah = Wilayah::model()->findAll([
            'order' => 'id ASC',
        ]);
        $this->render('pages/wilayah/list-wilayah', ['wilayah' => $wilayah]);
    }

    public function actionAddWilayah()
    {
        $model = new Wilayah();

        if (isset($_POST['Wilayah'])) {
            $model->attributes = $_POST['Wilayah'];

            if ($model->validate() && $model->save()) {
                Yii::app()->user->setFlash('success', 'Data wilayah berhasil disimpan.');
                $this->redirect(['site/listWilayah']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/wilayah/add-wilayah', ['model' => $model]);
    }

    public function actionEditWilayah($id)
    {
        $model = Wilayah::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data wilayah tidak ditemukan.');
        }

        if (isset($_POST['Wilayah'])) {
            $model->attributes = $_POST['Wilayah'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data wilayah berhasil diperbarui.');
                $this->redirect(['site/listWilayah']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/wilayah/edit-wilayah', ['model' => $model]);
    }

    public function actionDeleteWilayah($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Wilayah::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data wilayah berhasil dihapus.');
            }
            $this->redirect(['site/listWilayah']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

    public function actionListPegawai()
    {
        $this->layout = 'app';
        $pegawai = Pegawai::model()->findAll([
            'order' => 'id ASC',
        ]);
        $this->render('pages/pegawai/list-pegawai', ['pegawai' => $pegawai]);
    }

    public function actionAddPegawai()
    {
        $model = new Pegawai();

        if (isset($_POST['Pegawai'])) {
            $model->attributes = $_POST['Pegawai'];

            if ($model->validate() && $model->save()) {
                Yii::app()->user->setFlash('success', 'Data pegawai berhasil disimpan.');
                $this->redirect(['site/listPegawai']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/pegawai/add-pegawai', ['model' => $model]);
    }

    public function actionEditPegawai($id)
    {
        $model = Pegawai::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data pegawai tidak ditemukan.');
        }

        if (isset($_POST['Pegawai'])) {
            $model->attributes = $_POST['Pegawai'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data pegawai berhasil diperbarui.');
                $this->redirect(['site/listPegawai']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/pegawai/edit-pegawai', ['model' => $model]);
    }

    public function actionDeletePegawai($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Pegawai::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data pegawai berhasil dihapus.');
            }
            $this->redirect(['site/listPegawai']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

    public function actionListKunjungan()
    {
        $this->layout = 'app';
        $kunjungan = Kunjungan::model()->findAll([
            'order' => 'created_at ASC',
        ]);
        $this->render('pages/kunjungan/list-kunjungan', ['kunjungan' => $kunjungan]);
    }

    public function actionAddKunjungan()
    {
        $model = new Kunjungan('insert');

        if (isset($_POST['Kunjungan'])) {
            $model->attributes = $_POST['Kunjungan'];

            if ($model->validate()) {
                if ($model->save()) {
                    Yii::app()->user->setFlash('success', 'Data kunjungan berhasil disimpan.');
                    $this->redirect(['site/listKunjungan']);
                }
            }
        }

        $this->layout = 'app';
        $this->render('pages/kunjungan/add-kunjungan', ['model' => $model]);
    }

    public function actionEditKunjungan($id)
    {
        $model = Kunjungan::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data kunjungan tidak ditemukan.');
        }

        if (isset($_POST['Kunjungan'])) {
            $model->attributes = $_POST['Kunjungan'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data kunjungan berhasil diperbarui.');
                $this->redirect(['site/listKunjungan']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/kunjungan/edit-kunjungan', ['model' => $model]);
    }

    public function actionDeleteKunjungan($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Kunjungan::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data kunjungan berhasil dihapus.');
            }
            $this->redirect(['site/listKunjungan']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }
    public function actionListTindakan()
    {
        $this->layout = 'app';
        $tindakan = Tindakan::model()->findAll([
            'order' => 'id ASC',
        ]);
        $this->render('pages/tindakan/list-tindakan', ['tindakan' => $tindakan]);
    }

    public function actionAddTindakan()
    {
        $model = new Tindakan('insert');

        if (isset($_POST['Tindakan'])) {
            $model->attributes = $_POST['Tindakan'];

            if ($model->validate()) {
                if ($model->save(false)) {
                    Yii::app()->user->setFlash('success', 'Data tindakan berhasil disimpan.');
                    $this->redirect(['site/listTindakan']);
                }
            }
        }

        $this->layout = 'app';
        $this->render('pages/tindakan/add-tindakan', ['model' => $model]);
    }

    public function actionEditTindakan($id)
    {
        $model = Tindakan::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data tindakan tidak ditemukan.');
        }

        if (isset($_POST['Tindakan'])) {
            $model->attributes = $_POST['Tindakan'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data tindakan berhasil diperbarui.');
                $this->redirect(['site/listTindakan']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/tindakan/edit-tindakan', ['model' => $model]);
    }

    public function actionDeleteTindakan($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Tindakan::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data tindakan berhasil dihapus.');
            }
            $this->redirect(['site/listTindakan']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

    public function actionListObat()
    {
        $this->layout = 'app';
        $obat = Obat::model()->findAll([
            'order' => 'id ASC',
        ]);
        $this->render('pages/obat/list-obat', ['obat' => $obat]);
    }

    public function actionAddObat()
    {
        $model = new Obat('insert');

        if (isset($_POST['Obat'])) {
            $model->attributes = $_POST['Obat'];

            if ($model->validate()) {
                if ($model->save(false)) {
                    Yii::app()->user->setFlash('success', 'Data obat berhasil disimpan.');
                    $this->redirect(['site/listObat']);
                }
            }
        }

        $this->layout = 'app';
        $this->render('pages/obat/add-obat', ['model' => $model]);
    }

    public function actionEditObat($id)
    {
        $model = Obat::model()->findByPk($id);
        if (!$model) {
            throw new CHttpException(404, 'Data obat tidak ditemukan.');
        }

        if (isset($_POST['Obat'])) {
            $model->attributes = $_POST['Obat'];

            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Data obat berhasil diperbarui.');
                $this->redirect(['site/listObat']);
            }
        }

        $this->layout = 'app';
        $this->render('pages/obat/edit-obat', ['model' => $model]);
    }

    public function actionDeleteObat($id = null)
    {
        if (Yii::app()->request->isPostRequest) {
            if ($id === null) {
                $id = Yii::app()->request->getPost('id');
            }

            $model = Obat::model()->findByPk($id);
            if ($model) {
                $model->delete();
                Yii::app()->user->setFlash('success', 'Data obat berhasil dihapus.');
            }
            $this->redirect(['site/listObat']);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

    public function actionAddPasien()
    {
        $this->layout = 'app';
        $model = new Pasien();

        if (isset($_POST['Pasien'])) {
            $model->attributes = $_POST['Pasien'];
            if ($model->save()) {
                $this->redirect(['site/listPasien']);
            }
        }

        $this->render('pages/pendaftaran/formulir-pendaftaran', ['model' => $model]);
    }


    public function actionListPasien()
    {
        $this->layout = 'app';
        $pasien = Pasien::model()->findAll(['order' => 'created_at ASC']);
        $this->render('pages/pendaftaran/riwayat-kunjungan', ['pasien' => $pasien]);
    }


    public function actionAddTransaksi()
    {
        $model = new Transaksi();
        $pasien = Pasien::model()->findAll();
        $tindakan = Tindakan::model()->findAll();
        $obat = Obat::model()->findAll();

        if (isset($_POST['pasien_id'], $_POST['tindakan_id'], $_POST['obat_id'], $_POST['jumlah'])) {
            $model->pasien_id = (int)$_POST['pasien_id'];
            $model->tindakan_id = (int)$_POST['tindakan_id'];
            $model->user_id = Yii::app()->user->id;
            $model->tanggal_kunjungan = date('Y-m-d H:i:s');

            $tindakanModel = Tindakan::model()->findByPk($model->tindakan_id);
            if (!$tindakanModel) {
                Yii::app()->user->setFlash('error', 'Tindakan tidak ditemukan.');
            } else {
                $totalHarga = $tindakanModel->harga;

                $obatIds = $_POST['obat_id'];
                $jumlahs = $_POST['jumlah'];

                $transaksiObatData = [];
                foreach ($obatIds as $index => $obatId) {
                    $jumlah = isset($jumlahs[$index]) ? (int)$jumlahs[$index] : 1;
                    $obatModel = Obat::model()->findByPk($obatId);
                    if ($obatModel) {
                        $hargaObat = $obatModel->harga * $jumlah;
                        $totalHarga += $hargaObat;

                        $transaksiObatData[] = [
                            'obat_id' => $obatId,
                            'jumlah' => $jumlah,
                            'total_harga' => $hargaObat,
                        ];
                    }
                }

                $model->total_harga = $totalHarga;

                if ($model->save()) {
                    foreach ($transaksiObatData as $item) {
                        $transObat = new TransaksiObat();
                        $transObat->transaksi_id = $model->id;
                        $transObat->obat_id = $item['obat_id'];
                        $transObat->jumlah = $item['jumlah'];
                        $transObat->total_harga = $item['total_harga'];
                        $transObat->save();
                    }

                    Yii::app()->user->setFlash('success', 'Transaksi berhasil disimpan.');
                    $this->redirect(['site/listTransaksi']);
                    Yii::app()->end();
                } else {
                    Yii::app()->user->setFlash('error', 'Gagal menyimpan transaksi.');
                }
            }
        }

        $this->layout = 'app';
        $this->render('pages/transaksi/add-transaksi', [
            'model' => $model,
            'pasien' => $pasien,
            'tindakan' => $tindakan,
            'obat' => $obat,
        ]);
    }

    public function actionListTransaksi()
    {
        $this->layout = 'app';
        $transaksi = Transaksi::model()->findAll([
            'order' => 'tanggal_kunjungan ASC',
        ]);
        $this->render('pages/transaksi/riwayat-transaksi', ['transaksi' => $transaksi]);
    }

    public function actionListInvoice()
    {
        $this->layout = 'app';
        $transaksi = Transaksi::model()->findAll([
            'order' => 'tanggal_kunjungan ASC',
        ]);
        $this->render('pages/invoice/list-invoice', ['transaksi' => $transaksi]);
    }
    public function actionAddInvoice($id)
    {
        $this->layout = 'app';

        $transaksi = Transaksi::model()->with([
            'transaksiObats.obat',
            'pasien',
            'tindakan',
            'user'
        ])->findByPk($id);

        if (!$transaksi) {
            throw new CHttpException(404, 'Transaksi tidak ditemukan.');
        }

        $model = new Invoice();

        if (isset($_POST['Invoice'])) {
            $model->transaksi_id = $transaksi->id;
            $model->id_pengguna = Yii::app()->user->id;
            $model->metode_bayar = $_POST['Invoice']['metode_bayar'];
            $model->total_bayar = $_POST['Invoice']['total_bayar'];
            $model->status = 1;

            if ($model->save()) {

                require_once(Yii::getPathOfAlias('webroot.vendor') . '/autoload.php');
                $mpdf = new \Mpdf\Mpdf();

                $folderPath = Yii::getPathOfAlias('webroot.uploads.invoices');
                if (!is_dir($folderPath)) {
                    mkdir($folderPath, 0777, true);
                }

                $html = $this->renderPartial('pages/invoice/template-invoice', [
                    'model' => $model,
                    'transaksi' => $transaksi,
                    'invoice' => $model
                ], true);

                $filename = 'invoice_' . $model->id . '.pdf';
                $fullPath = $folderPath . '/' . $filename;
                $mpdf->WriteHTML($html);
                $mpdf->Output($fullPath, \Mpdf\Output\Destination::FILE);

                $model->file_invoice = $filename;
                $model->save(false);

                Yii::app()->user->setFlash('success', 'Invoice berhasil dibuat & file PDF disimpan.');
                $this->redirect(['site/listInvoice']);
            }
        }

        $this->render('pages/invoice/add-invoice', [
            'model' => $model,
            'transaksi' => $transaksi
        ]);
    }
    public function actionDownloadInvoice($filename)
    {
        $filePath = Yii::getPathOfAlias('webroot.uploads.invoices') . DIRECTORY_SEPARATOR . $filename;

        if (file_exists($filePath)) {
            return Yii::app()->request->sendFile($filename, file_get_contents($filePath));
        } else {
            throw new CHttpException(404, 'File tidak ditemukan.');
        }
    }
    public function actionPreviewInvoice($filename)
    {
        $filePath = Yii::getPathOfAlias('webroot.uploads.invoices') . DIRECTORY_SEPARATOR . $filename;

        if (file_exists($filePath)) {
            header('Content-Type: application/pdf');
            readfile($filePath);
            Yii::app()->end();
        } else {
            throw new CHttpException(404, 'File tidak ditemukan.');
        }
    }
}
