<?php
$x = "Ласкаво просимо";
$y = "Контактна інформація";
$texts = [
    2 => "Ласкаво просимо на наш сайт! Ми пропонуємо якісні послуги та індивідуальний підхід до кожного клієнта.",
    3 => "Головна сторінка. Тут ви знайдете основну інформацію про нашу компанію та наші пропозиції.",
    4 => "Наша місія - надавати найкращі рішення для наших клієнтів. Працюємо на ринку понад 10 років.",
    5 => "Вітаємо на нашому сайті! Ми - надійний партнер, який допоможе реалізувати ваші цілі та завдання.",
    6 => "Зв'яжіться з нами сьогодні, щоб отримати безкоштовну консультацію та дізнатися більше про наші послуги.",
    7 => "© 2023 Наша компанія. Всі права захищено. Створено з турботою про наших клієнтів."
];
$pages = [
    "index.php" => "Головна",
    "page2.php" => "Про Нас",
    "page3.php" => "Послуги",
    "page4.php" => "Галерея",
    "page5.php" => "Контакти"
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анімаційний об'єкт - Наша компанія</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
<div class="container">
    <div class="header">
        <div class="x-box"><?= $x ?></div>
        <div class="menu">
            <ul>
                <?php foreach ($pages as $url => $label): ?>
                    <li><a href="<?= $url ?>"><?= $label ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    
    <div class="middle">
        <div class="left">
            <?= $texts[2] ?>
        </div>
        
        <div class="center-area">
            <div class="top-center">
                <?= $texts[3] ?>
                <br>
                <button id="playBtn">▶ Play</button>
            </div>
            
            <div class="main-center" id="mainCenter">
                <div id="originalContent">
                    <?= $texts[5] ?>
                </div>
                
                <!-- Анімаційна область -->
                <div class="work-area" id="workArea">
                    <div class="anim-area" id="animArea">
                        <div class="quadrant-line vertical-line"></div>
                        <div class="quadrant-line horizontal-line"></div>
                    </div>
                    <div class="controls-area">
                        <div class="event-messages" id="eventMessages">
                            <div>Очікування подій...</div>
                        </div>
                        <div class="controls-container">
                            <button class="start-btn" id="startBtn">Start</button>
                            <button class="close-btn" id="closeBtn">Close</button>
                        </div>
                    </div>
                </div>
                
                <!-- Результати порівняння -->
                <div id="resultsContainer"></div>
            </div>
        </div>
        
        <div class="right-area">
            <div class="top-right">
                <?= $texts[4] ?>
            </div>
            
            <div class="bottom-right">
                <?= $texts[6] ?>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <span><?= $texts[7] ?></span>
        <div class="y-box"><?= $y ?></div>
    </div>
</div>

<script src="animation.js"></script>
</body>
</html>