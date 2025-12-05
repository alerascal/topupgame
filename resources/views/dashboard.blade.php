<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameTopUp - Top Up Game Terpercaya</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 100%);
            --accent-color: #00d4ff;
            --text-light: #ffffff;
            --text-dark: #2c3e50;
            --card-bg: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-gradient);
            color: var(--text-light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .animated-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%);
            animation: bgMove 20s ease-in-out infinite;
        }

        @keyframes bgMove {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(-20px, -20px) rotate(180deg); }
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent-color);
            transform: translateY(-2px);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .mobile-menu span {
            width: 25px;
            height: 3px;
            background: var(--text-light);
            margin: 3px 0;
            transition: 0.3s;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 2rem;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: slideInUp 1s ease;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: slideInUp 1s ease 0.2s both;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: var(--secondary-gradient);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3);
            animation: slideInUp 1s ease 0.4s both;
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(245, 87, 108, 0.4);
        }

        /* Game Cards Section */
        .games-section {
            padding: 100px 5% 50px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 50px;
        }

        .game-card {
            background: var(--glass-bg);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .game-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .game-card:hover::before {
            left: 100%;
        }

        .game-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.2);
        }

        .game-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        .game-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .game-card p {
            opacity: 0.8;
            margin-bottom: 1.5rem;
        }

        .top-up-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .top-up-btn:hover {
            transform: scale(1.05);
        }

        /* Features Section */
        .features-section {
            padding: 50px 5%;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            background: var(--card-bg);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        /* Footer */
        footer {
            background: rgba(0, 0, 0, 0.9);
            padding: 50px 5% 20px;
            text-align: center;
        }

        .footer-content {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        .footer-section a {
            color: var(--text-light);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--accent-color);
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .social-icons a:hover {
            transform: scale(1.2);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: var(--glass-bg);
            margin: 5% auto;
            padding: 2rem;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: var(--text-light);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--accent-color);
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: var(--text-light);
            font-size: 1rem;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Animations */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(0, 0, 0, 0.95);
                flex-direction: column;
                padding: 1rem;
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu {
                display: flex;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .games-grid {
                grid-template-columns: 1fr;
            }

            nav {
                padding: 1rem 3%;
            }

            .games-section {
                padding: 100px 3% 50px;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .modal-content {
                margin: 10% auto;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>

    <header>
        <nav>
            <div class="logo">
                <i class="fas fa-gamepad"></i> GameTopUp
            </div>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#games">Games</a></li>
                <li><a href="#features">Fitur</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
            <div class="mobile-menu" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Top Up Game Instan</h1>
            <p>Platform terpercaya untuk top up semua game favorit Anda dengan harga terjangkau dan proses yang cepat</p>
            <a href="#games" class="cta-button pulse">Mulai Top Up Sekarang</a>
        </div>
    </section>

    <section class="games-section" id="games">
        <h2 class="section-title">Game Populer</h2>
        <div class="games-grid">
            <div class="game-card" onclick="openTopUpModal('Mobile Legends')">
                <div class="game-icon">⚔️</div>
                <h3>Mobile Legends</h3>
                <p>Top up diamond ML dengan harga termurah dan proses tercepat</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
            
            <div class="game-card" onclick="openTopUpModal('Free Fire')">
                <div class="game-icon">🔥</div>
                <h3>Free Fire</h3>
                <p>Dapatkan diamond Free Fire dengan berbagai nominal pilihan</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
            
            <div class="game-card" onclick="openTopUpModal('PUBG Mobile')">
                <div class="game-icon">🎯</div>
                <h3>PUBG Mobile</h3>
                <p>UC PUBG Mobile dengan harga terbaik dan pengiriman instan</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
            
            <div class="game-card" onclick="openTopUpModal('Genshin Impact')">
                <div class="game-icon">✨</div>
                <h3>Genshin Impact</h3>
                <p>Genesis Crystal untuk adventure terbaik di dunia Teyvat</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
            
            <div class="game-card" onclick="openTopUpModal('Valorant')">
                <div class="game-icon">🎮</div>
                <h3>Valorant</h3>
                <p>Valorant Points untuk skin dan battle pass terkeren</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
            
            <div class="game-card" onclick="openTopUpModal('Clash of Clans')">
                <div class="game-icon">🏰</div>
                <h3>Clash of Clans</h3>
                <p>Gems COC untuk upgrade dan strategi terbaik</p>
                <button class="top-up-btn">Top Up Sekarang</button>
            </div>
        </div>
    </section>

    <section class="features-section" id="features">
        <h2 class="section-title">Mengapa Pilih Kami?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Proses Instan</h3>
                <p>Top up langsung masuk dalam hitungan detik setelah pembayaran berhasil</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Dapatkan harga terbaik dengan berbagai promo menarik setiap hari</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>100% Aman</h3>
                <p>Transaksi dijamin aman dengan sistem keamanan berlapis</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🎧</div>
                <h3>Support 24/7</h3>
                <p>Tim customer service siap membantu Anda kapan saja</p>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Kontak</h3>
                <a href="mailto:support@gametopup.com">support@gametopup.com</a>
                <a href="tel:+6281234567890">+62 812-3456-7890</a>
                <a href="#">Live Chat 24/7</a>
            </div>
            <div class="footer-section">
                <h3>Games</h3>
                <a href="#">Mobile Legends</a>
                <a href="#">Free Fire</a>
                <a href="#">PUBG Mobile</a>
                <a href="#">Genshin Impact</a>
            </div>
            <div class="footer-section">
                <h3>Pembayaran</h3>
                <a href="#">Dana</a>
                <a href="#">GoPay</a>
                <a href="#">OVO</a>
                <a href="#">Bank Transfer</a>
            </div>
        </div>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
        <p>&copy; 2024 GameTopUp. All rights reserved.</p>
    </footer>

    <!-- Modal Top Up -->
    <div id="topupModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Top Up Game</h2>
            <form id="topupForm">
                <div class="form-group">
                    <label for="userId">User ID / Server ID:</label>
                    <input type="text" id="userId" placeholder="Masukkan User ID" required>
                </div>
                
                <div class="form-group">
                    <label for="nominal">Pilih Nominal:</label>
                    <select id="nominal" required>
                        <option value="">Pilih Nominal</option>
                        <option value="86">86 Diamond - Rp 20,000</option>
                        <option value="172">172 Diamond - Rp 40,000</option>
                        <option value="257">257 Diamond - Rp 60,000</option>
                        <option value="344">344 Diamond - Rp 80,000</option>
                        <option value="429">429 Diamond - Rp 100,000</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="payment">Metode Pembayaran:</label>
                    <select id="payment" required>
                        <option value="">Pilih Pembayaran</option>
                        <option value="dana">DANA</option>
                        <option value="gopay">GoPay</option>
                        <option value="ovo">OVO</option>
                        <option value="bank">Bank Transfer</option>
                    </select>
                </div>
                
                <button type="submit" class="cta-button" style="width: 100%; margin-top: 1rem;">Lanjut Pembayaran</button>
            </form>
        </div>
    </div>

    <script>
        // Mobile Menu Toggle
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(0, 0, 0, 0.95)';
            } else {
                header.style.background = 'rgba(0, 0, 0, 0.8)';
            }
        });

        // Modal Functions
        function openTopUpModal(gameName) {
            const modal = document.getElementById('topupModal');
            const modalTitle = document.getElementById('modalTitle');
            modalTitle.textContent = `Top Up ${gameName}`;
            modal.style.display = 'block';
            
            // Add entrance animation
            modal.style.opacity = '0';
            modal.style.display = 'block';
            setTimeout(() => {
                modal.style.opacity = '1';
                modal.style.transition = 'opacity 0.3s ease';
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('topupModal');
            modal.style.opacity = '0';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('topupModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Form Submission
        document.getElementById('topupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('userId').value;
            const nominal = document.getElementById('nominal').value;
            const payment = document.getElementById('payment').value;
            
            if (userId && nominal && payment) {
                // Simulate processing
                alert(`Top up berhasil diproses!\n\nUser ID: ${userId}\nNominal: ${nominal} Diamond\nPembayaran: ${payment.toUpperCase()}\n\nTerima kasih telah menggunakan GameTopUp!`);
                closeModal();
                this.reset();
            }
        });

        // Intersection Observer for Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards
        document.querySelectorAll('.game-card, .feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Add particle effect on hover for game cards
        document.querySelectorAll('.game-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                // Create floating particles
                for (let i = 0; i < 5; i++) {
                    setTimeout(() => {
                        createParticle(this);
                    }, i * 100);
                }
            });
        });

        function createParticle(element) {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: absolute;
                width: 4px;
                height: 4px;
                background: var(--accent-color);
                border-radius: 50%;
                pointer-events: none;
                z-index: 10;
            `;
            
            const rect = element.getBoundingClientRect();
            particle.style.left = (rect.left + Math.random() * rect.width) + 'px';
            particle.style.top = (rect.top + Math.random() * rect.height) + 'px';
            
            document.body.appendChild(particle);
            
            // Animate particle
            particle.animate([
                { transform: 'translateY(0px)', opacity: 1 },
                { transform: 'translateY(-50px)', opacity: 0 }
            ], {
                duration: 1000,
                easing: 'ease-out'
            }).onfinish = () => particle.remove();
        }

        // Loading animation for buttons
        document.querySelectorAll('.top-up-btn, .cta-button').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!this.classList.contains('loading')) {
                    this.classList.add('loading');
                    const originalText = this.textContent;
                    this.textContent = 'Loading...';
                    
                    setTimeout(() => {
                        this.classList.remove('loading');
                        this.textContent = originalText;
                    }, 1000);
                }
            });
        });
    </script>
</body>
</html>