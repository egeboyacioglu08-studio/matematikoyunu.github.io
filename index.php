<?php
session_start();

// Kullanıcı giriş yapmamışsa giris.php'ye geri yolla (Güvenlik)
if (!isset($_SESSION['uye_id'])) {
    header("Location: giris.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ana Sayfa - Oyunlar</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Sadece oyun sayfası için ekstra stiller (Style.css'i bozmamak adına) */
        body { 
            display: block; 
            padding: 20px; 
            height: auto; 
            min-height: 100vh;
        }
        .header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        .header-bar h2 { margin: 0; color: #4facfe; }
        .btn-cikis {
            background: #e53e3e;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-cikis:hover { background: #c53030; }
        
        .games-container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-game {
            border: none;
            padding: 10px 20px;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <!-- YENİ EKLENEN ÜST BİLGİ VE ÇIKIŞ BARI -->
    <div class="header-bar">
        <h2>Hoş Geldin, <?= htmlspecialchars($_SESSION['kullanici_adi']) ?>! 🎉</h2>
        <a href="cikis.php" class="btn-cikis">🚪 Çıkış Yap</a>
    </div>

    <!-- OYUN KAPSAYICI ALANI -->
    <div class="games-container">
        <p style="color: #666; text-align:center; margin-bottom: 20px;">
            Aşağıdaki matematik oyunlarını oynayarak kendini test edebilirsin.
        </p>
        
        <h3 style="text-align: center; color: #4facfe; margin-bottom: 20px;">🎮 Mini Matematik Oyunları</h3>
        
        <!-- Oyun Seçim Menüsü -->
        <div id="game-selector" style="text-align: center; margin-bottom: 20px;">
            <button onclick="startDragonGame()" class="btn-game" style="background: #e53e3e;">🐉 Matematik Ejderhası'nı Oyna</button>
            <button onclick="startArenaGame()" class="btn-game" style="background: #4facfe;">⚔️ Seviyeli Arena'yı Oyna</button>
        </div>

        <!-- Oyun Ekranı -->
        <div id="game-screen" style="background: #1a1a2e; color: white; padding: 20px; border-radius: 8px; font-family: monospace; min-height: 250px; display: none;">
            <div id="game-output" style="white-space: pre-wrap; font-size: 16px; margin-bottom: 15px;"></div>
            
            <div id="game-input-area" style="display: none; align-items: center; gap: 10px;">
                <input type="text" id="game-input" style="padding: 8px; border-radius: 4px; border: none; width: 150px; outline:none;" autocomplete="off" placeholder="Cevabınız...">
                <button onclick="processInput()" class="btn-game" style="background: #48bb78; margin: 0;">Gönder</button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT OYUN MANTIĞI (Aynı Bırakıldı) -->
    <script>
        let currentGame = "";
        let can, puan, soruSayisi, ejderhaAtesi;
        let currentAnswer, currentQuestionIndex;
        let questions = [];

        const gameScreen = document.getElementById("game-screen");
        const gameOutput = document.getElementById("game-output");
        const gameInputArea = document.getElementById("game-input-area");
        const gameInput = document.getElementById("game-input");

        gameInput.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                processInput();
            }
        });

        function printOut(text, append = false) {
            if (append) gameOutput.innerHTML += text + "<br>";
            else gameOutput.innerHTML = text + "<br>";
        }

        // --- 1. OYUN: MATEMATİK EJDERHASI ---
        function startDragonGame() {
            currentGame = "dragon";
            can = 3;
            puan = 0;
            soruSayisi = 0;
            ejderhaAtesi = 5;
            
            gameScreen.style.display = "block";
            gameInputArea.style.display = "flex";
            gameInput.value = "";
            
            nextDragonQuestion();
        }

        function nextDragonQuestion() {
            if (can <= 0 || ejderhaAtesi <= 0) {
                endDragonGame();
                return;
            }

            let sayi1 = Math.floor(Math.random() * 20) + 1;
            let sayi2 = Math.floor(Math.random() * 10) + 1;
            let islemTuru = Math.floor(Math.random() * 2); 
            let islemSembolu;

            if (islemTuru === 1 && sayi1 < sayi2) {
                let temp = sayi1; sayi1 = sayi2; sayi2 = temp;
            }

            if (islemTuru === 0) {
                currentAnswer = sayi1 + sayi2;
                islemSembolu = '+';
            } else {
                currentAnswer = sayi1 - sayi2;
                islemSembolu = '-';
            }

            let asciiArt = `
              _        _
             / \\______( )
            |          |
            |  O    O  |    [ Ejderha Ateşi: ${ejderhaAtesi} ]
             \\___AA___/    [ Kalan Can: ${can}     ]
                 ||        
              __/  \\__     
             /        \\     
            `;

            printOut(asciiArt + `\nSoru ${soruSayisi + 1}: ${sayi1} ${islemSembolu} ${sayi2} = ?`);
            gameInput.focus();
        }

        function endDragonGame() {
            gameInputArea.style.display = "none";
            if (ejderhaAtesi <= 0) {
                printOut(`🎉 TEBRİKLER! EJDERHAYI YENDİN!\n\nToplam Puan: ${puan}\nToplam Soru: ${soruSayisi}`);
            } else {
                printOut(`☠️ OYUN BİTTİ!\nEjderha seni yendi.\n\nToplam Puan: ${puan}`);
            }
        }

        // --- 2. OYUN: SEVİYELİ ARENA ---
        function startArenaGame() {
            currentGame = "arenaSelect";
            gameScreen.style.display = "block";
            gameInputArea.style.display = "flex";
            gameInput.value = "";
            
            printOut("SEVİYELİ MATEMATİK ARENASINA HOŞ GELDİN!\nLütfen oynamak istediğin seviyeyi seç:\n\n1 - Ortaokul (Temel Cebir, Geometri)\n2 - Lise (Trigonometri, Logaritma)");
            gameInput.focus();
        }

        function startArenaLevel(level) {
            currentGame = "arenaPlay";
            can = 3;
            puan = 0;
            currentQuestionIndex = 0;

            if (level == 1) {
                questions = [
                    {q: "3x - 5 = 10 denkleminde x kaçtır?", a: "A) 3  B) 4  C) 5  D) 6", ans: "C"},
                    {q: "2/5 kesrinin yüzdelik karşılığı nedir?", a: "A) %20  B) %40  C) %50  D) %60", ans: "B"},
                    {q: "Alanı 64 olan karenin çevresi kaçtır?", a: "A) 16  B) 24  C) 32  D) 64", ans: "C"}
                ];
            } else {
                questions = [
                    {q: "Trigonometri: sin(30) + cos(60) kaçtır?", a: "A) 0  B) 1/2  C) 1  D) 2", ans: "C"},
                    {q: "Logaritma: log2(8) + log3(9) kaçtır?", a: "A) 4  B) 5  C) 6  D) 7", ans: "B"},
                    {q: "Analitik: x^2 + y^2 = 25 çemberinin yarıçapı?", a: "A) 5  B) 10  C) 25  D) 50", ans: "A"}
                ];
            }
            
            questions.sort(() => Math.random() - 0.5);
            nextArenaQuestion();
        }

        function nextArenaQuestion() {
            if (can <= 0 || currentQuestionIndex >= questions.length) {
                endArenaGame();
                return;
            }

            let qData = questions[currentQuestionIndex];
            currentAnswer = qData.ans;
            
            printOut(`--- ARENA | Soru ${currentQuestionIndex + 1} ---\n[Can: ${can}] | [Puan: ${puan}]\n\n${qData.q}\n${qData.a}\n\nCevabınız (A/B/C/D):`);
            gameInput.value = "";
            gameInput.focus();
        }

        function endArenaGame() {
            gameInputArea.style.display = "none";
            if (can > 0) {
                printOut(`🏆 TEBRİKLER! Arenadan sağ çıktın!\n\nKalan Can: ${can}\nToplam Puan: ${puan}`);
            } else {
                printOut(`☠️ OYUN BİTTİ! Canın sıfırlandı.\n\nToplam Puan: ${puan}`);
            }
        }

        function processInput() {
            let val = gameInput.value.trim().toUpperCase();
            gameInput.value = "";

            if (currentGame === "dragon") {
                let guess = parseInt(val);
                if (isNaN(guess)) { alert("Lütfen bir sayı girin!"); return; }
                
                if (guess === currentAnswer) {
                    puan += 10;
                    ejderhaAtesi--;
                    alert("DOĞRU CEVAP!");
                } else {
                    can--;
                    alert(`YANLIŞ! Doğru cevap: ${currentAnswer}`);
                }
                soruSayisi++;
                nextDragonQuestion();
                
            } else if (currentGame === "arenaSelect") {
                if (val === "1" || val === "2") {
                    startArenaLevel(val);
                } else {
                    alert("Lütfen 1 veya 2 girin!");
                }
            } else if (currentGame === "arenaPlay") {
                if (!["A", "B", "C", "D"].includes(val)) {
                    alert("Lütfen A, B, C veya D girin!");
                    return;
                }
                
                if (val === currentAnswer) {
                    puan += 10;
                    alert("HARİKA! Doğru bildin.");
                } else {
                    can--;
                    alert(`YANLIŞ CEVAP! Doğru şık: ${currentAnswer}`);
                }
                currentQuestionIndex++;
                nextArenaQuestion();
            }
        }
    </script>
</body>
</html>