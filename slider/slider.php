<?php
$pdo = new PDO("mysql:host=localhost;dbname=slider_db", "root", "");
$images = $pdo->query("SELECT * FROM images")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <style>
        .slider {
            width: 300px;
            height: 500px;
            position: relative;
            overflow: hidden;
        }

        .slider img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: absolute;
            transition: opacity 1s;
        }

        .slider-container {
            position: relative;
            width: 300px;
            height: 500px;
        }

        .dots {
            position: absolute;
            bottom: 100px;
            /* Place les points en bas de l'image */
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 5px;
        }

        .dot {
            height: 12px;
            width: 12px;
            background-color: gray;
            border-radius: 50%;
            cursor: pointer;
            opacity: 0.7;
            transition: background-color 0.3s, opacity 0.3s;
        }

        .active {
            background-color: white;
            /* Point actif */
            opacity: 1;
        }
    </style>
</head>

<body>
    <div class="slider-container">
        <div class="slider">
            <?php foreach ($images as $index => $image): ?>
                <img src="<?= $image['image_path']; ?>" class="slide" style="opacity: <?= $index === 0 ? '1' : '0'; ?>">
            <?php endforeach; ?>

            <!-- Indicateurs placés dans le slider -->
            <div class="dots">
                <?php foreach ($images as $index => $image): ?>
                    <span class="dot" onclick="goToSlide(<?= $index ?>)"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>




    <script>
        let slides = document.querySelectorAll(".slide");
        let dots = document.querySelectorAll(".dot");
        let index = 0;

        function updateDots() {
            dots.forEach(dot => dot.classList.remove("active"));
            dots[index].classList.add("active");
        }

        function nextSlide() {
            slides[index].style.opacity = "0";
            index = (index + 1) % slides.length;
            slides[index].style.opacity = "1";
            updateDots();
        }

        function goToSlide(n) {
            slides[index].style.opacity = "0";
            index = n;
            slides[index].style.opacity = "1";
            updateDots();
        }

        setInterval(nextSlide, 3000);
        updateDots();
    </script>
</body>

</html>