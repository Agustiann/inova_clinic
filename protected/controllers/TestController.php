<?php

class TestController extends Controller
{
    public function actionHashAdmin123()
    {
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->layout = false;
        echo "<h1>Hash password untuk 'admin123'</h1>";
        echo "<p><strong>Hasil Hash:</strong></p>";
        echo "<pre>$hash</pre>";
    }
}
