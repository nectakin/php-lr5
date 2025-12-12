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
    <style>
        body { 
            margin: 0; 
            padding: 0;
            font-family: Arial, sans-serif; 
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .container {
            flex: 1;
            display: flex;
            flex-direction: column;
            border: 2px solid #000;
        }
        
        .header {
            background: #b3cde0;
            padding: 10px;
            border-bottom: 2px solid #000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .x-box {
            border: 2px solid #000;
            padding: 5px 10px;
            background: #fff;
            font-weight: light;
        }
        
        .middle {
            flex: 1;
            display: flex;
            border-bottom: 2px solid #000;
        }
        
        .left {
            background: #fddbc7;
            padding: 15px;
            border-right: 2px solid #000;
            width: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: light;
        }
        
        .center-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .top-center {
            background: #d9f0d3;
            padding: 10px;
            border-bottom: 2px solid #000;
            text-align: center;
            font-weight: light;
        }
        
        .main-center {
            background: #fff;
            padding: 15px;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: light;
            position: relative;
            overflow: hidden;
        }
        
        .right-area {
            width: 200px;
            border-left: 2px solid #000;
            display: flex;
            flex-direction: column;
        }
        
        .top-right {
            background: #fddbc7;
            padding: 15px;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: light;
            border-bottom: 2px solid #000;
        }
        
        .bottom-right {
            background: #d9f0d3;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: light;
        }
        
        .footer {
            background: #b3cde0;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .y-box {
            border: 2px solid #000;
            padding: 5px 10px;
            background: #fff;
            font-weight: light;
        }
        
        .menu ul { 
            list-style: none; 
            margin: 0; 
            padding: 0; 
            display: flex; 
            gap: 15px; 
        }
        
        .menu a { 
            text-decoration: none; 
            color: black; 
            font-weight: light; 
            padding: 5px 10px;
            border-radius: 3px;
            transition: background-color 0.3s;
        }
        
        .menu a:hover {
            background-color: rgba(255,255,255,0.3);
        }
        
        /* Стилі для анімації */
        #playBtn {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }
        
        #playBtn:hover {
            background-color: #45a049;
        }
        
        /* Work area - повністю заповнює блок 5 */
        .work-area {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            z-index: 100;
            display: none;
            flex-direction: column;
        }
        
        /* Anim area - (Wmax-10px) х (Hmax-50px) з зеленою рамкою 5px */
        .anim-area {
            flex: 1;
            border: 5px solid green;
            margin: 0 5px;
            position: relative;
            overflow: hidden;
        }
        
        /* Controls - решта місця */
        .controls-area {
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 10px;
            background: #f0f0f0;
        }
        
        /* Круг радіусом 10px */
        .circle {
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: green;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
        }
        
        /* Текстури 32x32 */
        .texture {
            position: absolute;
            width: 32px;
            height: 32px;
            pointer-events: none;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            color: #000;
        }
        
        /* Повідомлення зліва в controls */
        .event-messages {
            flex: 1;
            overflow-y: auto;
            max-height: 40px;
            padding: 5px;
            font-size: 12px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 3px;
            margin-right: 10px;
        }
        
        .event-item {
            margin-bottom: 2px;
            padding-bottom: 2px;
            border-bottom: 1px dotted #eee;
        }
        
        /* Кнопки */
        .close-btn, .start-btn, .reload-btn {
            padding: 5px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .close-btn {
            background: #ff4444;
            color: white;
            margin-left: 10px;
        }
        
        .start-btn {
            background: #4CAF50;
            color: white;
        }
        
        .reload-btn {
            background: #2196F3;
            color: white;
        }
        
        /* Квадрантні лінії */
        .quadrant-line {
            position: absolute;
            background: rgba(0, 0, 0, 0.1);
            pointer-events: none;
            z-index: 1;
        }
        
        .vertical-line {
            width: 1px;
            height: 100%;
            left: 50%;
            top: 0;
        }
        
        .horizontal-line {
            width: 100%;
            height: 1px;
            top: 50%;
            left: 0;
        }
        
        /* Таблиця результатів */
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .results-table th,
        .results-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .results-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        
        .method1 {
            background-color: #e8f4fd;
        }
        
        .method2 {
            background-color: #f0f8f0;
        }
    </style>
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
                        <div id="controlButtons">
                            <button class="start-btn" id="startBtn">Start</button>
                            <button class="close-btn" id="closeBtn">Close</button>
                        </div>
                    </div>
                </div>
                
                <!-- Результати порівняння -->
                <div id="resultsContainer" style="display: none;"></div>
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

<script>
// Глобальні змінні
let animationInterval;
let stepCounter = 0;
let direction = 0; // 0: вліво, 1: вгору, 2: вправо, 3: вниз
let stepSize = 1;
let circleX, circleY;
let eventId = 0;
let circleElement;
let visitedQuadrants = new Set();
let isAnimationActive = false;
const CIRCLE_RADIUS = 10;
const ANIMATION_SPEED = 50; // 50ms між кроками

// Функція для відправки події на сервер (спосіб 1)
function sendEventToServer(eventData) {
    const data = {
        id: eventData.id,
        type: eventData.type,
        message: eventData.message,
        timestamp: eventData.timestamp,
        localTime: new Date().toISOString(),
        stepSize: eventData.stepSize || null,
        quadrant: eventData.quadrant || null,
        x: eventData.x || null,
        y: eventData.y || null
    };
    
    // Використовуємо XMLHttpRequest для сумісності
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'log_event.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            console.log('Подія відправлена на сервер:', xhr.responseText);
        }
    };
    
    xhr.onerror = function() {
        console.error('Помилка відправки події');
    };
    
    xhr.send('data=' + encodeURIComponent(JSON.stringify(data)));
}

