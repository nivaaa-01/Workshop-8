<?php
require 'app/controllers/employee_controller.php';

$data = handleEmployeeRequest();
$view = $data['view'];

if ($view === 'employee.index') {
    $employees = $data['employees'];
    include 'views/employee/index.blade.php';
} elseif ($view === 'employee.create') {
    include 'views/employee/create.blade.php';
} elseif ($view === 'employee.edit') {
    $employee = $data['employee'];
    include 'views/employee/edit.blade.php';
}
