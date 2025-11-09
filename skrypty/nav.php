<head>
    <style>
        body,
        body * {
            background-color: rgb(230, 230, 230);
            color: black;
        }

        body.dark-mode,
        body.dark-mode * {
            background-color: rgb(36, 36, 36);
            color: white;
        }

        nav {
            width: 100%;
            height: 10vh;
        }

        nav,
        nav * {
            background-color: rgb(187, 187, 187);
        }

        nav.dark-mode,
        nav.dark-mode * {
            background-color: rgb(17, 17, 17);
        }


        .img_logo {
            height: 100%;
            width: auto;
        }


        #nav_top {
            width: 100%;
            height: 70%;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* css do formow wyszukiwania po tytule i kategorii */
        #formy {
            display: flex;

        }

        #formy>form {
            padding-left: 1vh;
            padding-right: 1vh;
            margin: 1vh;
        }

        form>* {
            padding: 0.5vh;
            margin: 1vh;
            /* background-color: white; */
            /* color: black; */
        }






        .szukaj {
            /* background-color: white; */
            border: 1px solid black;


            border-radius: 2px;
        }


        #nav_bottom {
            /* width: 100%; */
            height: 30%;

            padding-left: 30%;
            padding-right: 30%;
            padding-top: 0;
            padding-bottom: 0;

            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #nav_bottom>* {
            /* color: black; */
            padding: 0;
            /* background-color: white; */
        }
    </style>
</head>
<nav>
    <!-- góra nava, logo z linkiem do index.php i szukanie po tytule, kategorii -->

    <div id='nav_top'>
        <!-- logo -->
        <a class='img_logo' href="index.php">
            <img class='img_logo' src="logoo.png" alt="logo">
        </a>
        <!-- filtorwanie po kategorii -->
        <div id="formy">
            <form method="GET" action="result.php">
                <label for="gatunek" class="gatunek">filtruj po gatunku</label>
                <select name="gatunek" id="gatunek">
                    <option value="1">Dramat</option>
                    <option value="2">Kryminał</option>
                    <option value="3">Akcja</option>
                    <option value="4">Sci-Fi</option>
                    <option value="5">Thriller</option>
                    <option value="6">Wojenny</option>
                    <option value="7">Fantasy</option>
                    <option value="8">Komedia</option>
                </select>
                <button class="szukaj" type="submit">szukaj</button>
            </form>
            <!-- szukanie po tytule -->
            <form method="GET" action="result.php">
                <label for="query">Szukaj po tytule</label>
                <input type="search" name="query" id="szukaj" placeholder="Wyszukaj">
                <button class="szukaj" type="submit">Szukaj</button>
            </form>
        </div>
    </div>

    <!-- dół nava, odnośniki do dodawania, edytowania i usuwania filmu  -->
    <div id="nav_bottom">
        <a href="edytowanie.php">Edytuj film</a>
        <a href="dodawanie.php">Dodaj Film</a>
        <a href="usuwanie.php">Usuń Film</a>
        <button onclick="zmiana_trybu()" id="zmiana_trybu">Tryb Ciemny</button>
    </div>

</nav>
<script>
    //to sprawdza jaki tryb był wcześniej wybrany
    window.addEventListener('DOMContentLoaded', () => {
        const body = document.body;
        const nav = document.querySelector('nav');
        const przycisk = document.getElementById('zmiana_trybu');

        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            if (nav) nav.classList.add('dark-mode'); 
            if (przycisk) przycisk.textContent = 'Tryb Jasny';
        }
    });

    //to zmienia tryb 
    function zmiana_trybu() {
        const body = document.body;
        const nav = document.querySelector('nav');
        const przycisk = document.getElementById('zmiana_trybu');

        body.classList.toggle('dark-mode');          
        if (nav) nav.classList.toggle('dark-mode');  

        // to zapisuje wybór
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            if (przycisk) przycisk.textContent = 'Tryb Jasny';
        } else {
            localStorage.setItem('theme', 'light');
            if (przycisk) przycisk.textContent = 'Tryb Ciemny';
        }
    }


</script>