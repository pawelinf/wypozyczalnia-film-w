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
        <?php

        include 'skrypty/db_connect.php';


        // utworzenie listy aktorów wsyztskich dostępnych(id + imię i nazwisko)
        $aktorzy = [];

        $sql = 'SELECT id, imie_i_nazwisko FROM aktorzy';
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $aktorzy[] = [
                    'id' => $row['id'],
                    'imie_i_nazwisko' => $row['imie_i_nazwisko']
                ];
            }
        }

        if (!isset($_GET['id']) || empty($_GET['id'])){
            //zawartość strony kiedy user nie wybrał jeszcze filmu do edytowania (dopiero tu wszedł)
            ?>
            <h2>Wybierz film do edytowania</h2>
            <form class="admin" method="get" action="edytowanie.php">
                <label for="film">Wybierz film do edytowania:</label>
                <select name="id" id="film" required>
                    <?php
                    include 'skrypty/db_connect.php';
                    // pobieranie tytułów filmów z bazy danych
                    $sql = "SELECT id, tytul FROM filmy ORDER BY tytul ASC";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        // wyświetlanie opcji w selekcie
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '">id: ' . $row['id'] . ' ' . htmlspecialchars($row['tytul']) . '</option>';
                        }
                    } else {
                        echo '<option value="">Brak filmów w bazie danych</option>';
                    }
                    ?>
                </select>
                <br><br>
                <button type="submit">Wybierz film</button>
            </form>
            <?php
        }else
        {
            // pozyskiwanie informacji o filmie żeby uzupełnić formularz do edytowania
            $sql = "SELECT * FROM filmy WHERE id =$_GET[id]";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);

                $tytul = $row['tytul'];
                $id_gatunek = $row['id_gatunek'];
                $rok_produkcji = $row['rok_produkcji'];
                $rezyser = $row['rezyser'];
                $czas_trwania = $row['czas_trwania'];
                $opis = $row['opis'];
                $jezyk = $row['jezyk'];
                

            }


            //lista aktorów grających w filmie
            $sql = 'SELECT id_aktor FROM aktorzy_filmy WHERE id_film = ?';
            $result = mysqli_query($conn, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                $aktorzy_w_filmie = [];
                while ($row = mysqli_fetch_assoc($result)) {
                    $aktorzy_w_filmie[] = $row['id_aktor'];
                }
            } else {
                $aktorzy_w_filmie = [];
            }

            // zawartość strony jeśli jest id w linku (user wybrał już film)
            ?>
            <h2>Edytowanie filmu o ID: <?= htmlspecialchars($_GET['id']) ?></h2>




            <form class="admin" method="post" action="" enctype="multipart/form-data">
                <label for="tytul">Tytuł:</label>
                <p>Tytuł musi mieć od 3 do 50 znaków</p>
                <input type="text" name="tytul" id="tytul" required value="<?= htmlspecialchars($tytul) ?>">

                <label for="gatunek">Gatunek:</label>
                <select name="gatunek" id="gatunek" required>
                    <option value="1" <?= $id_gatunek == 1 ? 'selected' : '' ?>>Dramat</option>
                    <option value="2" <?= $id_gatunek == 2 ? 'selected' : '' ?>>Kryminał</option>
                    <option value="3" <?= $id_gatunek == 3 ? 'selected' : '' ?>>Akcja</option>
                    <option value="4" <?= $id_gatunek == 4 ? 'selected' : '' ?>>Sci-Fi</option>
                    <option value="5" <?= $id_gatunek == 5 ? 'selected' : '' ?>>Thriller</option>
                    <option value="6" <?= $id_gatunek == 6 ? 'selected' : '' ?>>Wojenny</option>
                    <option value="7" <?= $id_gatunek == 7 ? 'selected' : '' ?>>Fantasy</option>
                    <option value="8" <?= $id_gatunek == 8 ? 'selected' : '' ?>>Komedia</option>
                </select>

                <label for="rok_produkcji">Rok produkcji:</label>
                <p>Rok produkcji musi być w zakresie 1850-2025.</p>
                <input type="number" name="rok_produkcji" id="rok_produkcji" required
                    value="<?= htmlspecialchars($rok_produkcji) ?>">

                <label for="rezyser">Reżyser: </label>
                <p>Reżyser musi mieć od 3 do 35 znaków.</p>
                <input type="text" id="rezyser" name="rezyser" value="<?= htmlspecialchars($rezyser) ?>">


                <label for="czas_trwania">Czas trwania:</label>
                <p>Czas trwania musi być w zakresie 1-1000 minut.</p>
                <input type="number" value="<?= htmlspecialchars($czas_trwania) ?>" id="czas_trwania" name="czas_trwania">

                <label for="opis">Opis:</label>
                <p>Opis musi mieć od 40 do 250 znaków.</p>
                <input type="text" value="<?= htmlspecialchars(string: $opis) ?>" name="opis" id="opis">

                <label for="jezyk" >Język:</label>
                <p>Język musi mieć od 3 do 25 znaków.</p>
                <input type="text" name="jezyk" value="<?= htmlspecialchars(string: $jezyk) ?>" id="jezyk">

                <button type="submit">edytuj</button>






            </form>
            <?php
            $id = (int)$_GET['id'];
            // obsługa forma post do edycji filmów
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
                
            
                // Pobranie danych z formularza
                $tytul = trim($_POST['tytul']);
                $id_gatunek = (int)$_POST['gatunek'];
                $rok_produkcji = (int)$_POST['rok_produkcji'];
                $rezyser = trim($_POST['rezyser']);
                $czas_trwania = (int)$_POST['czas_trwania'];
                $opis = trim($_POST['opis']);
                $jezyk = trim($_POST['jezyk']);
            
                // Zabezpieczenie przed SQL injection
                $tytul = mysqli_real_escape_string($conn, $tytul);
                $rezyser = mysqli_real_escape_string($conn, $rezyser);
                $opis = mysqli_real_escape_string($conn, $opis);
                $jezyk = mysqli_real_escape_string($conn, $jezyk);
            
                // Aktualizacja danych w bazie
                $sql = "
                    UPDATE filmy 
                    SET 
                        tytul = '$tytul',
                        id_gatunek = $id_gatunek,
                        rok_produkcji = $rok_produkcji,
                        rezyser = '$rezyser',
                        czas_trwania = $czas_trwania,
                        opis = '$opis',
                        jezyk = '$jezyk'
                    WHERE id = $id
                ";
            
                if (mysqli_query($conn, $sql)) {
                    echo "<p style='color:green;'>Film został zaktualizowany pomyślnie!</p>";
                } else {
                    echo "<p style='color:red;'>Błąd podczas aktualizacji filmu: " . mysqli_error($conn) . "</p>";
                }
            }
            


        }
        ?>
    </main>
    <footer>
        <p>stronę wykonał Paweł Maciosek</p>
    </footer>

</body>



</html>