// Функція для збереження події в LocalStorage (спосіб 2)
function saveEventToLocalStorage(eventData) {
    // Отримуємо поточні події
    let storedEvents = JSON.parse(localStorage.getItem('animationEvents'));
    if (!storedEvents) {
        storedEvents = [];
    }
    
    // Додаємо нову подію
    storedEvents.push(eventData);
    
    // Зберігаємо назад
    localStorage.setItem('animationEvents', JSON.stringify(storedEvents));
    
    // Відображаємо повідомлення
    displayEventMessage(eventData);
}

// Функція для відображення повідомлення в controls
function displayEventMessage(eventData) {
    const eventMessages = document.getElementById('eventMessages');
    const time = new Date(eventData.timestamp).toLocaleTimeString('uk-UA');
    
    // Створюємо елемент повідомлення
    const messageDiv = document.createElement('div');
    messageDiv.className = 'event-item';
    messageDiv.innerHTML = `<strong>${eventData.id}</strong>: ${eventData.message} <small>(${time})</small>`;
    
    // Додаємо на початок
    eventMessages.insertBefore(messageDiv, eventMessages.firstChild);
    
    // Обмежуємо кількість повідомлень
    while (eventMessages.children.length > 5) {
        eventMessages.removeChild(eventMessages.lastChild);
    }
}

// Функція створення текстури
function createTexture(quadrantNumber, x, y) {
    const texture = document.createElement('div');
    texture.className = 'texture';
    texture.style.left = x + 'px';
    texture.style.top = y + 'px';
    texture.setAttribute('data-quadrant', quadrantNumber);
    
    // Кольори для кожного квадранта
    const colors = ['#FF9999', '#99FF99', '#9999FF', '#FFFF99'];
    const patterns = ['dots', 'lines', 'grid', 'waves'];
    
    texture.style.backgroundColor = colors[quadrantNumber - 1];
    texture.style.border = '1px solid #000';
    texture.textContent = quadrantNumber;
    
    // Додаємо візерунок через background
    switch(patterns[quadrantNumber - 1]) {
        case 'dots':
            texture.style.backgroundImage = 'radial-gradient(#000 1px, transparent 1px)';
            texture.style.backgroundSize = '8px 8px';
            break;
        case 'lines':
            texture.style.backgroundImage = 'repeating-linear-gradient(0deg, #000, #000 1px, transparent 1px, transparent 8px)';
            break;
        case 'grid':
            texture.style.backgroundImage = 
                'repeating-linear-gradient(0deg, #000, #000 1px, transparent 1px, transparent 8px), ' +
                'repeating-linear-gradient(90deg, #000, #000 1px, transparent 1px, transparent 8px)';
            break;
        case 'waves':
            texture.style.backgroundImage = 'repeating-linear-gradient(45deg, #000, #000 2px, transparent 2px, transparent 8px)';
            break;
    }
    
    return texture;
}

// Функція завантаження текстур
function loadTextures() {
    const animArea = document.getElementById('animArea');
    const rect = animArea.getBoundingClientRect();
    
    // Видаляємо старі текстури
    const oldTextures = animArea.querySelectorAll('.texture');
    oldTextures.forEach(texture => texture.remove());
    
    // Координати для текстур (центри квадрантів)
    const texturePositions = [
        {quadrant: 1, x: rect.width/4 - 16, y: rect.height/4 - 16},
        {quadrant: 2, x: 3*rect.width/4 - 16, y: rect.height/4 - 16},
        {quadrant: 3, x: rect.width/4 - 16, y: 3*rect.height/4 - 16},
        {quadrant: 4, x: 3*rect.width/4 - 16, y: 3*rect.height/4 - 16}
    ];
    
    // Створюємо текстури
    texturePositions.forEach(pos => {
        const texture = createTexture(pos.quadrant, pos.x, pos.y);
        animArea.appendChild(texture);
    });
}

