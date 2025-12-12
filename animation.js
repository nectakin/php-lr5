// ======================================================
//  Конфігурація
// ======================================================
const CIRCLE_RADIUS = 10;       // радіус круга
const STEP_INTERVAL = 180;      // інтервал між зміщеннями, мс (повільніше)
const LS_KEY = "animationEvents";

// ======================================================
//  Глобальні змінні
// ======================================================
let animArea, workArea, originalContent, resultsContainer;
let playBtn, startBtn, closeBtn, eventMessagesContainer;

let circle = null;
let circleX = 0, circleY = 0;   // координати центру круга всередині anim
let centerX = 0, centerY = 0;

let isAnimating = false;
let stepCounter = 0;
let animationTimer = null;

let visitedQuadrants = new Set();   // {1,2,3,4}, коли всі є – зупинка
let eventId = 0;

// ======================================================
//  Допоміжні функції: логування / виведення
// ======================================================

// збереження події у LocalStorage (спосіб 2)
function saveEventToLocalStorage(ev) {
    const arr = JSON.parse(localStorage.getItem(LS_KEY) || "[]");
    arr.push(ev);
    localStorage.setItem(LS_KEY, JSON.stringify(arr));
    console.log("LS save:", ev); // щоб ти бачила, що летить в LocalStorage
}

// відправка події на сервер негайно (спосіб 1)
function sendEventToServer(ev) {
    const payload = {
        ...ev,
        localTime: new Date().toISOString()
    };

    console.log("[SEND SINGLE] → log_event.php", payload);

    fetch("log_event.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "data=" + encodeURIComponent(JSON.stringify(payload))
    })
        .then(r => r.text())
        .then(txt => {
            console.log("[RESPONSE SINGLE] ← log_event.php:", txt);
        })
        .catch(err => {
            console.error("[ERROR SINGLE] log_event.php:", err);
        });
}


// виведення повідомлення у блок controls (хронологічно, знизу догори)
function displayEventMessage(ev) {
    const time = new Date(ev.timestamp).toLocaleTimeString("uk-UA");
    const div = document.createElement("div");
    div.className = "event-item";
    div.innerHTML =
        `<strong>${ev.id}</strong>: ${ev.message} <small>(${time})</small>`;
    // додаємо в КІНЕЦЬ – від старого до нового
    eventMessagesContainer.appendChild(div);
}

// створюємо об'єкт події
function makeEvent(type, message, extra = {}) {
    return {
        id: ++eventId,
        type,
        message,
        timestamp: new Date().toISOString(),
        ...extra
    };
}

// універсальне логування (два способи + текст)
function logEvent(type, message, extra = {}) {
    const ev = makeEvent(type, message, extra);

    saveEventToLocalStorage(ev);  // спосіб 2: копимо в LocalStorage
    sendEventToServer(ev);        // спосіб 1: відразу на сервер
    displayEventMessage(ev);      // текст зліва

    return ev;
}

// відправити накопичені події одним батчем (спосіб 2 -> сервер)
function sendBatchToServer() {
    const arr = JSON.parse(localStorage.getItem(LS_KEY) || "[]");
    if (!arr.length) {
        console.log("[BATCH] Немає подій для відправки.");
        return;
    }

    const payload = {
        events: arr,
        batchTime: new Date().toISOString()
    };

    console.log("[SEND BATCH] → log_batch_event.php", payload);

    fetch("log_batch_event.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "data=" + encodeURIComponent(JSON.stringify(payload))
    })
        .then(r => r.text())
        .then(txt => {
            console.log("[RESPONSE BATCH] ← log_batch_event.php:", txt);
        })
        .catch(err => {
            console.error("[ERROR BATCH] log_batch_event.php:", err);
        });
}


// ======================================================
//  Текстури / фон
// ======================================================

function createTexture(q) {
    const div = document.createElement("div");
    div.className = "texture texture-q" + q;
    div.dataset.quadrant = String(q);
    return div;
}

function buildTextures() {
    // очищаємо старі текстури
    animArea.querySelectorAll(".texture").forEach(el => el.remove());

    // додаємо 4 квадранти-текстури
    for (let q = 1; q <= 4; q++) {
        animArea.appendChild(createTexture(q));
    }
}


// ======================================================
//  Геометрія: центр, квадранти
// ======================================================

function updateCenter() {
    if (!animArea) return;
    // беремо реальний розмір внутрішньої області anim
    const width = animArea.clientWidth;
    const height = animArea.clientHeight;

    centerX = width / 2;
    centerY = height / 2;
}

function placeCircleToCenter() {
    updateCenter();
    // ставимо центр круга рівно по центру anim
    circleX = centerX;
    circleY = centerY;
    updateCirclePosition();
}


function updateCirclePosition() {
    if (!circle) return;
    circle.style.left = (circleX - CIRCLE_RADIUS) + "px";
    circle.style.top = (circleY - CIRCLE_RADIUS) + "px";
}

function getQuadrant(cx, cy) {
    if (cx < centerX && cy < centerY) return 1;
    if (cx >= centerX && cy < centerY) return 2;
    if (cx < centerX && cy >= centerY) return 3;
    if (cx >= centerX && cy >= centerY) return 4;
    return 0;
}

