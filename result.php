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
   <!-- logo i pole wyszukiwania -->
   <!-- nav -->
   <?php include 'skrypty/nav.php'; ?>
    
        
        <?php
        if(isset($_GET['query'])){ 
            if(!empty($_GET['query'])){
                include 'skrypty/db_connect.php';

                
                $sql = "SELECT id FROM `filmy` WHERE tytul LIKE ?";
                $szukanie = "%".$_GET['query']."%";
                $stmt = $conn->prepare($sql);
                $stmt -> bind_param("s", $szukanie);

                $stmt -> execute();
                $result = $stmt -> get_result();
                $filmIds = [];
                
                if($result -> num_rows > 0){
                    while($row = $result -> fetch_assoc()){
                        $filmIds[] = $row['id'];
                        
                    }
                    echo '<h2>Wyniki wyszukiwania dla "'. $_GET['query'] . '":</h2>';
                    include 'skrypty/slider.php';
                }
                else{
                    echo '<h2>Ups! Brak wyników dla "'. $_GET['query'] . '", spróbuj użyć innych słów!</h2>';  
                }
                
            
            }
            else{
                echo '<h2>Brak wyników wyszukiwania</h2>';
            }
        }


        if(isset($_GET['gatunek'])){ 
            if(!empty($_GET['gatunek'])){
    
                //pozyskanie nazwy gatunku
                $gatunek_id = $_GET['gatunek'];
                $gatunek_nazwa = 'nazwa gatunku';

                switch($gatunek_id){
                    case 1:
                        $gatunek_nazwa = 'Dramat';
                        break;
                    case 2:
                        $gatunek_nazwa = 'Kryminał';
                        break;
                    case 3:
                        $gatunek_nazwa = 'Akcja';
                        break;
                    case 4:
                        $gatunek_nazwa = 'Sci-fi';
                        break;
                    case 5:
                        $gatunek_nazwa = 'Thriller';
                        break; 
                    case 6:
                        $gatunek_nazwa = 'Wojenny';
                        break;
                    case 7:
                        $gatunek_nazwa = 'Fantasy';
                        break;
                    case 8:
                        $gatunek_nazwa = 'Komedia';
                        break;
                }
                

                include 'skrypty/db_connect.php';
                //pozyskanie filmów o danym gatunku

                $sql = "SELECT id FROM filmy WHERE id_gatunek LIKE $gatunek_id";
                $result = mysqli_query($conn, $sql);
                $filmIds = [];

              

                if($result -> num_rows > 0){
                    while($row = $result -> fetch_assoc()){
                        $filmIds[] = $row['id'];
                        
                    }
                    echo '<h2>' . $gatunek_nazwa .' na dzisiaj</h2>';
                    include 'skrypty/slider.php';
                }
            }
            else{
                echo '<h2>Brak wyników wyszukiwania</h2>';  
            }
        }
        
        

        ?>
    
  
    

   <!-- slider zobacz dzis wieczorem -->
    <h2>zobacz dzisiaj wieczorem: </h2>
    <?php 
         $filmIds = [4, 8, 9, 10, 52, 19, 28, 7, 20, 3, 15, 14, 18];
        include 'skrypty/slider.php';
    ?>

    <!-- slider klasyki z lat 90 -->
    <h2>Klasyki z lat 90:</h2>
    <?php 
        include 'skrypty/db_connect.php';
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


</html>