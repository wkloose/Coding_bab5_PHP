<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST["nama"];
    $nim   = $_POST["nim"];
    $email = $_POST["email"];

    if (empty($name) || empty($nim) || empty($email)) {
        echo "Please fill in all fields."; 
    } 
    else {

        $sanitizedName  = htmlspecialchars($name);
        $sanitizedNim   = htmlspecialchars($nim);
        $sanitizedEmail = htmlspecialchars($email);

        $data = "Nama: " . $sanitizedName . ", NIM: " . $sanitizedNim . ", Email: " . $sanitizedEmail . "\n";

        $filename = "data_mahasiswa.txt";

        $file = fopen($filename, "a");

        if ($file) {
            fwrite($file, $data);

            fclose($file);
            
            echo "Data saved successfully.";
        } else {
            echo "Error saving data to file.";
        }
    }
}
?>