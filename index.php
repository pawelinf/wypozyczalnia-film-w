<!DOCTYPE html>
<html lang="pl">
<head>
    <link rel="stylesheet" href="styl.css">
    <link rel="stylesheet" href="styl_index.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>

</head>
<body>
    <!-- nav -->
    <?php include 'skrypty/nav.php'; ?>
    
    

    <!-- w tle plik z folderu baner -->
    <main>
        <!-- tu logo i pod logiem opis -->
        <div class="logo">
            <img src="logo/1.png" alt="logo netflix">
            <p>Historia życia mężczyzny, który przez przypadek staje się bezpośrednim świadkiem najważniejszych wydarzeń w USA.</p>
            <a href="stronafilmu.php?id=1"><button id="rent">zobacz więcej</button></a>
            
        </div>
    </main>
    
    <!-- slider ostatnio dodane -->
    <h2>Ostatnio dodane:</h2>
    <?php

        include 'skrypty/db_connect.php';

        $sql = 'SELECT id FROM `filmy` ORDER BY data_dodania desc';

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
        $conn -> close();

    ?>
    
    <!-- slider zobacz dzis wieczorem -->
    <h2>zobacz dzisiaj wieczorem: </h2>
    <?php 
        include 'skrypty/db_connect.php';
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
        $conn -> close();
    ?>

    

    <footer>
        <p>stronę wykonał Paweł Maciosek</p>
    </footer>

</body>


</html>