// Функція ініціалізації анімації
function initAnimation() {
    const animArea = document.getElementById('animArea');
    const rect = animArea.getBoundingClientRect();
    
    // Видаляємо старий круг
    if (circleElement) {
        circleElement.remove();
    }
    
    // Створюємо новий круг
    circleElement = document.createElement('div');
    circleElement.className = 'circle';
    
    // Початкова позиція - центр
    circleX = rect.width / 2;
    circleY = rect.height / 2;
    
    circleElement.style.left = circleX + 'px';
    circleElement.style.top = circleY + 'px';
    
    animArea.appendChild(circleElement);
    
    // Завантажуємо текстури
    loadTextures();
    
    // Скидаємо параметри
    stepCounter = 0;
    direction = 0;
    stepSize = 1;
    visitedQuadrants.clear();
    isAnimationActive = false;
    
    // Очищаємо повідомлення
    document.getElementById('eventMessages').innerHTML = '<div>Очікування подій...</div>';
    
    // Оновлюємо кнопки
    const startBtn = document.getElementById('startBtn');
    startBtn.style.display = 'inline-block';
    startBtn.disabled = false;
    startBtn.textContent = 'Start';
    
    // Видаляємо кнопку reload якщо вона є
    const reloadBtn = document.querySelector('.reload-btn');
    if (reloadBtn) {
        reloadBtn.remove();
    }
    
    // Логуємо ініціалізацію
    eventId++;
    const initEvent = {
        id: eventId,
        type: 'init',
        message: 'Анімація ініціалізована',
        timestamp: new Date().toISOString()
    };
    
    saveEventToLocalStorage(initEvent);
    sendEventToServer(initEvent);
}

// Функція для визначення квадранта
function getQuadrant(x, y) {
    const animArea = document.getElementById('animArea');
    const rect = animArea.getBoundingClientRect();
    
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;
    
    if (x < centerX && y < centerY) return 1;
    if (x >= centerX && y < centerY) return 2;
    if (x < centerX && y >= centerY) return 3;
    if (x >= centerX && y >= centerY) return 4;
    return 0;
}

// Функція одного кроку анімації
function animationStep() {
    if (!isAnimationActive) return;
    
    const animArea = document.getElementById('animArea');
    const rect = animArea.getBoundingClientRect();
    
    // Рух залежно від напрямку
    switch(direction) {
        case 0: // Вліво
            circleX -= stepSize;
            if (circleX < CIRCLE_RADIUS) {
                circleX = CIRCLE_RADIUS;
                direction = 1;
                stepSize++;
                stepCounter = 0;
            }
            break;
        case 1: // Вгору
            circleY -= stepSize;
            if (circleY < CIRCLE_RADIUS) {
                circleY = CIRCLE_RADIUS;
                direction = 2;
                stepSize++;
                stepCounter = 0;
            }
            break;
        case 2: // Вправо
            circleX += stepSize;
            if (circleX > rect.width - CIRCLE_RADIUS) {
                circleX = rect.width - CIRCLE_RADIUS;
                direction = 3;
                stepSize++;
                stepCounter = 0;
            }
            break;
        case 3: // Вниз
            circleY += stepSize;
            if (circleY > rect.height - CIRCLE_RADIUS) {
                circleY = rect.height - CIRCLE_RADIUS;
                direction = 0;
                stepSize++;
                stepCounter = 0;
            }
            break;
    }
    
    // Оновлюємо позицію круга
    circleElement.style.left = circleX + 'px';
    circleElement.style.top = circleY + 'px';
    
    // Збільшуємо лічильник кроків
    stepCounter++;
    
    // Визначаємо поточний квадрант
    const currentQuadrant = getQuadrant(circleX, circleY);
    
    // Логуємо крок
    eventId++;
    const stepEvent = {
        id: eventId,
        type: 'step',
        message: `Крок ${stepSize}: рух ${['вліво', 'вгору', 'вправо', 'вниз'][direction]}`,
        timestamp: new Date().toISOString(),
        stepSize: stepSize,
        quadrant: currentQuadrant,
        x: Math.round(circleX),
        y: Math.round(circleY)
    };
    
    saveEventToLocalStorage(stepEvent);
    sendEventToServer(stepEvent);
    
    // Перевіряємо чи круг зайшов у новий квадрант
    if (currentQuadrant > 0 && !visitedQuadrants.has(currentQuadrant)) {
        visitedQuadrants.add(currentQuadrant);
        
        // Логуємо вхід у квадрант
        eventId++;
        const quadrantEvent = {
            id: eventId,
            type: 'quadrant',
            message: `Круг у квадранті ${currentQuadrant}`,
            timestamp: new Date().toISOString(),
            quadrant: currentQuadrant
        };
        
        saveEventToLocalStorage(quadrantEvent);
        sendEventToServer(quadrantEvent);
        
        // Якщо відвідані всі 4 квадранта
        if (visitedQuadrants.size === 4) {
            stopAnimation();
            
            // Логуємо завершення
            eventId++;
            const completionEvent = {
                id: eventId,
                type: 'completion',
                message: 'Анімація завершена: круг відвідав всі квадранти',
                timestamp: new Date().toISOString()
            };
            
            saveEventToLocalStorage(completionEvent);
            sendEventToServer(completionEvent);
            
            // Замінюємо кнопку start на reload
            const startBtn = document.getElementById('startBtn');
            startBtn.style.display = 'none';
            
            const reloadBtn = document.createElement('button');
            reloadBtn.className = 'reload-btn';
            reloadBtn.textContent = 'Reload';
            reloadBtn.onclick = function() {
                initAnimation();
                
                // Логуємо перезавантаження
                eventId++;
                const reloadEvent = {
                    id: eventId,
                    type: 'reload',
                    message: 'Анімація перезавантажена',
                    timestamp: new Date().toISOString()
                };
                
                saveEventToLocalStorage(reloadEvent);
                sendEventToServer(reloadEvent);
            };
            
            document.getElementById('controlButtons').appendChild(reloadBtn);
        }
    }
}

