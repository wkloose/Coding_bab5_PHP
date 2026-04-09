<?php
$file = fopen("data.txt", "r");

if ($file) {
    while (!feof($file)) {
        $baris = fgets($file);
        if ($baris !== false) {
            echo $baris . "<br>";
        }
    }
    fclose($file);
} else {
    echo "File tidak dapat dibuka";
}
?>