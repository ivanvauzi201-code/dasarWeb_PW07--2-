<!DOCTYPE html>
<html>
<head><title>HTML Aman</title></head>
<body>
<h2>Praktikum 4: HTML Injection</h2>
<form method="post" action="">
    <label>Input:</label>
    <input type="text" name="input">
    <label>Email:</label>
    <input type="text" name="email">
    <input type="submit" value="Kirim">
</form>
<hr>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Langkah 2 (soal 4.1)
    $input = $_POST['input'];
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    echo "Input aman: " . $input . "<br>";

    // Langkah 6 (soal 4.2)
    // Memeriksa apakah input adalah email yang valid
    $email = $_POST['email'];
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Lanjutkan dengan pengolahan email yang aman
        echo "Email valid: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    } else {
        // Tangani input yang tidak valid
        echo "Email tidak valid!";
    }
}
?>
</body>
</html>