// Функція запуску анімації
function startAnimation() {
    if (isAnimationActive) return;
    
    isAnimationActive = true;
    
    // Блокуємо кнопку start
    const startBtn = document.getElementById('startBtn');
    startBtn.disabled = true;
    
    // Запускаємо інтервал
    animationInterval = setInterval(animationStep, ANIMATION_SPEED);
    
    // Логуємо старт
    eventId++;
    const startEvent = {
        id: eventId,
        type: 'start',
        message: 'Анімація розпочата',
        timestamp: new Date().toISOString()
    };
    
    saveEventToLocalStorage(startEvent);
    sendEventToServer(startEvent);
}

// Функція зупинки анімації
function stopAnimation() {
    if (!isAnimationActive) return;
    
    isAnimationActive = false;
    clearInterval(animationInterval);
    
    // Логуємо зупинку
    eventId++;
    const stopEvent = {
        id: eventId,
        type: 'stop',
        message: 'Анімація зупинена',
        timestamp: new Date().toISOString()
    };
    
    saveEventToLocalStorage(stopEvent);
    sendEventToServer(stopEvent);
}

// Функція закриття анімації
function closeAnimation() {
    const workArea = document.getElementById('workArea');
    const originalContent = document.getElementById('originalContent');
    
    // Зупиняємо анімацію якщо активна
    if (isAnimationActive) {
        stopAnimation();
    }
    
    // Ховаємо анімаційну область
    workArea.style.display = 'none';
    
    // Показуємо оригінальний контент
    originalContent.style.display = 'block';
    
    // Логуємо закриття
    eventId++;
    const closeEvent = {
        id: eventId,
        type: 'close',
        message: 'Анімаційна область закрита',
        timestamp: new Date().toISOString()
    };
    
    saveEventToLocalStorage(closeEvent);
    sendEventToServer(closeEvent);
    
    // Відправляємо пакетні дані з LocalStorage
    sendBatchEvents();
    
    // Показуємо результати порівняння
    showComparisonResults();
}

// Функція для відправки пакетних даних
function sendBatchEvents() {
    const storedEvents = JSON.parse(localStorage.getItem('animationEvents')) || [];
    
    if (storedEvents.length > 0) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'log_batch.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                console.log('Пакетні дані відправлено:', xhr.responseText);
            }
        };
        
        xhr.send('data=' + encodeURIComponent(JSON.stringify({
            events: storedEvents,
            batchTime: new Date().toISOString()
        })));
    }
}

