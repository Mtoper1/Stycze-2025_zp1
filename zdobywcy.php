<?php
$polaczenie = mysqli_connect("localhost", "root", "", "zdobywcy");
mysqli_set_charset($polaczenie, "utf8");

if (!empty($_POST["nazwisko"]) && !empty($_POST["imie"]) && !empty($_POST["funkcja"]) && !empty($_POST["email"])) {
    $nazwisko = $_POST["nazwisko"];
    $imie = $_POST["imie"];
    $funkcja = $_POST["funkcja"];
    $email = $_POST["email"];

    $zapytanie = mysqli_prepare($polaczenie, "INSERT INTO osoby (nazwisko, imie, funkcja, email) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($zapytanie, "ssss", $nazwisko, $imie, $funkcja, $email);
    mysqli_stmt_execute($zapytanie);
    mysqli_stmt_close($zapytanie);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>ZDOBYWCY GÓR</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Klub zdobywców gór polskich</h1>
    </header>

    <nav>
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>

    <section id="lewy">
        <img src="logo.png" alt="logo zdobywcy">
        <h3>razem z nami:</h3>
        <ul>
            <li>wyjazdy</li>
            <li>szkolenia</li>
            <li>rekreacja</li>
            <li>wypoczynek</li>
            <li>wyzwania</li>
        </ul>
    </section>

    <section id="prawy">
        <h2>Dołącz do naszego zespołu!</h2>
        <p>Wpisz swoje dane do formularza:</p>

        <form action="zdobywcy.php" method="post">
            <label for="nazwisko">Nazwisko: </label>
            <input type="text" id="nazwisko" name="nazwisko">

            <label for="imie">Imię: </label>
            <input type="text" id="imie" name="imie">

            <label for="funkcja">Funkcja: </label>
            <select id="funkcja" name="funkcja">
                <option value="uczestnik">uczestnik</option>
                <option value="przewodnik">przewodnik</option>
                <option value="zaopatrzeniowiec">zaopatrzeniowiec</option>
                <option value="organizator">organizator</option>
                <option value="ratownik">ratownik</option>
            </select>

            <label for="email">Email: </label>
            <input type="email" id="email" name="email">

            <input type="submit" value="Dodaj">
        </form>

        <table>
            <tr>
                <th>Nazwisko</th>
                <th>Imię</th>
                <th>Funkcja</th>
                <th>Email</th>
            </tr>
            <?php
            $wynik = mysqli_query($polaczenie, "SELECT nazwisko, imie, funkcja, email FROM osoby");
            while ($wiersz = mysqli_fetch_row($wynik)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($wiersz[0]) . "</td>";
                echo "<td>" . htmlspecialchars($wiersz[1]) . "</td>";
                echo "<td>" . htmlspecialchars($wiersz[2]) . "</td>";
                echo "<td>" . htmlspecialchars($wiersz[3]) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <footer>
        <p>Stronę wykonał: Wiktor Kargol</p>
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie);
?>