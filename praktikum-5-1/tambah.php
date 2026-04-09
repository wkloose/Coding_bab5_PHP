<?php
$filename = 'catatan.txt';
$content = $_POST['content'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($content)) {
    $file = fopen($filename, 'a');
    
    if ($file) {
        fwrite($file, $content . "\n");
        fclose($file);
        echo "Catatan berhasil ditambahkan!";
    } else {
        echo "Gagal membuka file!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Catatan</title>
</head>
<body>
    <h2>Tambah Catatan</h2>
    <form method="POST">
        <textarea name="content" rows="5" cols="40" required></textarea><br>
        <button type="submit">Tambah</button>
    </form>
</body>
</html>