// Функція для показу результатів порівняння
function showComparisonResults() {
    const mainCenter = document.getElementById('mainCenter');
    const originalContent = document.getElementById('originalContent');
    const resultsContainer = document.getElementById('resultsContainer');
    
    // Ховаємо оригінальний контент
    originalContent.style.display = 'none';
    
    // Отримуємо дані з LocalStorage
    const localStorageEvents = JSON.parse(localStorage.getItem('animationEvents')) || [];
    
    // Отримуємо дані з сервера
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_events.php', true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            let serverEvents;
            try {
                serverEvents = JSON.parse(xhr.responseText);
                if (!Array.isArray(serverEvents)) {
                    serverEvents = [];
                }
            } catch (e) {
                serverEvents = [];
            }
            
            // Створюємо таблицю порівняння
            let html = '<h3>Порівняння методів збереження подій</h3>';
            html += '<table class="results-table">';
            html += '<thead><tr>';
            html += '<th>#</th>';
            html += '<th class="method1">Спосіб 1: Сервер</th>';
            html += '<th class="method2">Спосіб 2: LocalStorage</th>';
            html += '<th>Різниця часу</th>';
            html += '</tr></thead>';
            html += '<tbody>';
            
            // Знаходимо максимальну кількість подій
            const maxEvents = Math.max(localStorageEvents.length, serverEvents.length);
            
            for (let i = 0; i < maxEvents; i++) {
                const serverEvent = serverEvents[i];
                const localEvent = localStorageEvents[i];
                
                html += '<tr>';
                html += `<td>${i + 1}</td>`;
                
                // Колонка сервера
                html += '<td class="method1">';
                if (serverEvent) {
                    const time = new Date(serverEvent.timestamp).toLocaleTimeString('uk-UA');
                    html += `<strong>${serverEvent.id}:</strong> ${serverEvent.message}<br>`;
                    html += `<small>${time}</small>`;
                } else {
                    html += '—';
                }
                html += '</td>';
                
                // Колонка LocalStorage
                html += '<td class="method2">';
                if (localEvent) {
                    const time = new Date(localEvent.timestamp).toLocaleTimeString('uk-UA');
                    html += `<strong>${localEvent.id}:</strong> ${localEvent.message}<br>`;
                    html += `<small>${time}</small>`;
                } else {
                    html += '—';
                }
                html += '</td>';
                
                // Колонка різниці
                html += '<td>';
                if (serverEvent && localEvent) {
                    const serverTime = new Date(serverEvent.timestamp).getTime();
                    const localTime = new Date(localEvent.timestamp).getTime();
                    const diff = Math.abs(serverTime - localTime);
                    html += `${diff} мс`;
                } else if (serverEvent || localEvent) {
                    html += 'Відсутнє';
                } else {
                    html += '—';
                }
                html += '</td>';
                
                html += '</tr>';
            }
            
            html += '</tbody></table>';
            
            // Кнопка для повернення
            html += '<div style="margin-top: 20px;">';
            html += '<button onclick="location.reload()" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">';
            html += 'Спробувати ще раз';
            html += '</button>';
            html += '</div>';
            
            resultsContainer.innerHTML = html;
            resultsContainer.style.display = 'block';
        } else {
            resultsContainer.innerHTML = '<p>Помилка завантаження даних з сервера</p>';
            resultsContainer.style.display = 'block';
        }
    };
    
    xhr.onerror = function() {
        resultsContainer.innerHTML = '<p>Помилка з\'єднання з сервером</p>';
        resultsContainer.style.display = 'block';
    };
    
    xhr.send();
}

// Ініціалізація при завантаженні сторінки
document.addEventListener('DOMContentLoaded', function() {
    // Кнопка Play у блоці 3
    document.getElementById('playBtn').addEventListener('click', function() {
        const workArea = document.getElementById('workArea');
        const originalContent = document.getElementById('originalContent');
        const resultsContainer = document.getElementById('resultsContainer');
        
        // Ховаємо оригінальний контент та результати
        originalContent.style.display = 'none';
        resultsContainer.style.display = 'none';
        
        // Показуємо анімаційну область
        workArea.style.display = 'flex';
        
        // Ініціалізуємо анімацію
        initAnimation();
        
        // Логуємо відкриття
        eventId++;
        const openEvent = {
            id: eventId,
            type: 'open',
            message: 'Анімаційна область відкрита',
            timestamp: new Date().toISOString()
        };
        
        saveEventToLocalStorage(openEvent);
        sendEventToServer(openEvent);
    });
    
    // Кнопка Start
    document.getElementById('startBtn').addEventListener('click', startAnimation);
    
    // Кнопка Close
    document.getElementById('closeBtn').addEventListener('click', closeAnimation);
});
</script>
</body>
</html>