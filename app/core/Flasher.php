<?php
/**
 * Flash Message Handler
 * File: app/core/Flasher.php
 */

class Flasher
{
    public static function setFlash($pesan, $aksi, $tipe = 'success')
    {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'aksi'  => $aksi,
            'tipe'  => $tipe
        ];
    }

    public static function flash()
    {
        if (isset($_SESSION['flash'])) {
            $f = $_SESSION['flash'];
            echo '<div class="alert alert-' . $f['tipe'] . ' alert-dismissible fade show" role="alert">
                    Data <strong>' . htmlspecialchars($f['pesan']) . '</strong> ' . htmlspecialchars($f['aksi']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            unset($_SESSION['flash']);
        }
    }
}

