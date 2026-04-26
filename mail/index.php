<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
        <input type="text" name="imie" placeholder="Imię" required><br>
        <input type="email" name="e" placeholder="E-mail" required><br>
        <textarea name="txt" placeholder="Wiadomość"></textarea><br>
        <button type="submit">WYŚLIJ</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $imie = $_POST['imie'];
        $mail = $_POST['e'];
        $msg = $_POST['txt'];

        $t = explode('@', $mail);
        $domena = $t[1];
        echo "Domena: $domena <br>";

        if (preg_match('/dupa|dupek/i', $msg)) {
            echo "<strong>Nie przeklinaj!</strong><br>";
        }

        $dane = [$imie, $mail, $domena, $msg];
        echo "<hr>" . implode(" | ", $dane);
    }
    ?>
</body>
</html>