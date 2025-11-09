        <head>
            <style>
                .slider {
                    display: flex;
                    position: relative;
                    width: 100%;
                    overflow: hidden; /* Ukrywa elementy poza widocznym obszarem */
                    
                }

                .slides {
                    display: flex;
                    transition: transform 0.5s ease-in-out; /* Płynne przesuwanie slajdów */
                    height: 100%;
                    width: max-content; /* Szerokość dopasowana do liczby slajdów */
                }

                .slide{
                    padding-left: 1vh;
                    padding-right: 1vh;
                }
                

               
                .slide-btn {
                    position: absolute;
                    top: 50%;
                    transform: translateY(-50%);
                    background-color: rgba(0, 0, 0, 0.5);
                    color: white;
                    border: none;
                    padding: 10px;
                    cursor: pointer;
                    z-index: 10;
                }

                #slide-left {
                    left: 10px; /* Przy lewej krawędzi slidera */
                }

                #slide-right {
                    right: 10px; /* Przy prawej krawędzi slidera */
                }

            </style>
        </head>
        <div class="slider">
            <button class="slide-btn" id="slide-left">&#10094;</button>
            <div class="slides">
                <?php
                    
                    if(!isset($filmIds)){
                    $filmIds = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]; // taka lista jak nie pobierze z bd
                    }

                    foreach ($filmIds as $filmId) {
                        echo '<div class="slide">';
                        echo '<a href="stronafilmu.php?id=' . $filmId . '">';
                        echo '<img src="okladka/' . $filmId . '.jpg" alt="Okładka filmu ' . $filmId . '"
                                style="
                                height: 30vh;
                                width: auto;
                                margin: 0;
                                

                                "
                            >';
                        echo '</a>';
                        echo '</div>';
                    }
                    unset($filmIds);
                ?>
            </div>
            <button class="slide-btn" id="slide-right">&#10095;</button>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const sliders = document.querySelectorAll(".slider"); // Pobierz wszystkie slidery na stronie
        
                sliders.forEach((slider) => {
                    const slidesContainer = slider.querySelector(".slides");
                    const slideLeft = slider.querySelector(".slide-btn#slide-left");
                    const slideRight = slider.querySelector(".slide-btn#slide-right");
                    const slides = slider.querySelectorAll(".slide");
                    const slideWidth = slides[0].offsetWidth; // Szerokość jednego slajdu
                    const visibleSlides = Math.floor(slidesContainer.parentElement.offsetWidth / slideWidth); // Liczba widocznych slajdów
                    const maxIndex = slides.length - visibleSlides; // Maksymalny indeks przesunięcia
                    let currentIndex = 0;
        
                    // Obsługa przycisku przesuwania w lewo
                    slideLeft.addEventListener("click", () => {
                        if (currentIndex > 0) {
                            currentIndex--;
                            slidesContainer.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
                        }
                    });
        
                    // Obsługa przycisku przesuwania w prawo
                    slideRight.addEventListener("click", () => {
                        if (currentIndex < maxIndex) {
                            currentIndex++;
                            slidesContainer.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
                        }
                    });
                });
            });
        </script>