<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Formularz powitalny</h2>
    <form action="index.php" method="GET">
        <input type="text" placeholder="Wpisz imię..." name="imie">
        <input type="submit">
    </form>
    <?php
    // alt + shift + F
    # const nazwa -> w js
    # let nazwa -> w js
    if (isset($_GET["imie"])){
    $imie = $_GET["imie"];
    if($imie == "") {
        echo "<h2>Nie wpisałeś imienia, cwalniaku!</h2>";
    } else {
    echo "<h3>Siema " . $imie . "</h3>";
    }
}
    ?>
</body>
</html>