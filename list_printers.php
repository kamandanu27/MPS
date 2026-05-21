<?php
require 'vendor/autoload.php';

echo "<h3>Daftar Printer Terdeteksi:</h3>";
echo "<pre>";

// Mode 1: Windows system command
echo "--- System (wmic) ---\n";
exec('wmic printer get name', $output);
print_r($output);

echo "\n--- System (get-printer) ---\n";
exec('powershell Get-Printer | Select-Object Name', $output2);
print_r($output2);

echo "</pre>";
