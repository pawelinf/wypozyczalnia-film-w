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

        //uworzenie listy rezyserow (id + imie i nazwisko)
        
        // utworzenie listy aktorów (id + imię i nazwisko)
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
        ?>

        <h1>Dodawanie filmu</h1>
        <form class="admin" method="post" action="skrypty/dodaj.php" enctype="multipart/form-data">
            <label for="tytul">Tytuł:</label>
            <p>Tytuł musi mieć od 3 do 50 znaków</p>
            <input type="text" name="tytul" id="tytul" required>

            <label for="gatunek">Gatunek:</label>
            <select name="gatunek" id="gatunek" required>
                <option value="1">Dramat</option>
                <option value="2">Kryminał</option>
                <option value="3">Akcja</option>
                <option value="4">Sci-Fi</option>
                <option value="5">Thriller</option>
                <option value="6">Wojenny</option>
                <option value="7">Fantasy</option>
                <option value="8">Komedia</option>
            </select>

            <label for="rok_produkcji">Rok produkcji:</label>
            <p>Rok produkcji musi być w zakresie 1850-2025.</p>
            <input type="number" name="rok_produkcji" id="rok_produkcji" required>

            <label for="rezyser">Reżyser: </label>
            Reżyser musi mieć od 3 do 35 znaków.
            <input type="text" id="rezyser" name="rezyser">

            <!-- etykieta i pierwszy select aktora -->
            <label for="aktorzy">Aktorzy:</label>
            <ul>
                <li>Lista aktorów musi zawierać od 2 do 6 elementów.</li>
                <li>Lista aktorów nie może zawierać powtarzających się ID.</li>
            </ul>
            <div id="aktorzy-container">
                <div class="aktor-row">
                    <select name="aktorzy_id[]">
                        <option value="">-- wybierz aktora --</option>
                        <?php if (!empty($aktorzy)): ?>
                            <?php foreach ($aktorzy as $aktor): ?>
                                <option value="<?= htmlspecialchars($aktor['id']) ?>">
                                    <?= htmlspecialchars($aktor['imie_i_nazwisko']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option disabled>Brak aktorów w bazie</option>
                        <?php endif; ?>
                    </select>

                    <!-- przycisk do dodawania kolejnego aktora -->
                    <button type="button" class="add-aktor">+</button>
                </div>
            </div>

            <!-- miejsce na pokazanie wybranych ID -->
            <p><strong>Wybrane ID aktorów:</strong> <span id="wybrane-ids">brak</span></p>


            <label for="czas_trwania">Czas trwania:</label>
            <p>Czas trwania musi być w zakresie 1-1000 minut.</p>
            <input type="number" id="czas_trwania" name="czas_trwania">

            <label for="opis">Opis:</label>
            <p>Opis musi mieć od 40 do 250 znaków.</p>
            <input type="text" name="opis" id="opis">

            <label for="jezyk">Język:</label>
            <p>Język musi mieć od 3 do 25 znaków.</p>
            <input type="text" name="jezyk" id="jezyk">


            <label for="okladka">Okładka</label>
            <p>Plik musi spełniać następne wymogi</p>
            <ul>
                <li>Format pliku <b>.JPG</b></li>
                <li>rozdzielczość pliku nie mniejsza niż 500x700</li>
            </ul>
            <input type="file" name="okladka" id="okladka" accept=".jpg">





            <button type="submit">Dodaj</button>






        </form>
    </main>
    <footer>
        <p>stronę wykonał Paweł Maciosek</p>
    </footer>

</body>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('aktorzy-container');
        const wybraneIdsSpan = document.getElementById('wybrane-ids');


        const selectSzablon = container.querySelector('select').outerHTML;


        container.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('add-aktor')) {
                e.preventDefault();


                const newRow = document.createElement('div');
                newRow.className = 'aktor-row';
                newRow.style.marginTop = '5px';
                newRow.innerHTML = selectSzablon + ' <button type="button" class="add-aktor">+</button>';

                container.appendChild(newRow);
                updateSelectedIds();
            }
        });


        container.addEventListener('change', function (e) {
            if (e.target.tagName.toLowerCase() === 'select') {
                updateSelectedIds();
            }
        });


        function updateSelectedIds() {
            const selects = container.querySelectorAll('select[name="aktorzy_id[]"]');
            const ids = [];

            selects.forEach(select => {
                if (select.value !== '') ids.push(select.value);
            });

            const unique = [...new Set(ids)];
            wybraneIdsSpan.textContent = unique.length ? unique.join(', ') : 'brak';
        }


        updateSelectedIds();
    });
</script>

</html>