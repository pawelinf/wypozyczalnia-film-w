<!DOCTYPE html>
<html lang="pl">
<head>
    <link rel="stylesheet" href="styl.css">
    <link rel="stylesheet" href="styl_admin.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>

</head>
<body>
    <!-- nav -->
    <?php include 'skrypty/nav.php'; ?> 
    <main>
        <h2>usuwanie filmu</h2>
        <!-- w selekcie wybór tytułu filmu do usunięcia z bd, tytuły generują się wg kwerendy -->
        <form action="" method="post">
            <label for="film">Wybierz film do usunięcia:</label>
            <select name="film" id="film" required>
                <?php
                include 'skrypty/db_connect.php';
                // pobieranie tytułów filmów z bazy danych
                $sql = "SELECT id, tytul FROM filmy ORDER BY tytul ASC";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    // wyświetlanie opcji w selekcie
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['id'] . '">id: '. $row['id'] . ' '. htmlspecialchars($row['tytul']) . '</option>';
                    }
                } else {
                    echo '<option value="">Brak filmów w bazie danych</option>';
                }
                ?>
            </select>
            <br><br>
            <!-- //zatwierdzenie -->
            <input type="checkbox" required>Zatwierdzam usunięcie filmu z bazy danych<br><br>
            <button type="submit">Usuń film</button>
        </form>
    </main>
    <footer>
        <p>stronę wykonał Paweł Maciosek</p>
    </footer>

</body>
<?php 
//skrypt usuwający film z bazy danych po zatwierdzeniu formularza
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'skrypty/db_connect.php';
    $film_id = $_POST['film'];

    // przygotowanie zapytania do usunięcia filmu
    $stmt = $conn->prepare("DELETE FROM filmy WHERE id = ?");
    $stmt->bind_param("i", $film_id);

    if ($stmt->execute()) {
        echo "<script>alert('Film został pomyślnie usunięty z bazy danych.'); window.location.href='usuwanie.php';</script>";
    } else {
        echo "<script>alert('Wystąpił błąd podczas usuwania filmu.');</script>";
    }

    $stmt->close();

    //usunięcie relacji z tabeli aktorzy_filmy
    $stmt2 = $conn->prepare("DELETE FROM aktorzy_filmy WHERE id_film = ?");
    $stmt2->bind_param("i", $film_id);
    $stmt2->execute();
    $stmt2->close();

    $conn->close();
}



?>

</html>