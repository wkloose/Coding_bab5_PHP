<?php
$filename = 'catatan.txt';
$content = "Ini adalah catatan pertama.\n";

file_put_contents($filename, $content);

echo "Data berhasil ditulis ke file " . $filename;
?>