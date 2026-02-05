<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>❤️ Valentine's Love Quest 2024 | Ultimate Edition ❤️</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;600&family=Pacifico&family=Courgette&family=Space+Mono&display=swap');

        :root {
            --primary-pink: #ff4d6d;
            --soft-pink: #ff85a1;
            --romantic-red: #ff2e63;
            --passion-purple: #c770ff;
            --gold-love: #ffd700;
            --ocean-blue: #08d9d6;
            --glitch-color: #00ff9d;
            --bsod-blue: #0000aa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: #000000e3;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><path fill="%23ff2e63" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>') 16 16, auto;
        }

        /* Fix: Confetti should not overlap container */
        .confetti {
            position: fixed !important;
            z-index: 1 !important; /* Lower than container's z-index */
            pointer-events: none;
        }

        /* Glitch Effects */
        .glitch {
            position: relative;
            animation: glitch 3s infinite;
        }

        @keyframes glitch {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }

        /* BSOD */
        .bsod {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--bsod-blue);
            color: white;
            z-index: 9999;
            padding: 40px;
            font-family: 'Space Mono', monospace;
            display: none;
        }

        /* Main Container - Increased z-index */
        .love-quest-container {
            position: relative;
            max-width: 500px;
            width: 95%;
            z-index: 100; /* Higher than confetti */
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 35px;
            padding: 2.5rem;
            box-shadow: 
                0 20px 50px rgba(0, 0, 0, 0.8),
                0 0 50px rgba(255, 46, 99, 0.3),
                0 0 100px rgba(199, 112, 255, 0.2);
            text-align: center;
            animation: cardEntrance 1s ease-out;
            position: relative;
            overflow: hidden;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(100px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Typography */
        .romantic-title {
            font-family: 'Dancing Script', cursive;
            color: white;
            font-size: 3.2rem;
            margin-bottom: 1rem;
            text-shadow: 
                0 0 20px var(--primary-pink),
                0 0 40px rgba(255, 77, 109, 0.5);
        }

        .love-nickname {
            font-family: 'Pacifico', cursive;
            color: var(--gold-love);
            font-size: 2.2rem;
            text-shadow: 
                0 0 15px gold,
                0 0 30px rgba(255, 215, 0, 0.5);
            animation: heartbeat 1.5s infinite;
        }

        @keyframes heartbeat {
            0% { transform: scale(1); }
            25% { transform: scale(1.1); }
            50% { transform: scale(1); }
            75% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .bisaya-text {
            color: var(--soft-pink);
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .english-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            font-style: italic;
            margin-bottom: 1.5rem;
        }

        .maritess-talk {
            background: rgba(255, 77, 109, 0.2);
            border-left: 4px solid var(--primary-pink);
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 10px;
            text-align: left;
            font-style: italic;
            color: var(--soft-pink);
            position: relative;
        }

        /* Photo Frame */
        .hologram-frame {
            width: 100%;
            height: 220px;
            background: linear-gradient(45deg, 
                rgba(255, 77, 109, 0.2), 
                rgba(199, 112, 255, 0.2)
            );
            border-radius: 25px;
            margin: 2rem 0;
            overflow: hidden;
            border: 3px solid rgba(255, 255, 255, 0.2);
            position: relative;
            box-shadow: 
                0 15px 35px rgba(0,0,0,0.5);
        }

        .hologram-frame img, .hologram-frame video, .hologram-frame canvas {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Enhanced Buttons */
        .btn-valentine {
            background: linear-gradient(135deg, 
                var(--romantic-red), 
                var(--primary-pink),
                var(--passion-purple)
            );
            color: white;
            padding: 18px 30px;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            width: 100%;
            font-size: 1.1rem;
            box-shadow: 
                0 10px 20px rgba(255, 46, 99, 0.4),
                0 0 20px rgba(255, 77, 109, 0.3);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 10px 0;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-valentine:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 
                0 15px 30px rgba(255, 46, 99, 0.6),
                0 0 40px rgba(255, 77, 109, 0.5);
        }

        .btn-heart {
            background: linear-gradient(135deg, 
                #ff002b, 
                #ff4d6d,
                #ff758f
            );
            animation: heartbeat 1.5s infinite;
        }

        /* LOVE CAPTCHA */
        .captcha-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 2rem 0;
        }
        
        .captcha-item {
            background: rgba(255,255,255,0.1);
            border: 3px dashed var(--primary-pink);
            border-radius: 20px;
            padding: 25px;
            cursor: pointer;
            font-size: 2.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .captcha-item:hover {
            transform: scale(1.1) rotate(5deg);
            background: rgba(255, 77, 109, 0.3);
            box-shadow: 0 0 30px rgba(255, 77, 109, 0.6);
        }
        
        .captcha-item.selected {
            border: 3px solid #4CAF50;
            background: rgba(76, 175, 80, 0.3);
            box-shadow: 0 0 40px rgba(76, 175, 80, 0.5);
            transform: scale(1.1);
        }

        /* PUMPING BATTERY */
        .love-meter-container {
            width: 100%;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            margin: 2rem 0;
            overflow: hidden;
            border: 2px solid rgba(255,255,255,0.2);
            position: relative;
        }
        
        .love-meter-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ff4d6d, #ffb3c1);
            transition: width 0.3s ease;
        }

        .pump-btn {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff002b, #ff4d6d);
            color: white;
            font-size: 2rem;
            border: none;
            cursor: pointer;
            animation: heartbeat 1s infinite;
            margin: 1rem auto;
            display: block;
        }

        /* Photo Booth Styles */
        #photo-booth-canvas, #photo-booth-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        .photo-booth-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 1rem 0;
            justify-content: center;
        }

        .photo-booth-btn {
            padding: 10px 20px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid var(--primary-pink);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .photo-booth-btn:hover {
            background: var(--primary-pink);
            transform: scale(1.1);
        }

        /* Emoji Art Canvas */
        .emoji-art-canvas {
            width: 100%;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            margin: 1rem 0;
            overflow: auto;
            padding: 20px;
            font-size: 24px;
            line-height: 1.5;
            border: 2px dashed var(--primary-pink);
            cursor: text;
            text-align: left;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .emoji-palette {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 1rem 0;
            padding: 1rem;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            justify-content: center;
        }

        /* Memory Game */
        .memory-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 2rem 0;
        }

        .memory-card {
            width: 100%;
            aspect-ratio: 1;
            background: var(--primary-pink);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            transform-style: preserve-3d;
            transition: transform 0.5s;
        }

        /* Dice Animation */
        @keyframes diceRoll {
            0% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(90deg) scale(1.1); }
            50% { transform: rotate(180deg) scale(1); }
            75% { transform: rotate(270deg) scale(1.1); }
            100% { transform: rotate(360deg) scale(1); }
        }

        /* Gift Box Animation */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Compatibility Circle */
        .compatibility-circle {
            width: 200px;
            height: 200px;
            margin: 0 auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Progress Indicator */
        .progress-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 1rem 0;
        }

        .progress-step {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .progress-step.active {
            background: var(--primary-pink);
            box-shadow: 0 0 10px var(--primary-pink);
            transform: scale(1.3);
        }

        /* Decoy Buttons */
        .decoy-btn {
            position: fixed !important;
            z-index: 1000;
            pointer-events: auto !important;
        }

        /* TERMINAL STYLE - FIXED ALIGNMENT */
        .terminal-box {
            background: #000;
            color: #0f0 !important; /* Force green color */
            font-family: 'Space Mono', monospace !important;
            padding: 15px;
            border-radius: 10px;
            margin: 1rem 0;
            border: 1px solid #333;
            overflow-y: auto;
            max-height: 200px;
            text-align: left !important; /* Force left alignment */
            white-space: pre-wrap;
            word-wrap: break-word;
            position: relative;
        }

        .terminal-line {
            margin-bottom: 5px;
            font-family: 'Space Mono', monospace !important;
            color: #0f0 !important;
            text-align: left !important;
            display: block;
            width: 100%;
            line-height: 1.4;
        }

        .terminal-cursor {
            display: inline-block;
            width: 8px;
            height: 16px;
            background: #0f0;
            animation: blink 1s infinite;
            vertical-align: middle;
            margin-left: 2px;
        }

        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }

        /* System Overload */
        .overload-warning {
            background: linear-gradient(135deg, #ff0000, #ff6b6b);
            color: white;
            padding: 1rem;
            border-radius: 15px;
            margin: 1rem 0;
            animation: flash 0.5s infinite;
        }

        @keyframes flash {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .glass-card {
                padding: 1.5rem;
                border-radius: 25px;
            }
            
            .romantic-title {
                font-size: 2.5rem;
            }
            
            .hologram-frame {
                height: 180px;
            }
            
            .captcha-item {
                padding: 20px;
                font-size: 2rem;
            }
            
            .memory-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .terminal-box {
                font-size: 0.85rem !important;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- BSOD Layer -->
    <div id="bsod-layer" class="bsod">
        <p style="font-size: 4rem; margin-bottom: 2rem;">💔</p>
        <h1 style="font-size: 2rem; margin-bottom: 1rem;">KILIG_OVERLOAD_ERROR</h1>
        <p style="margin-bottom: 1rem;">Your heart ran into a problem and needs to restart.</p>
        <p style="margin-bottom: 1rem;">We're just collecting some kilig info, and then we'll restart for you.</p>
        <div style="width: 100%; height: 20px; background: rgba(255,255,255,0.2); border-radius: 10px; margin: 2rem 0; overflow: hidden;">
            <div id="bsod-progress" style="width: 0%; height: 100%; background: #00ff00; transition: width 0.5s ease;"></div>
        </div>
        <p id="bsod-status" style="margin-bottom: 2rem;">Diagnosing heart failure...</p>
        <button class="btn-valentine" onclick="applyKissOfLife()" style="width: auto; padding: 15px 30px;">
            <i class="fas fa-heartbeat mr-2"></i>Apply 'Kiss of Life' to Reboot
        </button>
    </div>

    <!-- Main Content -->
    <div class="love-quest-container">
        <div class="glass-card" id="main-container">
            <?php
                $user_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Pinangga';
            ?>

            <div id="content-stage">
                <!-- Progress Indicator -->
                <div class="progress-indicator" id="progress-indicator">
                    <div class="progress-step active"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                </div>

                <div class="hologram-frame">
                    <img src="https://images.unsplash.com/photo-1518199266791-5375a83190b7?q=80&w=1000&auto=format&fit=crop" alt="Romantic Moment">
                </div>
               
                <h1 class="romantic-title">Uy, <span class="love-nickname"><?php echo $user_name; ?>!</span></h1>
                
                <div class="maritess-talk">
                    Ayaw sa'g biya, kay chika-chika pa ta. Basin robot man ka, 'no? Patyon ta ka ni Maritess!
                </div>
                
                <p class="english-text">(Don't leave yet, Maritess is here to spill the tea... and love.)</p>

                <button class="btn-valentine btn-heart" onclick="startLoveCaptcha()">
                    <i class="fas fa-robot mr-2"></i>Prove You're Not a Cold-Hearted Robot
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="background: linear-gradient(135deg, #00b09b, #96c93d); margin-top: 1rem;">
                    <i class="fas fa-gamepad mr-2"></i> More Fun Games & Features
                </button>
            </div>
        </div>
    </div>

    <!-- Audio Elements -->
    <audio id="romantic-music" loop>
        <source src="https://assets.mixkit.co/music/preview/mixkit-loving-you-117.mp3" type="audio/mpeg">
    </audio>
    
    <audio id="heartbeat-sound">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-heartbeat-759.mp3" type="audio/mpeg">
    </audio>
    
    <audio id="glitch-sound">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-computer-glitch-2346.mp3" type="audio/mpeg">
    </audio>
    
    <audio id="error-sound">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-wrong-answer-fail-notification-946.mp3" type="audio/mpeg">
    </audio>

    <script>
        // Global Variables
        const userName = "<?php echo $user_name; ?>";
        let currentStep = 1;
        let loveScore = 50;
        let maritessPersonality = true;
        let selectedCaptchaItems = [];
        let pumpCount = 0;
        let repairClicks = 0;
        let dodgeCount = 0;
        let decoyButtons = [];
        let memoryCards = [];
        let memoryMatches = 0;
        let memoryFlippedCards = [];
        let cameraStream = null;
        
        // Maritess Dialogue Database
        const maritessMessages = [
            "Hala! Robot man tingali ni! 😱",
            "Sige lang, Maritess na bahala nimo! 😎",
            "Ayaw kauwaw, bata pa man ko! 🥴",
            "Grabi ka, patyon tika ani! 😂",
            "Kuan... unsa man jud? 🤔",
            "Ambot nimo oy! Kalagot! 😤",
            "Sige na, click na lang! 😜",
            "Wa na'y laing makabuhat ani! 😅",
            "Pangutana jud nimo, Maritess! 👊",
            "Hapit na, padayon lang! 💪"
        ];
        
        const bisayaPleas = [
            "Ayaw sa'g biya! 🥺",
            "Dili pa ko andam! 😭",
            "Usa lang ka higayon! 🙏",
            "Pasagdi sa ko! 😖",
            "Wa koy kwarta! 💸",
            "Mao na jud na? 😰",
            "Dili na gyud? 😢",
            "Last na! Promise! 🤞",
            "Wa nay lain? 😔",
            "Ako ra gihapon! 😍"
        ];

        // Dynamic Narrative: Maritess talks
        function maritessSays(message) {
            const talkDiv = document.createElement('div');
            talkDiv.className = 'maritess-talk';
            talkDiv.innerHTML = message;
            
            const content = document.getElementById('content-stage');
            content.appendChild(talkDiv);
            
            talkDiv.scrollIntoView({ behavior: 'smooth' });
            
            return talkDiv;
        }

        // Update progress indicator
        function updateProgress(step) {
            const steps = document.querySelectorAll('.progress-step');
            steps.forEach((stepEl, index) => {
                if (index < step) {
                    stepEl.style.background = 'var(--primary-pink)';
                    stepEl.style.boxShadow = '0 0 10px var(--primary-pink)';
                } else {
                    stepEl.style.background = 'rgba(255,255,255,0.2)';
                    stepEl.style.boxShadow = 'none';
                }
            });
            currentStep = step;
        }

        // Update card content
        function updateCard(html) {
            const container = document.getElementById('content-stage');
            container.style.opacity = 0;
            setTimeout(() => {
                container.innerHTML = html;
                container.style.opacity = 1;
                updateProgress(currentStep);
            }, 300);
        }

        // 1. LOVE CAPTCHA - Prove not a robot
        function startLoveCaptcha() {
            updateProgress(1);
            updateCard(`
                <div class="maritess-talk">
                    Hala! Robot test na! Pili-a ang mga butang nga nagpakita og gugma, ayaw pili'g pizza kay wala toy kwarta! 😂
                </div>
                
                <h1 class="romantic-title">Cold-Heart Detection</h1>
                <p class="bisaya-text">Pili-a ang tanan nga nagrepresentar sa gugma:</p>
                
                <div class="captcha-grid">
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'pizza')">🍕</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'ring')">💍</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'rose')">🌹</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'wrench')">🔧</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'heart')">❤️</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'chocolate')">🍫</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'letter')">💌</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'box')">📦</div>
                    <div class="captcha-item" onclick="selectCaptchaItem(this, 'kiss')">😘</div>
                </div>
                
                <div id="captcha-feedback" style="color: var(--soft-pink); margin: 1rem 0; min-height: 50px;">
                    <p><i class="fas fa-robot mr-2"></i> Select romantic items! (Maritess says: 💍, 🌹, ❤️, 💌, 😘)</p>
                </div>
                
                <button class="btn-valentine" onclick="verifyCaptcha()">
                    <i class="fas fa-check-circle mr-2"></i>Verify My Humanity
                </button>
            `);
            
            selectedCaptchaItems = [];
        }

        function selectCaptchaItem(element, type) {
            element.classList.toggle('selected');
            
            if (element.classList.contains('selected')) {
                selectedCaptchaItems.push(type);
            } else {
                const index = selectedCaptchaItems.indexOf(type);
                if (index > -1) selectedCaptchaItems.splice(index, 1);
            }
            
            const romanticItems = ['ring', 'rose', 'heart', 'chocolate', 'letter', 'kiss'];
            const selectedRomantic = selectedCaptchaItems.filter(item => romanticItems.includes(item)).length;
            
            document.getElementById('captcha-feedback').innerHTML = `
                <p><i class="fas fa-heart mr-2"></i> Selected: ${selectedCaptchaItems.length} items</p>
                <p style="font-size: 0.9rem; opacity: 0.8;">Romantic items: ${selectedRomantic}/6 needed</p>
            `;
        }

        function verifyCaptcha() {
            const romanticItems = ['ring', 'rose', 'heart', 'chocolate', 'letter', 'kiss'];
            const selectedRomantic = selectedCaptchaItems.filter(item => romanticItems.includes(item)).length;
            
            if (selectedRomantic >= 4 && !selectedCaptchaItems.includes('pizza') && !selectedCaptchaItems.includes('wrench') && !selectedCaptchaItems.includes('box')) {
                maritessSays("Ayos! Dili diay robot! Padayon ta! 😎");
                loveScore += 20;
                setTimeout(() => triggerBSOD(), 1000);
            } else {
                maritessSays("Hala! Basin robot gihapon ka! Pizza man imong gipili! 😂 Balik ta!");
                selectedCaptchaItems = [];
                setTimeout(() => startLoveCaptcha(), 1500);
            }
        }

        // 2. FAKE BSOD - Heart crashed due to kilig
        function triggerBSOD() {
            updateProgress(2);
            const bsod = document.getElementById('bsod-layer');
            bsod.style.display = 'block';
            
            let progress = 0;
            const messages = [
                "Collecting kilig data... 💕",
                "Analyzing heart patterns... 💓",
                "Detecting romantic signals... 🌹",
                "Checking compatibility... 💑",
                "Finalizing love algorithm... 💘"
            ];
            
            const interval = setInterval(() => {
                progress += 20;
                document.getElementById('bsod-progress').style.width = progress + '%';
                document.getElementById('bsod-status').textContent = 
                    messages[Math.floor(progress / 20) - 1] || "Ready to restart!";
                
                if (progress >= 100) {
                    clearInterval(interval);
                }
            }, 500);
        }

        function applyKissOfLife() {
            document.getElementById('bsod-layer').style.display = 'none';
            maritessSays("Ay salamat! Nakahigwaas! 😅 Sige, padayon ta!");
            setTimeout(() => startPasswordPhase(), 1000);
        }

        // 3. PASSWORD PHASE - Bisaya-encoded riddle (FIXED ALIGNMENT)
        function startPasswordPhase() {
            updateProgress(3);
            updateCard(`
                <div class="maritess-talk">
                    Oi, naay password! Sige, ako lang hatagan kog hint. Naa sa akong tinuohan... 😉
                </div>
                
                <h1 class="romantic-title">Security Check</h1>
                
                <div class="terminal-box">
                    <div class="terminal-line">> Heart System Recovery v2.0</div>
                    <div class="terminal-line">> Loading Maritess Protocol...</div>
                    <div class="terminal-line">> Security Question:</div>
                    <div class="terminal-line">> "Unsa ang tawag sa usa ka tawo nga</div>
                    <div class="terminal-line">> gihigugma nimo sa tibuok mong kinabuhi?"</div>
                    <div class="terminal-line"></div>
                    <div class="terminal-line">> Hint: "Ang tubag kay tulo ka letra"</div>
                    <div class="terminal-line">> (Answer is 3 letters, in Bisaya)</div>
                    <div class="terminal-line">> Password: <span id="password-display" style="color: #0f0;"></span><span class="terminal-cursor"></span></div>
                </div>
                
                <div class="bisaya-text" style="margin: 1rem 0;">
                    Type the 3-letter answer below:
                </div>
                
                <input type="text" id="password-input" maxlength="3" style="
                    width: 100%;
                    padding: 15px;
                    border-radius: 10px;
                    background: rgba(255,255,255,0.1);
                    border: 2px solid var(--primary-pink);
                    color: white;
                    font-size: 1.2rem;
                    text-align: center;
                    letter-spacing: 10px;
                    text-transform: uppercase;
                " oninput="updatePasswordDisplay(this.value)">
                
                <button class="btn-valentine" onclick="checkPassword()" style="margin-top: 1rem;">
                    <i class="fas fa-lock-open mr-2"></i>Submit Password
                </button>
                
                <div id="password-hint" style="color: rgba(255,255,255,0.5); font-size: 0.9rem; margin-top: 1rem;">
                    Hint: It's what I always call you ❤️
                </div>
            `);
        }

        function updatePasswordDisplay(value) {
            document.getElementById('password-display').textContent = value.toUpperCase();
        }

        function checkPassword() {
            const input = document.getElementById('password-input').value.toLowerCase();
            const correctAnswers = ['bub', 'gha', 'lab'];
            
            if (correctAnswers.includes(input) || input === 'you' || input === 'love') {
                maritessSays("Ay tama! Kadaghanan ba! 😍");
                loveScore += 15;
                setTimeout(() => startBatteryPhase(), 1000);
            } else {
                maritessSays("Sayop man! Balik pagtuon og Bisaya! 😂");
                document.getElementById('password-input').value = '';
                document.getElementById('password-display').textContent = '';
                document.getElementById('password-input').focus();
            }
        }

        // 4. BATTERY CHARGING - Pump love battery
        function startBatteryPhase() {
            updateProgress(4);
            pumpCount = 0;
            
            updateCard(`
                <div class="maritess-talk">
                    Hala! Lowbat ang kasing-kasing! I-pump bi aron mo-charge! 💪
                </div>
                
                <h1 class="romantic-title">Heart Battery</h1>
                <p class="bisaya-text">I-pump ang kasing-kasing hangtod 100%!</p>
                
                <div class="love-meter-container">
                    <div class="love-meter-fill" id="pump-meter"></div>
                </div>
                
                <div style="text-align: center; margin: 2rem 0;">
                    <button class="pump-btn" onclick="pumpBattery()" id="pump-button">
                        💖
                    </button>
                    <p id="pump-status" style="color: white; margin-top: 1rem;">Energy: 0% | Pump the heart!</p>
                </div>
                
                <div id="pump-messages" style="color: var(--soft-pink); margin-top: 1rem; min-height: 50px;">
                    <p><i class="fas fa-bolt mr-2"></i> Click the heart to charge!</p>
                </div>
            `);
            
            updatePumpDisplay();
        }

        function pumpBattery() {
            pumpCount += 10;
            if (pumpCount > 100) pumpCount = 100;
            
            const pumpBtn = document.getElementById('pump-button');
            pumpBtn.style.transform = 'scale(0.9)';
            setTimeout(() => {
                pumpBtn.style.transform = 'scale(1)';
            }, 100);
            
            updatePumpDisplay();
            
            for(let i = 0; i < 3; i++) {
                setTimeout(() => {
                    createSparkle(
                        Math.random() * window.innerWidth,
                        Math.random() * window.innerHeight
                    );
                }, i * 100);
            }
            
            if (pumpCount === 50) {
                setTimeout(() => triggerGlitch(), 500);
            }
            
            if (pumpCount === 90) {
                setTimeout(() => triggerSystemOverload(), 500);
            }
            
            if (pumpCount >= 100) {
                setTimeout(() => {
                    maritessSays("Grabi! Full charge na! Kaya na nato! 🚀");
                    setTimeout(() => startFinalProposal(), 1500);
                }, 800);
            }
        }

        function updatePumpDisplay() {
            document.getElementById('pump-meter').style.width = pumpCount + '%';
            document.getElementById('pump-status').textContent = `Energy: ${pumpCount}% | ${pumpCount < 50 ? 'Keep pumping!' : 'Almost there!'}`;
            
            const messages = [
                "Pag pump pa! 💪",
                "Kaya pa na! 🔥",
                "Grabi na ang kilig! 😍",
                "Hapit na! 🎯",
                "Full power na! ⚡"
            ];
            
            const msgIndex = Math.min(Math.floor(pumpCount / 20), 4);
            document.getElementById('pump-messages').innerHTML = `
                <p><i class="fas fa-heartbeat mr-2"></i> ${messages[msgIndex]}</p>
            `;
        }

        // 5. GLITCH OBSTACLE - System breaks, need rapid repair
        function triggerGlitch() {
            const content = document.getElementById('content-stage');
            content.classList.add('glitch');
            
            document.getElementById('glitch-sound').play();
            
            maritessSays("Hala! Na-glitch! Click repair dali! 🚨");
            
            const repairDiv = document.createElement('div');
            repairDiv.innerHTML = `
                <div class="overload-warning" style="margin-top: 1rem;">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    SYSTEM GLITCH DETECTED!
                </div>
                <button class="btn-valentine" onclick="repairGlitch()" id="repair-btn" style="margin-top: 1rem; background: linear-gradient(135deg, #00b09b, #96c93d); animation: pulse 0.5s infinite;">
                    <i class="fas fa-tools mr-2"></i>REPAIR HEART SYSTEM
                </button>
                <p id="repair-count" style="color: white; text-align: center; margin-top: 0.5rem;">
                    Clicks: 0/20
                </p>
            `;
            
            content.appendChild(repairDiv);
            
            repairClicks = 0;
        }

        function repairGlitch() {
            repairClicks++;
            document.getElementById('repair-count').textContent = `Clicks: ${repairClicks}/20`;
            
            const repairBtn = document.getElementById('repair-btn');
            repairBtn.style.transform = 'scale(0.95)';
            setTimeout(() => {
                repairBtn.style.transform = 'scale(1)';
            }, 50);
            
            createSparkle(
                repairBtn.offsetLeft + Math.random() * repairBtn.offsetWidth,
                repairBtn.offsetTop + Math.random() * repairBtn.offsetHeight
            );
            
            if (repairClicks >= 20) {
                const content = document.getElementById('content-stage');
                content.classList.remove('glitch');
                
                maritessSays("Ayos! Na-repair na! Padayon ta! 💪");
                loveScore += 10;
                
                document.querySelector('.overload-warning').remove();
                document.getElementById('repair-btn').remove();
                document.getElementById('repair-count').remove();
            }
        }

        // 6. FAKE ERROR - System overload when love too high
        function triggerSystemOverload() {
            const canvas = document.createElement('canvas');
            canvas.id = 'matrix-canvas';
            canvas.style.position = 'fixed';
            canvas.style.top = '0';
            canvas.style.left = '0';
            canvas.style.width = '100%';
            canvas.style.height = '100%';
            canvas.style.zIndex = '9998';
            canvas.style.pointerEvents = 'none';
            canvas.style.opacity = '0.7';
            document.body.appendChild(canvas);
            
            startMatrixRain(canvas);
            
            maritessSays("HALA! SYSTEM OVERLOAD! DAUGAN KO SA KILIG! 🚨🚨🚨");
            
            document.getElementById('error-sound').play();
            
            const overloadDiv = document.createElement('div');
            overloadDiv.innerHTML = `
                <div class="overload-warning" style="margin-top: 1rem; animation: flash 0.3s infinite;">
                    <i class="fas fa-radiation-alt mr-2"></i>
                    ❤️❤️❤️ KILIG OVERLOAD DETECTED! ❤️❤️❤️
                    <i class="fas fa-radiation-alt ml-2"></i>
                </div>
                <p style="color: white; text-align: center; margin-top: 0.5rem;">
                    Love level critical! Maritess.exe is overheating! 🔥
                </p>
            `;
            
            document.getElementById('content-stage').appendChild(overloadDiv);
            
            setTimeout(() => {
                canvas.remove();
                overloadDiv.remove();
                maritessSays("Whew! Na-control ra! Padayon ta! 😅");
            }, 3000);
        }

        function startMatrixRain(canvas) {
            const ctx = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            
            const letters = '01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
            const fontSize = 14;
            const columns = canvas.width / fontSize;
            const drops = [];
            
            for(let i = 0; i < columns; i++) {
                drops[i] = 1;
            }
            
            function draw() {
                ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                ctx.fillStyle = '#0F0';
                ctx.font = fontSize + 'px monospace';
                
                for(let i = 0; i < drops.length; i++) {
                    const text = letters[Math.floor(Math.random() * letters.length)];
                    ctx.fillText(text, i * fontSize, drops[i] * fontSize);
                    
                    if(drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                        drops[i] = 0;
                    }
                    drops[i]++;
                }
            }
            
            const interval = setInterval(draw, 33);
            setTimeout(() => clearInterval(interval), 3000);
        }

        // 7. FINAL PROPOSAL WITH ENHANCED DODGE
        function startFinalProposal() {
            updateProgress(5);
            
            updateCard(`
                <div class="maritess-talk">
                    Oi! Hapit na! Sure na jud ka? Wa na'y balikanay ha! 😏
                </div>
                
                <h1 class="romantic-title">Final Question</h1>
                <p class="bisaya-text">Kapoy na'g sige'g tago sa akong feelings...</p>
                
                <div class="hologram-frame">
                    <img src="https://images.unsplash.com/photo-1518895949257-7621c3c786d7?q=80&w=1000&auto=format&fit=crop" alt="Proposal">
                </div>
                
                <div style="background: rgba(255,255,255,0.1); padding: 1.5rem; border-radius: 20px; margin: 2rem 0;">
                    <p style="color: #ffd700; font-size: 1.8rem; font-weight: bold; margin-bottom: 0.5rem;">
                        Dear ${userName},
                    </p>
                    <p style="color: white; font-size: 1.2rem;">
                        Will you be my Valentine?
                    </p>
                </div>
                
                <div id="btn-area" style="position: relative; min-height: 200px;">
                    <button class="btn-valentine btn-heart" id="yes-btn" onclick="celebrateVictory()" 
                            style="font-size: 1.5rem; padding: 25px;">
                        <i class="fas fa-heart mr-3"></i> YES! KAAYO! <i class="fas fa-heart ml-3"></i>
                    </button>
                    
                    <button class="btn-valentine" id="no-btn" 
                            style="background: linear-gradient(135deg, #666, #333); margin-top: 1rem;"
                            onmouseover="dodgeNoButton(event)" 
                            onclick="dodgeNoButton(event)">
                        Dili (No)
                    </button>
                </div>
                
                <p class="english-text" style="margin-top: 1rem;">
                    (Maritess says: Choose wisely! 😉)
                </p>
            `);
            
            dodgeCount = 0;
            decoyButtons = [];
        }

        function dodgeNoButton(event) {
            const noBtn = document.getElementById('no-btn');
            const yesBtn = document.getElementById('yes-btn');
            const btnArea = document.getElementById('btn-area');
            
            dodgeCount++;
            
            const maxX = btnArea.offsetWidth - noBtn.offsetWidth;
            const maxY = btnArea.offsetHeight - noBtn.offsetHeight;
            const x = Math.max(0, Math.random() * maxX);
            const y = Math.max(0, Math.random() * maxY);
            
            noBtn.style.position = 'absolute';
            noBtn.style.left = x + 'px';
            noBtn.style.top = y + 'px';
            
            noBtn.innerHTML = bisayaPleas[Math.min(dodgeCount - 1, bisayaPleas.length - 1)];
            
            if (dodgeCount <= 5) {
                const decoyCount = Math.min(dodgeCount, 3);
                for (let i = 0; i < decoyCount; i++) {
                    createDecoyButton(btnArea);
                }
            }
            
            const currentSize = parseFloat(window.getComputedStyle(yesBtn).fontSize);
            const currentPadding = parseFloat(window.getComputedStyle(yesBtn).paddingTop);
            
            yesBtn.style.fontSize = (currentSize + 8) + 'px';
            yesBtn.style.padding = (currentPadding + 5) + 'px 30px';
            yesBtn.style.background = 'linear-gradient(135deg, #ff002b, #ff4d6d, #ff002b)';
            yesBtn.style.backgroundSize = '200% 100%';
            yesBtn.style.animation = 'heartbeat 0.5s infinite';
            
            if (dodgeCount >= 10) {
                setTimeout(() => {
                    maritessSays("Sige na oi! Gikapoy nako! Click YES na! 😤");
                    celebrateVictory();
                }, 500);
            }
            
            event.preventDefault();
            return false;
        }

        function createDecoyButton(container) {
            const decoy = document.createElement('button');
            decoy.className = 'btn-valentine decoy-btn';
            decoy.style.background = 'linear-gradient(135deg, #666, #333)';
            decoy.style.position = 'fixed';
            decoy.style.left = Math.random() * (window.innerWidth - 200) + 'px';
            decoy.style.top = Math.random() * (window.innerHeight - 100) + 'px';
            decoy.style.zIndex = '1000';
            decoy.innerHTML = bisayaPleas[Math.floor(Math.random() * bisayaPleas.length)];
            
            decoy.onmouseover = decoy.onclick = function(e) {
                this.style.left = Math.random() * (window.innerWidth - 200) + 'px';
                this.style.top = Math.random() * (window.innerHeight - 100) + 'px';
                this.innerHTML = bisayaPleas[Math.floor(Math.random() * bisayaPleas.length)];
                e.preventDefault();
                return false;
            };
            
            document.body.appendChild(decoy);
            decoyButtons.push(decoy);
        }

        // 8. VICTORY CELEBRATION WITH FIXED CONFETTI
        function celebrateVictory() {
            updateProgress(6);
            
            decoyButtons.forEach(btn => btn.remove());
            decoyButtons = [];
            
            document.getElementById('romantic-music').play();
            
            updateCard(`
                <div class="maritess-talk">
                    AY GANER! KITA NA JUD! 😍😍😍 Chika ko ani sa tanan nako mga amiga!
                </div>
                
                <h1 class="romantic-title glitch" data-text="CONGRATULATIONS!">CONGRATULATIONS!</h1>
                
                <div class="hologram-frame">
                    <img src="https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExM2Zic3A5Z3JicGZqbm9qaHpxeXVmZ3Y0eHh4eHh4eHh4eHh4eHh4JmVwPXYxX2ludGVybnFsX2dpZl9ieV9pZCZjdD1n/KztT2c4u8mYYUiCiK4/giphy.gif" alt="Celebration">
                </div>
                
                <div style="background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 77, 109, 0.2)); 
                         padding: 2rem; border-radius: 25px; margin: 2rem 0; border: 2px solid gold;">
                    <p style="color: white; font-size: 1.5rem; margin-bottom: 1rem;">
                        <i class="fas fa-trophy mr-2" style="color: gold;"></i>
                        LOVE QUEST COMPLETED!
                    </p>
                    <p style="color: white; font-size: 1.2rem;">
                        <i class="fas fa-heart mr-2" style="color: #ff4d6d;"></i>
                        Final Love Score: <strong style="color: #ff4d6d;">${loveScore}/100</strong>
                    </p>
                    <p style="color: white; font-size: 1.2rem; margin-top: 0.5rem;">
                        <i class="fas fa-calendar-heart mr-2" style="color: #c770ff;"></i>
                        Official Valentine Status: <strong style="color: #c770ff;">CONFIRMED!</strong>
                    </p>
                </div>
                
                <div class="maritess-talk">
                    Salamat kaayo, ${userName}! Gipangandoy na nako ni nga adlaw! ❤️
                    Kita na lang sa atong date! Don't be late ha! 😘
                </div>
                
                <button class="btn-valentine btn-heart" onclick="openFunMenu()" style="margin-top: 1rem;">
                    <i class="fas fa-gamepad mr-2"></i> Play More Fun Games
                </button>
                
                <button class="btn-valentine" onclick="location.reload()" style="margin-top: 1rem;">
                    <i class="fas fa-redo mr-2"></i> Play Again with Someone Else!
                </button>
                
                <div style="color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 2rem;">
                    #SanaAll #ValentineKita #MaritessApproved
                </div>
            `);
            
            startConfetti();
        }

        // 9. FUN FEATURES MENU
        function openFunMenu() {
            updateCard(`
                <h1 class="romantic-title">Fun Games Menu 🎮</h1>
                <p class="bisaya-text">Choose extra fun activities!</p>
                
                <div class="fun-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin: 2rem 0;">
                    <button class="btn-valentine" onclick="generateLoveSong()">🎵 Love Song</button>
                    <button class="btn-valentine" onclick="openPhotoBooth()">📸 Photo Booth</button>
                    <button class="btn-valentine" onclick="startMemoryGame()">🧩 Memory Game</button>
                    <button class="btn-valentine" onclick="tellFortune()">🔮 Fortune</button>
                    <button class="btn-valentine" onclick="loveMadLibs()">📖 Mad Libs</button>
                    <button class="btn-valentine" onclick="createEmojiArt()">🎨 Emoji Art</button>
                    <button class="btn-valentine" onclick="startLoveQuiz()">🧠 Trivia</button>
                    <button class="btn-valentine" onclick="rollLoveDice()">🎲 Dice Game</button>
                    <button class="btn-valentine" onclick="compatibilityTest()">🌟 Compatibility</button>
                    <button class="btn-valentine" onclick="mysteryGiftBox()">🎁 Mystery Gift</button>
                    <button class="btn-valentine" onclick="showLoveStats()">📊 Stats</button>
                    <button class="btn-valentine" onclick="startInteractiveJourney()">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </button>
                </div>
            `);
        }

        // 10. PERSONALIZED LOVE SONG GENERATOR
        function generateLoveSong() {
            const songTemplates = [
                `(To the tune of "Love Story")\nRoses are red, my heart is blue,\nBut when I'm with ${userName}, everything feels new!\nYou're the reason my skies are blue,\nEvery day feels fresh and new!`,
                `🎶 ${userName}, oh ${userName},\nYou're sweeter than honey, crazier than a bunny!\nWhen I see you smile, my heart goes funny,\nYou're worth more than any money!`,
                `Our love story, chapter by chapter,\nWith ${userName}, we'll live happily ever after!\nThrough stormy weather and sunny laughter,\nYou're what I'm forever after!`
            ];
            
            const song = songTemplates[Math.floor(Math.random() * songTemplates.length)];
            
            updateCard(`
                <h1 class="romantic-title">Your Love Song 🎵</h1>
                <p class="bisaya-text">Maritess wrote this just for you!</p>
                
                <div class="love-letter" style="margin: 2rem 0;">
                    <div class="love-letter-content" style="text-align: center; white-space: pre-line;">
                        ${song}
                    </div>
                </div>
                
                <button class="btn-valentine" onclick="shareSong('${song.replace(/\n/g, '\\n')}')">
                    <i class="fas fa-share-alt mr-2"></i> Share This Song
                </button>
                
                <button class="btn-valentine" onclick="generateLoveSong()" style="margin-top: 1rem;">
                    <i class="fas fa-redo mr-2"></i> Generate Another Song
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        // 11. VIRTUAL PHOTO BOOTH WITH CAMERA
        async function openPhotoBooth() {
            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({ 
                    video: { 
                        facingMode: 'user',
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    } 
                });
                
                updateCard(`
                    <h1 class="romantic-title">Our Photo Booth 📸</h1>
                    <p class="bisaya-text">Smile for our Valentine's picture!</p>
                    
                    <div class="hologram-frame">
                        <video id="photo-booth-video" autoplay playsinline></video>
                        <canvas id="photo-booth-canvas" style="display: none;"></canvas>
                    </div>
                    
                    <div class="photo-booth-controls">
                        <button class="photo-booth-btn" onclick="takePhoto()">
                            <i class="fas fa-camera mr-2"></i> Take Photo
                        </button>
                        <button class="photo-booth-btn" onclick="applyFilter('heart')">
                            <i class="fas fa-heart mr-2"></i> Hearts
                        </button>
                        <button class="photo-booth-btn" onclick="applyFilter('sparkle')">
                            <i class="fas fa-sparkles mr-2"></i> Sparkles
                        </button>
                        <button class="photo-booth-btn" onclick="applyFilter('rainbow')">
                            <i class="fas fa-rainbow mr-2"></i> Rainbow
                        </button>
                        <button class="photo-booth-btn" onclick="savePhoto()" style="background: var(--primary-pink);">
                            <i class="fas fa-save mr-2"></i> Save Photo
                        </button>
                    </div>
                    
                    <div id="photo-result" style="display: none; margin-top: 1rem;">
                        <img id="captured-photo" style="width: 100%; border-radius: 15px; margin-bottom: 1rem;">
                        <p style="color: white; text-align: center;">Your photo is ready!</p>
                    </div>
                    
                    <button class="btn-valentine" onclick="closeCamera()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                        <i class="fas fa-times mr-2"></i> Close Camera
                    </button>
                    
                    <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem;">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                    </button>
                `);
                
                const video = document.getElementById('photo-booth-video');
                video.srcObject = cameraStream;
                
            } catch (error) {
                maritessSays("Hala! Dili ma-access ang camera! Maybe try different browser or check permissions? 😅");
                updateCard(`
                    <h1 class="romantic-title">Photo Booth 📸</h1>
                    <p class="bisaya-text">Oops! Camera access failed!</p>
                    
                    <div class="hologram-frame" style="display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                        📷❌
                    </div>
                    
                    <div class="maritess-talk">
                        Hala! Dili ma-access ang camera! Basin need nimo i-allow ang permissions. Or basin gamit ka'g phone? Try sa Chrome browser!
                    </div>
                    
                    <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem;">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                    </button>
                `);
            }
        }

        function takePhoto() {
            const video = document.getElementById('photo-booth-video');
            const canvas = document.getElementById('photo-booth-canvas');
            const resultDiv = document.getElementById('photo-result');
            const capturedImg = document.getElementById('captured-photo');
            
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            capturedImg.src = canvas.toDataURL('image/png');
            resultDiv.style.display = 'block';
            
            createSparkle(window.innerWidth/2, window.innerHeight/2);
            showNotification("📸 Photo captured! Looking good!");
        }

        function applyFilter(filterType) {
            const canvas = document.getElementById('photo-booth-canvas');
            const ctx = canvas.getContext('2d');
            const capturedImg = document.getElementById('captured-photo');
            
            if (capturedImg.src) {
                const img = new Image();
                img.onload = function() {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);
                    
                    switch(filterType) {
                        case 'heart':
                            ctx.fillStyle = 'rgba(255, 77, 109, 0.3)';
                            for(let i = 0; i < 50; i++) {
                                ctx.font = `${Math.random() * 30 + 20}px Arial`;
                                ctx.fillText('❤️', 
                                    Math.random() * canvas.width, 
                                    Math.random() * canvas.height
                                );
                            }
                            break;
                        case 'sparkle':
                            ctx.fillStyle = 'rgba(255, 255, 255, 0.7)';
                            for(let i = 0; i < 100; i++) {
                                ctx.beginPath();
                                ctx.arc(
                                    Math.random() * canvas.width,
                                    Math.random() * canvas.height,
                                    Math.random() * 5 + 1,
                                    0, Math.PI * 2
                                );
                                ctx.fill();
                            }
                            break;
                        case 'rainbow':
                            const gradient = ctx.createLinearGradient(0, 0, canvas.width, 0);
                            gradient.addColorStop(0, 'red');
                            gradient.addColorStop(0.2, 'orange');
                            gradient.addColorStop(0.4, 'yellow');
                            gradient.addColorStop(0.6, 'green');
                            gradient.addColorStop(0.8, 'blue');
                            gradient.addColorStop(1, 'purple');
                            ctx.globalCompositeOperation = 'overlay';
                            ctx.fillStyle = gradient;
                            ctx.fillRect(0, 0, canvas.width, canvas.height);
                            ctx.globalCompositeOperation = 'source-over';
                            break;
                    }
                    
                    capturedImg.src = canvas.toDataURL('image/png');
                    showNotification(`✨ ${filterType} filter applied!`);
                };
                img.src = capturedImg.src;
            }
        }

        function savePhoto() {
            const canvas = document.getElementById('photo-booth-canvas');
            const link = document.createElement('a');
            link.download = `valentine-photo-${userName}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
            showNotification("💾 Photo saved! Check your downloads!");
        }

        function closeCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            openFunMenu();
        }

        // 12. MEMORY MATCH GAME
        function startMemoryGame() {
            const cards = ['❤️', '💖', '💍', '🌹', '😘', '✨', '🎁', '💌'];
            const shuffled = [...cards, ...cards].sort(() => Math.random() - 0.5);
            memoryCards = shuffled;
            memoryMatches = 0;
            memoryFlippedCards = [];
            
            updateCard(`
                <h1 class="romantic-title">Memory Match Game 🧩</h1>
                <p class="bisaya-text">Match all the love cards!</p>
                
                <div class="memory-grid" id="memory-grid">
                    ${shuffled.map((emoji, index) => `
                        <div class="memory-card" onclick="flipMemoryCard(${index})" data-index="${index}" data-emoji="${emoji}" style="background: var(--primary-pink);">
                            ?
                        </div>
                    `).join('')}
                </div>
                
                <div style="color: white; margin-top: 1rem; text-align: center;">
                    <p id="memory-score">Matches: 0/8 | Moves: 0</p>
                </div>
                
                <button class="btn-valentine" onclick="startMemoryGame()" style="margin-top: 1rem;">
                    <i class="fas fa-redo mr-2"></i> Restart Game
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        let memoryMoves = 0;
        function flipMemoryCard(index) {
            const card = document.querySelector(`[data-index="${index}"]`);
            
            if (card.textContent !== '?' || memoryFlippedCards.length >= 2) return;
            
            card.textContent = memoryCards[index];
            card.style.background = 'var(--gold-love)';
            memoryFlippedCards.push({ index, emoji: memoryCards[index] });
            
            if (memoryFlippedCards.length === 2) {
                memoryMoves++;
                document.getElementById('memory-score').textContent = `Matches: ${memoryMatches}/8 | Moves: ${memoryMoves}`;
                
                const [card1, card2] = memoryFlippedCards;
                if (card1.emoji === card2.emoji) {
                    memoryMatches++;
                    document.querySelector(`[data-index="${card1.index}"]`).style.background = '#4CAF50';
                    document.querySelector(`[data-index="${card2.index}"]`).style.background = '#4CAF50';
                    createSparkle(
                        document.querySelector(`[data-index="${card1.index}"]`).offsetLeft,
                        document.querySelector(`[data-index="${card1.index}"]`).offsetTop
                    );
                    
                    if (memoryMatches === 8) {
                        setTimeout(() => {
                            maritessSays("Grabi! Perfect memory! Genius ka! 🧠");
                            showNotification("🎉 Perfect! All matches found!");
                        }, 500);
                    }
                    memoryFlippedCards = [];
                } else {
                    setTimeout(() => {
                        document.querySelector(`[data-index="${card1.index}"]`).textContent = '?';
                        document.querySelector(`[data-index="${card2.index}"]`).textContent = '?';
                        document.querySelector(`[data-index="${card1.index}"]`).style.background = 'var(--primary-pink)';
                        document.querySelector(`[data-index="${card2.index}"]`).style.background = 'var(--primary-pink)';
                        memoryFlippedCards = [];
                    }, 1000);
                }
            }
        }

        // 13. LOVE FORTUNE TELLER
        function tellFortune() {
            const fortunes = [
                `Maritess sees... A romantic dinner in your future! 🍽️`,
                `The stars say... ${userName} will surprise you with flowers tomorrow! 🌟`,
                `Love crystal ball shows... You two will travel together within a year! ✈️`,
                `Tea leaves reveal... A big romantic gesture is coming your way! 💝`,
                `Magic 8-ball says... Definitely yes to all your love questions! 🔮`,
                `Maritess's gut feeling... Someone's secretly in love with you! 😉`,
                `Love horoscope... This week will bring unexpected romance! 💫`
            ];
            
            const fortune = fortunes[Math.floor(Math.random() * fortunes.length)];
            
            updateCard(`
                <h1 class="romantic-title">Maritess Fortune Telling 🔮</h1>
                <p class="bisaya-text">Let me read your love future...</p>
                
                <div style="background: rgba(0,0,0,0.5); padding: 2rem; border-radius: 20px; margin: 2rem 0; border: 3px solid purple; position: relative;">
                    <div style="font-size: 8rem; margin-bottom: 1rem; text-align: center;">🔮</div>
                    <p style="color: white; font-size: 1.3rem; font-family: 'Courgette', cursive; text-align: center;">
                        "${fortune}"
                    </p>
                    <div style="position: absolute; top: 10px; left: 10px; color: gold; font-size: 2rem;">✨</div>
                    <div style="position: absolute; bottom: 10px; right: 10px; color: gold; font-size: 2rem;">✨</div>
                </div>
                
                <button class="btn-valentine" onclick="tellFortune()">
                    <i class="fas fa-redo mr-2"></i> Get Another Fortune
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        // 14. LOVE STORY MAD LIBS
        function loveMadLibs() {
            const stories = [
                `Once upon a time, ${userName} and I went to the ${prompt('Place (e.g., beach, moon):') || 'beach'}. We ate ${prompt('Food (e.g., pizza, adobo):') || 'chocolate'} and talked about ${prompt('Topic (e.g., dreams, future):') || 'the future'}. It was the most ${prompt('Adjective (e.g., romantic, funny):') || 'romantic'} date ever!`,
                `Our love is like ${prompt('Noun (e.g., sunshine, coffee):') || 'sunshine'} - always ${prompt('Adjective (e.g., warm, strong):') || 'warm'}! When we ${prompt('Verb (e.g., dance, laugh):') || 'dance'} together, time ${prompt('Verb (e.g., flies, stops):') || 'flies'} so fast!`,
                `Maritess predicts: Tomorrow, ${userName} will give you ${prompt('Gift (e.g., flowers, hug):') || 'flowers'} and say "${prompt('Romantic phrase (e.g., I love you):') || 'You are my everything'}"!`
            ];
            
            const story = stories[Math.floor(Math.random() * stories.length)];
            
            updateCard(`
                <h1 class="romantic-title">Our Love Story Mad Libs 📖</h1>
                <p class="bisaya-text">Maritess writes your love story!</p>
                
                <div class="love-letter">
                    <div class="love-letter-content">
                        ${story}
                    </div>
                </div>
                
                <button class="btn-valentine btn-heart" onclick="shareStory('${story.replace(/'/g, "\\'").replace(/\n/g, '\\n')}')">
                    <i class="fas fa-share mr-2"></i> Share Our Story
                </button>
                
                <button class="btn-valentine" onclick="loveMadLibs()" style="margin-top: 1rem;">
                    <i class="fas fa-redo mr-2"></i> Create Another Story
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        // 15. LOVE EMOJI ART CREATOR
        function createEmojiArt() {
            updateCard(`
                <h1 class="romantic-title">Create Emoji Art 🎨</h1>
                <p class="bisaya-text">Type your love message using emojis!</p>
                
                <div id="emoji-canvas" class="emoji-art-canvas" contenteditable="true" placeholder="Click here and start typing...">
                    ❤️ ${userName} + Me 💖
                    ✨ Forever Together ✨
                    💍 Future Plans 💍
                </div>
                
                <div class="emoji-palette">
                    ${['❤️', '💖', '💘', '💕', '💞', '💓', '💗', '💝', '💟', '😘', '🥰', '😍', '🤗', '🌹', '💐', '🌸', '💍', '🎁', '🎉', '✨', '🌟', '💫', '☀️', '🌈'].map(emoji => 
                        `<span style="font-size: 1.5rem; cursor: pointer; padding: 5px;" onclick="addEmojiToArt('${emoji}')">${emoji}</span>`
                    ).join('')}
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 1rem;">
                    <button class="btn-valentine" onclick="saveEmojiArt()" style="flex: 1;">
                        <i class="fas fa-save mr-2"></i> Save Artwork
                    </button>
                    <button class="btn-valentine" onclick="clearEmojiArt()" style="flex: 1; background: linear-gradient(135deg, #666, #333);">
                        <i class="fas fa-trash mr-2"></i> Clear
                    </button>
                </div>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem;">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        function addEmojiToArt(emoji) {
            const canvas = document.getElementById('emoji-canvas');
            canvas.focus();
            document.execCommand('insertText', false, emoji);
        }

        function saveEmojiArt() {
            const canvas = document.getElementById('emoji-canvas');
            const art = canvas.innerHTML;
            
            const link = document.createElement('a');
            link.download = `emoji-art-${userName}.txt`;
            link.href = 'data:text/plain;charset=utf-8,' + encodeURIComponent(art);
            link.click();
            
            showNotification("💾 Emoji art saved! Check your downloads!");
        }

        function clearEmojiArt() {
            const canvas = document.getElementById('emoji-canvas');
            canvas.innerHTML = '';
        }

        // 16. LOVE TRIVIA QUIZ
        function startLoveQuiz() {
            const questions = [
                {
                    q: "What's the best Valentine's gift?",
                    a: ["💍 Ring", "🌹 Flowers", "🍫 Chocolate", "📝 Love Letter"],
                    correct: 3
                },
                {
                    q: "Where should we go for our first date?",
                    a: ["🏖️ Beach", "🍽️ Restaurant", "🎡 Amusement Park", "🎬 Movie"],
                    correct: 3
                },
                {
                    q: "What's the secret to lasting love?",
                    a: ["😂 Laughter", "🤝 Trust", "💬 Communication", "❤️ All of the above"],
                    correct: 3
                }
            ];
            
            let currentQuestion = 0;
            let score = 0;
            
            function showQuestion() {
                const q = questions[currentQuestion];
                updateCard(`
                    <h1 class="romantic-title">Love Trivia Quiz</h1>
                    <p class="bisaya-text">Question ${currentQuestion + 1}/3</p>
                    
                    <div style="background: rgba(255,255,255,0.1); padding: 2rem; border-radius: 20px; margin: 2rem 0;">
                        <p style="color: white; font-size: 1.3rem; margin-bottom: 1.5rem;">${q.q}</p>
                        
                        <div class="quiz-options" style="display: flex; flex-direction: column; gap: 10px;">
                            ${q.a.map((option, index) => `
                                <button class="btn-valentine" onclick="checkQuizAnswer(${index})" style="text-align: left;">
                                    ${option}
                                </button>
                            `).join('')}
                        </div>
                    </div>
                    
                    <p style="color: white; text-align: center;">Score: ${score}</p>
                `);
            }
            
            window.checkQuizAnswer = function(answerIndex) {
                const q = questions[currentQuestion];
                const isCorrect = answerIndex === q.correct;
                
                if (isCorrect) {
                    score += 100;
                    showNotification("✅ Correct! +100 points!");
                } else {
                    showNotification("❌ Wrong! But no worries, love has no wrong answers!");
                }
                
                currentQuestion++;
                if (currentQuestion < questions.length) {
                    setTimeout(showQuestion, 1000);
                } else {
                    showQuizResults();
                }
            };
            
            function showQuizResults() {
                updateCard(`
                    <h1 class="romantic-title">Quiz Results 🏆</h1>
                    
                    <div style="text-align: center; margin: 2rem 0;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">
                            ${score >= 200 ? "🥇" : score >= 100 ? "🥈" : "🥉"}
                        </div>
                        <p style="color: white; font-size: 1.5rem; margin-bottom: 1rem;">
                            Final Score: ${score}/300
                        </p>
                        <p style="color: var(--soft-pink);">
                            ${score >= 250 ? "Perfect! You're a love expert! 💖" : 
                              score >= 150 ? "Great job! You know your romance! 😊" : 
                              "Good try! Love is about learning! 🌟"}
                        </p>
                    </div>
                    
                    <button class="btn-valentine" onclick="startLoveQuiz()">
                        <i class="fas fa-redo mr-2"></i> Play Again
                    </button>
                    
                    <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                    </button>
                `);
            }
            
            showQuestion();
        }

        // 17. LOVE DICE GAME
        function rollLoveDice() {
            const outcomes = [
                `🎲 Result: Give ${userName} a compliment!`,
                `🎲 Result: Send a love emoji to ${userName}!`,
                `🎲 Result: Plan a virtual date with ${userName}!`,
                `🎲 Result: Write a poem for ${userName}!`,
                `🎲 Result: Share a love song with ${userName}!`,
                `🎲 Result: Maritess says: Give ${userName} a virtual hug!`
            ];
            
            updateCard(`
                <h1 class="romantic-title">Love Dice Roll 🎲</h1>
                <p class="bisaya-text">Roll the dice for love challenges!</p>
                
                <div id="dice" style="width: 100px; height: 100px; margin: 2rem auto; font-size: 4rem; display: flex; align-items: center; justify-content: center;">
                    🎲
                </div>
                
                <button class="btn-valentine btn-heart" onclick="showDiceResult()">
                    <i class="fas fa-dice mr-2"></i> Roll Love Dice
                </button>
                
                <div id="dice-result" style="margin-top: 2rem; padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 15px; display: none;">
                    <p id="result-text" style="color: white; font-size: 1.2rem; text-align: center;"></p>
                </div>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        function showDiceResult() {
            const dice = document.getElementById('dice');
            const resultDiv = document.getElementById('dice-result');
            const resultText = document.getElementById('result-text');
            
            dice.style.animation = 'diceRoll 1s';
            
            setTimeout(() => {
                dice.style.animation = '';
                const outcomes = [
                    `🎲 Result: Give ${userName} a compliment!`,
                    `🎲 Result: Send a love emoji to ${userName}!`,
                    `🎲 Result: Plan a virtual date with ${userName}!`,
                    `🎲 Result: Write a poem for ${userName}!`,
                    `🎲 Result: Share a love song with ${userName}!`,
                    `🎲 Result: Maritess says: Give ${userName} a virtual hug!`
                ];
                const result = outcomes[Math.floor(Math.random() * outcomes.length)];
                resultText.textContent = result;
                resultDiv.style.display = 'block';
                showNotification(result);
            }, 1000);
        }

        // 18. LOVE COMPATIBILITY TEST
        function compatibilityTest() {
            const questions = [
                "Do you believe in love at first sight?",
                "Is cuddling important to you?",
                "Do you like surprise dates?",
                "Are you romantic?",
                "Do you believe in soulmates?"
            ];
            
            let answers = [];
            let currentQ = 0;
            
            function askQuestion() {
                updateCard(`
                    <h1 class="romantic-title">Compatibility Test</h1>
                    <p class="bisaya-text">Question ${currentQ + 1}/5</p>
                    
                    <div style="background: rgba(255,255,255,0.1); padding: 2rem; border-radius: 20px; margin: 2rem 0;">
                        <p style="color: white; font-size: 1.3rem; margin-bottom: 1.5rem;">${questions[currentQ]}</p>
                        
                        <div style="display: flex; gap: 10px; justify-content: center;">
                            <button class="btn-valentine" onclick="answerCompatibilityQuestion(true)" style="flex: 1;">
                                👍 Yes
                            </button>
                            <button class="btn-valentine" onclick="answerCompatibilityQuestion(false)" style="flex: 1; background: linear-gradient(135deg, #666, #333);">
                                👎 No
                            </button>
                        </div>
                    </div>
                `);
            }
            
            window.answerCompatibilityQuestion = function(answer) {
                answers.push(answer);
                currentQ++;
                
                if (currentQ < questions.length) {
                    askQuestion();
                } else {
                    calculateCompatibility();
                }
            };
            
            function calculateCompatibility() {
                const yesCount = answers.filter(a => a).length;
                const percentage = (yesCount / questions.length) * 100;
                const compatibility = Math.min(100, 50 + percentage * 0.5);
                
                updateCard(`
                    <h1 class="romantic-title">Compatibility Results</h1>
                    
                    <div style="text-align: center; margin: 2rem 0;">
                        <div class="compatibility-circle" style="background: conic-gradient(var(--primary-pink) 0% ${compatibility}%, rgba(255,255,255,0.1) ${compatibility}% 100%);">
                            <div style="width: 150px; height: 150px; background: #000; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <span style="color: white; font-size: 2.5rem; font-weight: bold;">${Math.round(compatibility)}%</span>
                            </div>
                        </div>
                    </div>
                    
                    <p style="color: white; text-align: center; font-size: 1.2rem; margin-bottom: 1rem;">
                        ${compatibility > 80 ? "🔥 PERFECT MATCH! SOULMATES! 💖" : 
                          compatibility > 60 ? "💖 Great Compatibility! Strong potential!" : 
                          "✨ Good Potential! Room to grow!"}
                    </p>
                    
                    <div class="maritess-talk">
                        ${compatibility > 80 ? "Ay GANER! Perfect match jud! Sana all! 😍" :
                          compatibility > 60 ? "Not bad! Daghan pa chance mag improve! 😊" :
                          "Hmm... basin need pa mag practice? Char! 😂"}
                    </div>
                    
                    <button class="btn-valentine" onclick="compatibilityTest()" style="margin-top: 1rem;">
                        <i class="fas fa-redo mr-2"></i> Test Again
                    </button>
                    
                    <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                    </button>
                `);
            }
            
            askQuestion();
        }

        // 19. MYSTERY GIFT BOX
        function mysteryGiftBox() {
            const gifts = [
                "🎁 You won a virtual hug! *hug*",
                "🎁 You found love coupons! Redeemable for cuddles!",
                "🎁 Secret message: Maritess loves you! 😘",
                "🎁 You discovered hidden romantic powers! ✨",
                "🎁 Virtual flowers for you! 🌹🌹🌹",
                "🎁 Love potion unlocked! Drink for extra kilig! 🧪",
                "🎁 Eternal love warranty! Valid forever! ♾️",
                "🎁 Unlimited kisses pass! 💋💋💋"
            ];
            
            updateCard(`
                <h1 class="romantic-title">Mystery Gift Box 🎁</h1>
                <p class="bisaya-text">Click to reveal your love gift!</p>
                
                <div id="gift-box" style="width: 200px; height: 200px; margin: 2rem auto; background: linear-gradient(135deg, gold, orange); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 4rem; cursor: pointer; animation: bounce 1s infinite;" onclick="openGift()">
                    🎁
                </div>
                
                <div id="gift-result" style="margin-top: 2rem; padding: 1rem; background: rgba(255,255,255,0.1); border-radius: 15px; display: none;">
                    <p id="gift-text" style="color: white; font-size: 1.2rem; text-align: center;"></p>
                </div>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
            
            window.openGift = function() {
                const gift = gifts[Math.floor(Math.random() * gifts.length)];
                document.getElementById('gift-text').textContent = gift;
                document.getElementById('gift-result').style.display = 'block';
                document.getElementById('gift-box').innerHTML = '✨';
                document.getElementById('gift-box').style.animation = 'none';
                document.getElementById('gift-box').style.background = 'linear-gradient(135deg, var(--primary-pink), var(--passion-purple))';
                showNotification(gift);
            };
        }

        // 20. LOVE STATISTICS DASHBOARD
        function showLoveStats() {
            const stats = {
                timesHeartPumped: pumpCount,
                dodgesAttempted: dodgeCount,
                loveScore: loveScore,
                maritessMentions: Math.floor(Math.random() * 50) + 10,
                virtualKisses: Math.floor(Math.random() * 100),
                kiligMoments: Math.floor(Math.random() * 1000),
                photosTaken: cameraStream ? 1 : 0,
                gamesPlayed: Math.floor(Math.random() * 10)
            };
            
            updateCard(`
                <h1 class="romantic-title">Love Statistics 📊</h1>
                <p class="bisaya-text">Your journey in numbers!</p>
                
                <div style="background: rgba(255,255,255,0.1); padding: 2rem; border-radius: 20px; margin: 2rem 0;">
                    ${Object.entries(stats).map(([key, value]) => `
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <span style="color: var(--soft-pink); text-transform: capitalize;">${key.replace(/([A-Z])/g, ' $1')}:</span>
                            <span style="color: white; font-weight: bold;">${value}</span>
                        </div>
                    `).join('')}
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button class="btn-valentine" onclick="shareStats()" style="flex: 1;">
                        <i class="fas fa-share-alt mr-2"></i> Share Stats
                    </button>
                    <button class="btn-valentine" onclick="exportStats()" style="flex: 1;">
                        <i class="fas fa-download mr-2"></i> Export
                    </button>
                </div>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="margin-top: 1rem; background: linear-gradient(135deg, #666, #333);">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Menu
                </button>
            `);
        }

        // Helper Functions
        function createSparkle(x, y) {
            const sparkle = document.createElement('div');
            sparkle.style.position = 'fixed';
            sparkle.style.left = x + 'px';
            sparkle.style.top = y + 'px';
            sparkle.style.width = '10px';
            sparkle.style.height = '10px';
            sparkle.style.background = 'white';
            sparkle.style.borderRadius = '50%';
            sparkle.style.pointerEvents = 'none';
            sparkle.style.zIndex = '900'; // Lower than container but visible
            sparkle.style.opacity = '0';
            
            document.body.appendChild(sparkle);
            
            sparkle.animate([
                { transform: 'scale(0) rotate(0deg)', opacity: 1 },
                { transform: 'scale(1) rotate(180deg)', opacity: 0 }
            ], {
                duration: 600,
                easing: 'ease-out'
            }).onfinish = () => sparkle.remove();
        }

        // FIXED CONFETTI FUNCTION - Won't overlap container
        function startConfetti() {
            const emojis = ['❤️', '💖', '💍', '✨', '🎁', '🌹', '🥂'];
            setInterval(() => {
                for (let i = 0; i < 3; i++) {
                    const confetti = document.createElement('div');
                    confetti.classList.add('confetti');
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.top = '-20px';
                    confetti.style.fontSize = (Math.random() * 20 + 15) + 'px';
                    confetti.style.zIndex = '1'; // Behind container
                    confetti.style.pointerEvents = 'none';
                    confetti.innerText = emojis[Math.floor(Math.random() * emojis.length)];
                    
                    document.body.appendChild(confetti);
                    
                    confetti.animate([
                        { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                        { transform: `translateY(110vh) rotate(${Math.random()*720}deg)`, opacity: 0 }
                    ], {
                        duration: Math.random() * 3000 + 2000,
                        easing: 'linear'
                    }).onfinish = () => confetti.remove();
                }
            }, 100);
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.background = 'rgba(0,0,0,0.8)';
            notification.style.color = 'white';
            notification.style.padding = '15px 20px';
            notification.style.borderRadius = '15px';
            notification.style.borderLeft = '5px solid #ff4d6d';
            notification.style.zIndex = '99999';
            notification.style.maxWidth = '300px';
            notification.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
            notification.style.backdropFilter = 'blur(10px)';
            notification.innerHTML = `<i class="fas fa-heart mr-2" style="color: #ff4d6d;"></i> ${message}`;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100px)';
                notification.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    notification.remove();
                }, 500);
            }, 3000);
        }

        function shareSong(song) {
            const shareText = `Maritess wrote this love song for me and ${userName}:\n\n${song}\n\n#ValentineLoveQuest`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Our Love Song',
                    text: shareText,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(shareText);
                showNotification("📋 Love song copied to clipboard!");
            }
        }

        function shareStory(story) {
            const shareText = `Our Love Story by Maritess:\n\n${story}\n\n#ValentineLoveQuest`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Our Love Story',
                    text: shareText,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(shareText);
                showNotification("📋 Love story copied to clipboard!");
            }
        }

        function shareStats() {
            const shareText = `My Valentine Love Quest Stats:\n\nLove Score: ${loveScore}/100\nGames Played: Multiple!\nStatus: Maritess Approved! ❤️\n\n#ValentineLoveQuest`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'My Love Quest Stats',
                    text: shareText,
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(shareText);
                showNotification("📋 Stats copied to clipboard!");
            }
        }

        function exportStats() {
            const stats = {
                userName: userName,
                loveScore: loveScore,
                date: new Date().toLocaleDateString(),
                achievements: [
                    "Completed Love Quest",
                    "Maritess Approved",
                    "Valentine Confirmed"
                ]
            };
            
            const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(stats, null, 2));
            const link = document.createElement('a');
            link.download = `valentine-stats-${userName}.json`;
            link.href = dataStr;
            link.click();
            showNotification("💾 Stats exported as JSON file!");
        }

        // Main journey start
        function startInteractiveJourney() {
            currentStep = 1;
            updateCard(`
                <div class="progress-indicator" id="progress-indicator">
                    <div class="progress-step active"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                    <div class="progress-step"></div>
                </div>
                
                <div class="hologram-frame">
                    <img src="https://images.unsplash.com/photo-1518199266791-5375a83190b7?q=80&w=1000&auto=format&fit=crop" alt="Romantic Moment">
                </div>
               
                <h1 class="romantic-title">Uy, <span class="love-nickname"><?php echo $user_name; ?>!</span></h1>
                
                <div class="maritess-talk">
                    Ayaw sa'g biya, kay chika-chika pa ta. Basin robot man ka, 'no? Patyon ta ka ni Maritess!
                </div>
                
                <p class="english-text">(Don't leave yet, Maritess is here to spill the tea... and love.)</p>

                <button class="btn-valentine btn-heart" onclick="startLoveCaptcha()">
                    <i class="fas fa-robot mr-2"></i>Prove You're Not a Cold-Hearted Robot
                </button>
                
                <button class="btn-valentine" onclick="openFunMenu()" style="background: linear-gradient(135deg, #00b09b, #96c93d); margin-top: 1rem;">
                    <i class="fas fa-gamepad mr-2"></i> More Fun Games & Features
                </button>
            `);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('mousemove', (e) => {
                if (Math.random() > 0.7) {
                    createSparkle(e.clientX, e.clientY);
                }
            });
            
            setTimeout(() => {
                if (currentStep === 1) {
                    maritessSays("Oi! Welcome sa Love Quest! Ready na ka? 😏");
                }
            }, 2000);
        });
    </script>
</body>
</html>