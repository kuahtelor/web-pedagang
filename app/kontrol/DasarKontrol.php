<?php
class DasarKontrol {
    protected function tampilan($halaman, $data = []) {
        extract($data);
       
        require __DIR__ . "/../tampilan/{$halaman}.php"; 
    }

    protected function pindah($tujuan) {
        header("Location: $tujuan");
        exit;
    }
}
