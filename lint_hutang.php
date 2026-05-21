<?php
// Mocking CI environment for a quick test
error_reporting(E_ALL);
ini_set('display_errors', 1);

$_POST['draw'] = 1;
$_POST['start'] = 0;
$_POST['length'] = 10;
$_POST['search']['value'] = '';
$_POST['order'][0]['column'] = 1;
$_POST['order'][0]['dir'] = 'asc';

// We can't easily run the controller here because of CI dependencies.
// But we can check for syntax errors in the files.
exec('php -l application/controllers/Hutang.php', $out1);
exec('php -l application/models/Hutang_model.php', $out2);
print_r($out1);
print_r($out2);
