<?php
//polaczenie z db
include 'db_connect.php';

// Sprawdzenie, czy film o takim tytule już istnieje
$stmt = $conn->prepare("SELECT COUNT(*) FROM filmy WHERE tytul = ?");
if ($stmt) {
    $stmt->bind_param("s", $tytul);
    $stmt->execute();
    $stmt->bind_result($ilosc);
    $stmt->fetch();
    $stmt->close();

    if ($ilosc > 0) {
        $problemy[] = "<p>Film o takim tytule istnieje już w bazie danych.</p>";
    }
}

// Pobieranie danych z formularza
$tytul = $_POST['tytul'] ?? '';
$id_gatunek = $_POST['gatunek'] ?? '';
$rok_produkcji = $_POST['rok_produkcji'] ?? '';
$rezyser = $_POST['rezyser'] ?? '';
$aktorzy_id = $_POST['aktorzy_id'] ?? []; // tablica ID aktorów
$czas_trwania = $_POST['czas_trwania'] ?? '';
$opis = $_POST['opis'] ?? '';
$jezyk = $_POST['jezyk'] ?? '';

// Obsługa pliku okładki
$okladka = $_FILES['okladka'] ?? null;

$problemy = [];

// Sprawdzanie, czy zmienne nie są null / puste
if ($tytul === '')
    $problemy[] = "Tytuł nie może być pusty.";
if ($id_gatunek === '')
    $problemy[] = "Gatunek nie może być pusty.";
if ($rok_produkcji === '')
    $problemy[] = "Rok produkcji nie może być pusty.";
if ($rezyser === '')
    $problemy[] = "Reżyser nie może być pusty.";
if (empty($aktorzy_id))
    $problemy[] = "Lista aktorów nie może być pusta.";
if ($czas_trwania === '')
    $problemy[] = "Czas trwania nie może być pusty.";
if ($opis === '')
    $problemy[] = "Opis nie może być pusty.";
if ($jezyk === '')
    $problemy[] = "Język nie może być pusty.";

// Sprawdzanie okładki
if (!isset($_FILES['okladka'])) {
    $problemy[] = "<p>Okładka nie została przesłana.</p>";
} else {
    $okladka = $_FILES['okladka'];

    switch ($okladka['error']) {
        case UPLOAD_ERR_OK:
            // plik przesłany poprawnie, sprawdzamy format i rozdzielczość
            $typ = mime_content_type($okladka['tmp_name']);
            if ($typ !== 'image/jpeg') {
                $problemy[] = "<p>Okładka musi być plikiem JPG.</p>";
            } else {
                list($szerokosc, $wysokosc) = getimagesize($okladka['tmp_name']);
                if ($szerokosc < 500 || $wysokosc < 700) {
                    $problemy[] = "<p>Okładka musi mieć rozdzielczość co najmniej 500x700px.</p>";
                }
            }
            break;

        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $problemy[] = "<p>Okładka jest za duża.</p>";
            break;

        case UPLOAD_ERR_PARTIAL:
            $problemy[] = "<p>Okładka została przesłana tylko częściowo.</p>";
            break;

        case UPLOAD_ERR_NO_FILE:
            $problemy[] = "<p>Nie wybrano pliku okładki.</p>";
            break;

        case UPLOAD_ERR_NO_TMP_DIR:
            $problemy[] = "<p>Brak folderu tymczasowego na serwerze.</p>";
            break;

        case UPLOAD_ERR_CANT_WRITE:
            $problemy[] = "<p>Nie udało się zapisać okładki na serwerze.</p>";
            break;

        case UPLOAD_ERR_EXTENSION:
            $problemy[] = "<p>Przesyłanie okładki zostało zatrzymane przez rozszerzenie PHP.</p>";
            break;

        default:
            $problemy[] = "<p>Wystąpił nieznany błąd podczas przesyłania okładki.</p>";
            break;
    }
}

// Tytuł min. 3 znaki
if (strlen($tytul) < 3 || strlen($tytul) > 50)
    $problemy[] = "Tytuł musi mieć od 3 do 50 znaków.";

// Rok produkcji 1850-2025
if (!is_numeric($rok_produkcji) || $rok_produkcji < 1850 || $rok_produkcji > 2025) {
    $problemy[] = "Rok produkcji musi być w zakresie 1850-2025.";
}

// Reżyser 3-35 znaków
if (strlen($rezyser) < 3 || strlen($rezyser) > 35)
    $problemy[] = "Reżyser musi mieć od 3 do 35 znaków.";

