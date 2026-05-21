<?php
$_POST['tgl_awal'] = '2026-04-01';
$_POST['tgl_akhir'] = '2026-04-30';
$_POST['mode'] = 'Pengeluaran';
// Boot up CI
define('ENVIRONMENT', 'development');
$system_path = 'system';
$application_folder = 'application';
$view_folder = '';
if (($_temp = realpath($system_path)) !== FALSE) {
	$system_path = $_temp.DIRECTORY_SEPARATOR;
} else {
	$system_path = strtr(rtrim($system_path, '/\\'), '/\\', DIRECTORY_SEPARATOR.DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;
}
define('BASEPATH', $system_path);
define('FCPATH', dirname(__FILE__) . '/../');
define('APPPATH', dirname(__FILE__).'/../'.$application_folder.DIRECTORY_SEPARATOR);
require_once BASEPATH.'core/CodeIgniter.php';
// wait, I can't easily boot CI this way.
