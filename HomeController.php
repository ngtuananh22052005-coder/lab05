<?php
namespace App\Controllers;

use App\Models\Student;

class HomeController {
    public function index() {
        $student = new Student();
        $info = $student->getInfo();

        require __DIR__ . '/../../views/home.php';
    }
}
