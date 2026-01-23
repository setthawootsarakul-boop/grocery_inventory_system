<x-app-layout>
    <x-slot name="header">
        <h1>🎮 มุมพักผ่อน: Shopping Cart Runner</h1>
    </x-slot>

    <div class="card" style="text-align: center; padding: 2rem;">
        <div style="margin-bottom: 1rem;">
            <p class="text-muted">กด <strong>Spacebar</strong> หรือ <strong>แตะหน้าจอ</strong>
                เพื่อกระโดดหลบสิ่งกีดขวาง!</p>
            <h2 id="scoreDisplay" style="font-size: 2rem; color: var(--primary);">คะแนน: 0</h2>
        </div>

        <div style="position: relative; display: inline-block;">
            <canvas id="gameCanvas" width="800" height="300"
                style="border: 2px solid #e5e7eb; border-radius: 10px; background: #f9fafb; max-width: 100%;"></canvas>

            <div id="gameOverScreen"
                style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.8); color: white; padding: 2rem; border-radius: 10px;">
                <h2 style="margin-bottom: 1rem; color: #ef4444;">💥 ชนเรียบร้อย!</h2>
                <p style="font-size: 1.2rem;">คะแนนของคุณ: <span id="finalScore">0</span></p>
                <button onclick="startGame()" class="btn btn-primary" style="margin-top: 1rem; font-size: 1.2rem;">🔄
                    เล่นใหม่</button>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('gameCanvas');
        const ctx = canvas.getContext('2d');
        const scoreDisplay = document.getElementById('scoreDisplay');
        const finalScoreDisplay = document.getElementById('finalScore');
        const gameOverScreen = document.getElementById('gameOverScreen');

        let gameRunning = false;
        let score = 0;
        let frame = 0;
        let speed = 5;

        // Assets (Using Emojis for simplicity)
        const player = {
            x: 50,
            y: 200,
            width: 50,
            height: 50,
            dy: 0,
            jumpPower: -12,
            gravity: 0.6,
            grounded: true,
            draw: function () {
                ctx.font = '40px Arial';
                ctx.fillText('🛒', this.x, this.y + 40);
            },
            jump: function () {
                if (this.grounded) {
                    this.dy = this.jumpPower;
                    this.grounded = false;
                }
            },
            update: function () {
                this.dy += this.gravity;
                this.y += this.dy;

                // Ground collision
                if (this.y > 200) {
                    this.y = 200;
                    this.dy = 0;
                    this.grounded = true;
                }
            }
        };

        let obstacles = [];

        function spawnObstacle() {
            const types = ['📦', '⚠️']; // Box or Wet Floor
            const type = types[Math.floor(Math.random() * types.length)];
            obstacles.push({
                x: canvas.width,
                y: 210, // Align with ground
                type: type,
                speed: speed,
                passed: false
            });
        }

        function update() {
            if (!gameRunning) return;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Draw Ground Line
            ctx.beginPath();
            ctx.moveTo(0, 250);
            ctx.lineTo(canvas.width, 250);
            ctx.strokeStyle = '#9ca3af';
            ctx.stroke();

            // Player Logic
            player.update();
            player.draw();

            // Obstacle Logic
            if (frame % 100 === 0) { // Spawn every 100 frames
                spawnObstacle();
                speed += 0.05; // Increase speed slowly
            }

            for (let i = 0; i < obstacles.length; i++) {
                let obs = obstacles[i];
                obs.x -= obs.speed;

                ctx.font = '30px Arial';
                ctx.fillText(obs.type, obs.x, obs.y + 30);

                // Collision Detection
                // Player box: x: 50, y: player.y, w: 40, h: 40
                // Obs box: x: obs.x, y: 210, w: 30, h: 30
                if (
                    50 < obs.x + 30 &&
                    50 + 40 > obs.x &&
                    player.y < 210 + 30 &&
                    player.y + 40 > 210
                ) {
                    gameOver();
                }

                // Cleanup
                if (obs.x + 50 < 0) {
                    obstacles.splice(i, 1);
                    i--;
                }
            }

            // Score
            score++;
            scoreDisplay.innerText = 'คะแนน: ' + Math.floor(score / 10);
            frame++;
            requestAnimationFrame(update);
        }

        function startGame() {
            gameRunning = true;
            score = 0;
            frame = 0;
            speed = 5;
            obstacles = [];
            player.y = 200;
            player.dy = 0;
            gameOverScreen.style.display = 'none';
            update();
        }

        function gameOver() {
            gameRunning = false;
            finalScoreDisplay.innerText = Math.floor(score / 10);
            gameOverScreen.style.display = 'block';
        }

        // Controls
        document.addEventListener('keydown', function (e) {
            if (e.code === 'Space') {
                e.preventDefault(); // Prevent scroll
                if (!gameRunning && gameOverScreen.style.display === 'block') {
                    startGame();
                } else {
                    player.jump();
                }
            }
        });

        canvas.addEventListener('touchstart', function (e) {
            e.preventDefault();
            if (!gameRunning && gameOverScreen.style.display === 'block') {
                startGame();
            } else {
                player.jump();
            }
        });

        // Start immediately
        startGame();
    </script>
</x-app-layout>