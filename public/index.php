<?php
// Gunakan namespace (meskipun tidak mutlak diperlukan di PHP native sederhana)
use Src\Router; 
use Src\Controllers\UserController; 

// Memuat file kelas Router dan UserController dari folder src/
require __DIR__ . '/../src/Router.php'; 
require __DIR__ . '/../src/Controllers/UserController.php'; 

$router = new Router(); 
$userController = new UserController(); 

// Rute untuk mendapatkan semua pengguna (memanggil index())
$router->add('GET', '/api/v1/users', [$userController, 'index']); 

// Rute untuk mendapatkan pengguna dengan ID 1 (memanggil show(1) melalui fungsi anonim/closure)
// Karena router sederhana ini tidak mendukung dynamic URL segment (/{id}), kita hardcode ID-nya.
$router->add('GET', '/api/v1/users/1', function() use ($userController) {
    $userController->show(1);
}); 

// Jalankan Router untuk memproses request
$router->run(); 