// Aktorzy: 2-6 unikalnych ID
if (count($aktorzy_id) < 2 || count($aktorzy_id) > 6) {
    $problemy[] = "Lista aktorów musi zawierać od 2 do 6 elementów.";
} elseif (count($aktorzy_id) !== count(array_unique($aktorzy_id))) {
    $problemy[] = "Lista aktorów nie może zawierać powtarzających się ID.";
}

// Czas trwania 1-1000
if (!is_numeric($czas_trwania) || $czas_trwania < 1 || $czas_trwania > 1000) {
    $problemy[] = "Czas trwania musi być w zakresie 1-1000 minut.";
}

// Opis 40-250 znaków
if (strlen($opis) < 40 || strlen($opis) > 250)
    $problemy[] = "Opis musi mieć od 40 do 250 znaków.";

// Okładka: jpg i min. 500x700 px
if ($okladka && $okladka['error'] === UPLOAD_ERR_OK) {
    $typ = mime_content_type($okladka['tmp_name']);
    if ($typ !== 'image/jpeg') {
        $problemy[] = "Okładka musi być plikiem JPG.";
    } else {
        list($szerokosc, $wysokosc) = getimagesize($okladka['tmp_name']);
        if ($szerokosc < 500 || $wysokosc < 700) {
            $problemy[] = "Okładka musi mieć rozdzielczość co najmniej 500x700px.";
        }
    }
}

// Język 3-25 znaków
if (strlen($jezyk) < 3 || strlen($jezyk) > 25) {
    $problemy[] = "Język musi mieć od 3 do 25 znaków.";
}




// sprawdzanie czy wustąpił jakiś problem
if (!empty($problemy)) {
    foreach ($problemy as $blad) {
        echo $blad . "<br>";
    }
} else {
    //dane zostaly poprawnie wprowadzone do fomularza, wprowadzanie danych do bazy:


    $stmt = $conn->prepare("INSERT INTO filmy (tytul, id_gatunek, rok_produkcji, rezyser, czas_trwania, opis, jezyk) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt === false) {
        $problemy[] = "<p>Błąd przygotowania zapytania: " . $conn->error . "</p>";
    } else {
        // Powiązanie parametrów (s = string, i = integer)
        if (!$stmt->bind_param("siisiss", $tytul, $id_gatunek, $rok_produkcji, $rezyser, $czas_trwania, $opis, $jezyk)) {
            $problemy[] = "<p>Błąd powiązania parametrów: " . $stmt->error . "</p>";
        }

        // Wykonanie zapytania
        if (!$stmt->execute()) {
            $problemy[] = "<p>Błąd podczas dodawania filmu: " . $stmt->error . "</p>";
        } else {
            // Film został dodany, pobieramy ID nowo dodanego rekordu
            $id_dodanego = $conn->insert_id;
            echo "<p>Film został dodany do bazy danych. ID filmu: $id_dodanego</p>";
        }
    }


    // Zamknięcie statement
    if ($stmt)
        $stmt->close();



    // sprawdzanie czy wystąpił problem podczas dodawania.
    if (!empty($problemy)) {
        foreach ($problemy as $blad) {
            echo $blad;
        }
    } else {
        echo "<p>Film został dodany do bazy danych.</p>";


        //film został poprawnie dodany, zapisywanie okładki
        $sciezka_folderu = '../okladka/';
        $nazwa_pliku = $id_dodanego . '.jpg';
        $pelna_sciezka = $sciezka_folderu . $nazwa_pliku;

        if (isset($_FILES['okladka']) && $_FILES['okladka']['error'] === UPLOAD_ERR_OK) {
            if (!move_uploaded_file($_FILES['okladka']['tmp_name'], $pelna_sciezka)) {
                $problemy[] = "<p>Nie udało się zapisać okładki na serwerze.</p>";
            }
        } else {
            $problemy[] = "<p>Plik okładki nie został przesłany poprawnie.</p>";
        }

        //dodawanie aktorów do tabeli aktorzy_filmy jesli nie ma problemu
        if (empty($problemy)) {
            foreach ($aktorzy_id as $id_aktora) {
                $stmt_actor = $conn->prepare("INSERT INTO aktorzy_filmy (id_aktor, id_film) VALUES (?, ?)");
                if ($stmt_actor) {
                    $stmt_actor->bind_param("ii", $id_aktora, $id_dodanego);
                    if (!$stmt_actor->execute()) {
                        $problemy[] = "<p>Nie udało się dodać aktora o ID $id_aktora do filmu: " . $stmt_actor->error . "</p>";
                    }
                    $stmt_actor->close();
                } else {
                    $problemy[] = "<p>Błąd przygotowania zapytania dla aktora o ID $id_aktora: " . $conn->error . "</p>";
                }
            }
        }
    }
}



$conn->close();
?>