// ======================================================
//  Анімація
// ======================================================

function animationStep() {
    if (!isAnimating) return;

    const rect = animArea.getBoundingClientRect();

    // номер кроку (1,2,3,...)
    stepCounter += 1;
    const stepSize = stepCounter;

    // 0: вліво, 1: вгору, 2: вправо, 3: вниз — по колу
    const dirIndex = (stepCounter - 1) % 4;
    const directionNames = ["вліво", "вгору", "вправо", "вниз"];

    switch (dirIndex) {
        case 0: circleX -= stepSize; break; // вліво
        case 1: circleY -= stepSize; break; // вгору
        case 2: circleX += stepSize; break; // вправо
        case 3: circleY += stepSize; break; // вниз
    }

    // НЕ обрізаємо по краях, тому що зупиняємось ще до вильоту
    // (нам важливі квадранти, а не межі)

    updateCirclePosition();

    // лог кроку
    logEvent("step", `Крок ${stepCounter}: рух ${directionNames[dirIndex]}`, {
        stepSize,
        x: Math.round(circleX),
        y: Math.round(circleY)
    });

    // визначаємо квадрант
    const currentQuadrant = getQuadrant(circleX, circleY);

    if (currentQuadrant && !visitedQuadrants.has(currentQuadrant)) {
        visitedQuadrants.add(currentQuadrant);

        logEvent("quadrant", `Круг у квадранті ${currentQuadrant}`, {
            quadrant: currentQuadrant
        });

        if (visitedQuadrants.size === 4) {
            completeAnimation();
        }
    }
}

function startAnimation() {
    if (isAnimating) return;
    isAnimating = true;
    stepCounter = 0;

    // після натискання start – вона стає недоступною
    startBtn.disabled = true;

    logEvent("start", "Кнопка «start» натиснута — анімація розпочата");

    animationTimer = setInterval(animationStep, STEP_INTERVAL);
}

function stopAnimation(reason) {
    if (!isAnimating) return;
    isAnimating = false;

    clearInterval(animationTimer);
    animationTimer = null;

    logEvent("stop", reason || "Анімація зупинена");
}

// коли круг побував у 4 квадрантах
function completeAnimation() {
    stopAnimation("Круг побував у всіх квадрантах — анімація зупинена");

    logEvent("completion", "Анімація завершена: круг відвідав усі квадранти");

    // Тепер start повністю зникає, зʼявляється reload
    startBtn.style.display = "none";

    let reloadBtn = document.getElementById("reloadBtn");
    if (!reloadBtn) {
        reloadBtn = document.createElement("button");
        reloadBtn.id = "reloadBtn";
        reloadBtn.textContent = "Reload";
        reloadBtn.className = "start-btn";
        reloadBtn.onclick = reloadAnimation;

        const controlsContainer = document.querySelector(".controls-container");
        controlsContainer.appendChild(reloadBtn);
    }
}

// перезапуск анімації так, ніби ми тільки-но натиснули Start
function reloadAnimation() {
    // лог події перезавантаження
    logEvent(
        "reload",
        "Кнопка «reload» натиснута — анімація перезапущена з початку"
    );

    if (animationTimer) {
        clearInterval(animationTimer);
        animationTimer = null;
    }
    isAnimating = false;

    visitedQuadrants = new Set();
    stepCounter = 0;

    placeCircleToCenter();

    const reloadBtn = document.getElementById("reloadBtn");
    if (reloadBtn) reloadBtn.remove();

    startBtn.style.display = "inline-block";
    startBtn.disabled = false;
}


// ======================================================
//  Ініціалізація анімаційного поля
// ======================================================

function initAnimation() {
    // скидаємо події поточного запуску
    localStorage.setItem(LS_KEY, "[]");
    eventId = 0;
    visitedQuadrants = new Set();
    stepCounter = 0;
    isAnimating = false;

    // текст зліва
    eventMessagesContainer.innerHTML = "<div>Очікування подій...</div>";

    // створюємо коло, якщо ще не було
    if (!circle) {
        circle = document.createElement("div");
        circle.className = "circle";
        animArea.appendChild(circle);
    }

    // квадрати-текстури залишаємо як було
    buildTextures();

    // ставимо коло точно в центр
    placeCircleToCenter();

    // КНОПКИ:
    // Start зліва — видима й активна
    startBtn.style.display = "inline-block";
    startBtn.disabled = false;

    // Reload, якщо був, ховаємо
    const reloadBtn = document.getElementById("reloadBtn");
    if (reloadBtn) {
        reloadBtn.style.display = "none";
    }

    // Close праворуч не чіпаємо — він завжди є
    // closeBtn.style.display = "inline-block"; // максимум так, якщо раптом хтось ховав

    // лог події ініціалізації
    logEvent("init", "Анімація ініціалізована");
}



// ======================================================
//  Закриття work та таблиця результатів
// ======================================================

function closeAnimation() {
    if (isAnimating) {
        stopAnimation("Анімація зупинена при натисканні «close»");
    }

    logEvent("close", "Кнопка «close» натиснута — робоче поле приховано");

    // спосіб 2: відправляємо батч на сервер
    sendBatchToServer();

    workArea.style.display = "none";
    showResultsTable();
}

