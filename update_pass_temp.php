<?php
define('ROOTPATH', __DIR__);
include ROOTPATH . '/config/config.php';

$hashGuru = '$2y$10$pjCcQJNClqoNqxA/y852FecSTKDPHYqCk.twbSXo8VMCzUcHTeu7y';
$hashSiswa = '$2y$10$IzsxAaZwxRpJQXvhfNpaXuR.pN2od9kK6ZjB9zQvr7XK7U/glXSdO';

mysqli_query($conn, "UPDATE guru SET password = '$hashGuru' WHERE username = 'anjani'");
mysqli_query($conn, "UPDATE siswa SET password = '$hashSiswa' WHERE nis = '8312'");

echo "Done updating passwords";
?>
