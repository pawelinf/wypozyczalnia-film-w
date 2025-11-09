<?php 
    $id = $_GET['id'];
    include 'skrypty/db_connect.php';
    session_start();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <link rel="stylesheet" href="styl.css">
    <link rel="stylesheet" href="stronafilmu.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>

</head>


<body>
   <!-- nav -->
   <?php include 'skrypty/nav.php'; ?>

    <!-- w tle plik z folderu baner -->
    <?php 
    // pobieranie danych na temat filmu o danym id z ochroną przed sql injection

    $stmt = $conn->prepare("SELECT f.tytul, g.gatunek, f.rok_produkcji, f.rezyser, f.czas_trwania, f.opis, f.jezyk, f.dostepnosc FROM filmy f JOIN gatunek g ON f.id_gatunek = g.id WHERE f.id = ?;");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // przypisanie wartości do zmiennych
        $tytul = $row['tytul'];
        $gatunek = $row['gatunek'];
        $rok_produkcji = $row['rok_produkcji'];
        $rezyser = $row['rezyser'];
        $czas_trwania = $row['czas_trwania'];
        $opis = $row['opis'];
        $jezyk = $row['jezyk'];
        $dostepnosc = $row['dostepnosc'];
    } else {
        echo "Brak filmu o podanym ID.";
        exit();
    }

    //pozyskanie listy aktorów
    $sql = "SELECT a.imie_i_nazwisko FROM aktorzy a JOIN aktorzy_filmy af ON a.id = af.id_aktor WHERE af.id_film = $id";
    $result = mysqli_query($conn, $sql);

    $aktorzy = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $aktorzy[] = $row['imie_i_nazwisko'];
    }

    //jak id filmu jest tu to w tle jest baner (do tych filmów mam plik z banerem)
    $baner=[1, 2, 3, 4, 10, 8, 68, 11, 12, 18, 52];

    if (in_array($id, $baner)) {
        $baner_path = "baner/" . $id . ".avif";
    } else {
        $baner_path = "baner/0.avif"; // domyślny baner
    }
    
    
    ?>
    <main
        style="background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0) 90%, rgba(22, 22, 22) 100%), 
                url('<?php echo($baner_path) ?>');">
        <div class="container">
            <div class="okladka">
                <img src="okladka/<?php echo($id) ?>.jpg" alt="okładka filmu">
            </div>
            <div class="opis">
                <h1><?php echo($tytul); ?></h1>
                <h2><?php echo($rezyser); ?></h2>
                <h3><?php echo($rok_produkcji); ?></h3>
                <p><?php 
                        echo($jezyk); 
                        echo ',&nbsp'; 
                        echo($czas_trwania);
                        echo 'min';
                    ?>
                </p> 

                <p>
                    <?php echo($opis); ?>
                </p>
                <div class="aktorzy">
                    <?php 
                        $i = 0;
                        foreach($aktorzy as $x){
                            echo '<p>';
                            if(!$i == 0){
                                echo ",&nbsp&nbsp";
                            }
                            echo $x;
                            echo '</p>';
                            $i++;
                        }
                    ?>
                </div>
                
                <button id="rent" onclick="klik()">Wypożycz</button>
            </div>
        </div>
       
    </main>
    <!-- slider zobacz dzis wieczorem -->
    <h2>zobacz dzisiaj wieczorem: </h2>
    <?php 
        $filmIds = [4, 8, 9, 10, 52, 19, 28, 7, 20, 3, 15, 14, 18];
        include 'skrypty/slider.php';
    ?>

    <!-- slider klasyki z lat 90 -->
    <h2>Klasyki z lat 90:</h2>
    <?php 
        $sql="SELECT * FROM `filmy` WHERE rok_produkcji BETWEEN 1990 AND 1999;";
        
        $filmIds = [];
        $result = $conn -> query($sql);

        if($result -> num_rows > 0){
            while($row = $result -> fetch_assoc()){
                $filmIds[] = $row['id'];
            }
        }
        else{
            $filmIds = null;
        }
        
        include 'skrypty/slider.php';
    ?>

    <footer>
        <p>stronę wykonał Paweł Maciosek</p>
    </footer>

</body>

<script>
    function klik(){
        let przycisk = document.getElementById('rent')
        przycisk.textContent = "wypożyczono"
    }

</script>

</html>