// читаємо обидва способи з сервера і порівнюємо
function showResultsTable() {
    originalContent.style.display = "none";
    resultsContainer.style.display = "block";

    // локальна копія подій з LocalStorage — запасний варіант
    const localCopy = JSON.parse(localStorage.getItem(LS_KEY) || "[]");

    Promise.all([
        fetch("get_events.php").then(r => r.json()),        // спосіб 1: негайний (сервер)
        fetch("get_events_batch.php").then(r => r.json())   // спосіб 2: батч з LS (сервер)
    ])
        .then(([immediate, batch]) => {
            if (!Array.isArray(immediate)) immediate = [];
            if (!Array.isArray(batch)) batch = [];

            // Fallback 1: якщо з сервера нічого не прийшло, але в LS щось є —
            //           будуємо обидві колонки з LocalStorage
            if (!immediate.length && !batch.length && localCopy.length) {
                immediate = localCopy.map(e => ({
                    id: e.id,
                    message: e.message,
                    timestamp: e.timestamp
                }));
                batch = localCopy.map(e => ({
                    id: e.id,
                    message: e.message,
                    timestamp: e.timestamp
                }));
            }

            // Fallback 2: якщо один зі способів пустий, підтягуємо LocalStorage хоча б туди
            if (!immediate.length && localCopy.length) {
                immediate = localCopy.map(e => ({
                    id: e.id,
                    message: e.message,
                    timestamp: e.timestamp
                }));
            }
            if (!batch.length && localCopy.length) {
                batch = localCopy.map(e => ({
                    id: e.id,
                    message: e.message,
                    timestamp: e.timestamp
                }));
            }

            let html = `
                <h3>Порівняння методів збереження подій</h3>
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Спосіб 1: негайно (час сервера)</th>
                            <th>Спосіб 2: LocalStorage → батч (час з LS)</th>
                            <th>Різниця часу</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            const max = Math.max(immediate.length, batch.length);

            for (let i = 0; i < max; i++) {
                const se = immediate[i];
                const be = batch[i];

                const st = se ? se.timestamp : null;
                const bt = be ? be.timestamp : null;

                let diff = "—";
                if (st && bt) {
                    diff = Math.abs(new Date(st) - new Date(bt)) + " ms";
                } else if (st || bt) {
                    diff = "Відсутнє";
                }

                html += "<tr>";
                html += `<td>${i + 1}</td>`;

                html += "<td>";
                if (se) {
                    html += `<strong>${se.id}</strong>: ${se.message || ""}<br><small>${st}</small>`;
                } else {
                    html += "—";
                }
                html += "</td>";

                html += "<td>";
                if (be) {
                    html += `<strong>${be.id}</strong>: ${be.message || ""}<br><small>${bt}</small>`;
                } else {
                    html += "—";
                }
                html += "</td>";

                html += `<td>${diff}</td>`;
                html += "</tr>";
            }

            html += "</tbody></table>";
            resultsContainer.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            // Якщо взагалі біда з сервером — показуємо хоча б LS
            const localOnly = JSON.parse(localStorage.getItem(LS_KEY) || "[]");
            if (localOnly.length) {
                let html = `
                    <h3>Події (сервер недоступний, показано LocalStorage)</h3>
                    <table class="results-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Подія</th>
                                <th>Час (LS)</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                localOnly.forEach((e, idx) => {
                    html += `
                        <tr>
                            <td>${idx + 1}</td>
                            <td><strong>${e.id}</strong>: ${e.message || ""}</td>
                            <td>${e.timestamp || ""}</td>
                        </tr>
                    `;
                });
                html += "</tbody></table>";
                resultsContainer.innerHTML = html;
            } else {
                resultsContainer.innerHTML = "<p>Помилка отримання даних з сервера</p>";
            }
        });
}


// ======================================================
//  Привʼязка до DOM
// ======================================================

document.addEventListener("DOMContentLoaded", () => {
    animArea = document.getElementById("animArea");
    workArea = document.getElementById("workArea");
    originalContent = document.getElementById("originalContent");
    resultsContainer = document.getElementById("resultsContainer");
    playBtn = document.getElementById("playBtn");
    startBtn = document.getElementById("startBtn");
    closeBtn = document.getElementById("closeBtn");
    eventMessagesContainer = document.getElementById("eventMessages");
    console.log("[INIT LS] Поточні події в LocalStorage:", JSON.parse(localStorage.getItem(LS_KEY) || "[]"));

    playBtn.addEventListener("click", () => {
        workArea.style.display = "flex";
        originalContent.style.display = "none";
        resultsContainer.style.display = "none";
        resultsContainer.innerHTML = "";

        initAnimation();
        logEvent("play", "Кнопка «play» натиснута — робоче поле відкрите");
    });

    startBtn.addEventListener("click", startAnimation);
    closeBtn.addEventListener("click", closeAnimation);

    if (!localStorage.getItem(LS_KEY)) {
        localStorage.setItem(LS_KEY, "[]");
    }
});
