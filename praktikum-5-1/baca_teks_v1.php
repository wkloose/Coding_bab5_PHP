<?php
$file = 'data.txt';

if (file_exists($file)) {
    $konten = file_get_contents($file);
    echo "<pre>";
    echo htmlspecialchars($konten);
    echo "</pre>";
} else {
    echo "File tidak ditemukan!";
}
?>