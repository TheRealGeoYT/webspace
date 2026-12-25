<?php
// Zentrale Konfiguration für die Seite
$config = [
    'site_title'   => 'TheRealGeo - Webspace',
    'brand_name'   => 'TheRealGeo',
    'avatar'       => 'profil.jpg',
    'hero_title'   => 'Willkommen zurück',
    'hero_text'    => 'Schau dir das aktuelle Video an und bleib auf dem Laufenden.',
    'youtube_id'   => 'DEINE_VIDEO_ID',
    'email'        => 'therealgeoyt@outlook.de',
    'owner'        => 'Georg Wamser',
    'linktree'     => 'https://linktr.ee/therealgeo',
    'news_text'    => 'Exklusives Gratis Probeprojekt sichern.',
    'copyright_yr' => date('Y'),
    'partners'     => [
        [
            'name'     => 'VHeart',
            'url'      => 'https://www.youtube.com/@vheartclips',
            'logo'     => 'vheart.jpg',
            'fallback' => 'https://www.youtube.com/s/desktop/281f6922/img/avatar_placeholder_dark.png',
        ],
    ],
];

// Optionales Setzen eines serverseitigen Cookies per POST (z. B. vom Cookie-Banner)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cookie_choice'])) {
    $choice = $_POST['cookie_choice'] === 'all' ? 'all' : 'necessary';
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    setcookie('cookieBoxChoice', $choice, [
        'expires'  => time() + (60 * 60 * 24 * 365),
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => false,
        'samesite' => 'Lax',
    ]);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => 'ok', 'choice' => $choice]);
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($config['site_title']) ?></title>
    <style>
        /* Modern CSS Reset & Variablen */
        :root {
            --bg-primary: #0b1120;
            --bg-secondary: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.08);
            --glass-bg: rgba(15, 23, 42, 0.65);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent: #38bdf8;
            --accent-hover: #0ea5e9;
            --btn-light: rgba(51, 65, 85, 0.8);
            --btn-light-hover: rgba(71, 85, 105, 0.9);
            --success: #10b981;
            --radius-lg: 20px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-primary);
            background-image:
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navigations-Header mit Liquid Glass Effekt */
        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 16px 20px;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Brand-Bereich mit rundem Logo */
        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--glass-border);
        }

        .logo {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(to right, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-btn {
            background-color: var(--accent);
            color: var(--bg-primary);
            border: none;
            padding: 10px 20px;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
        }

        .nav-btn:hover {
            background-color: var(--accent-hover);
            transform: translateY(-1px);
        }

        /* Willkommens-Sektion */
        .hero {
            text-align: center;
            padding: 50px 20px 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1.2rem;
            margin: 0;
        }

        /* Hauptcontainer */
        .container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 0 20px 50px;
            box-sizing: border-box;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 35px;
        }

        /* YouTube Container */
        .video-wrapper {
            background: var(--glass-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding: 14px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: var(--radius-md);
            background-color: #000;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Partner & Kunden Sektion */
        .partners-section {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 24px;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .partners-section h3 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 1.1rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: center;
        }

        .partners-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: center;
        }

        /* Klickbare Partner-Cards */
        .partner-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 10px 18px;
            border-radius: var(--radius-md);
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .partner-badge:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(56, 189, 248, 0.3);
            transform: translateY(-2px);
        }

        .partner-logo {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .partner-name {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
        }

        /* Untere Grid-Karten */
        .bottom-cards-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .card {
            background-color: var(--bg-secondary);
            padding: 28px;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 12px;
            color: var(--accent);
            font-size: 1.3rem;
        }

        .card p {
            color: var(--text-muted);
            margin: 0;
            font-size: 1rem;
        }

        /* Footer */
        footer {
            background-color: #080d1a;
            padding: 24px 20px;
            text-align: center;
            border-top: 1px solid var(--glass-border);
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: auto;
        }

        footer nav {
            margin-bottom: 10px;
        }

        footer nav button {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.9rem;
            cursor: pointer;
            margin: 0 12px;
            transition: var(--transition);
            padding: 0;
        }

        footer nav button:hover {
            color: var(--accent);
        }

        /* Modals (Pop-Ups) */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(4, 7, 13, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 35px;
            border-radius: var(--radius-lg);
            max-width: 500px;
            width: 100%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.open .modal-content {
            transform: translateY(0);
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: none;
            color: #fff;
            font-size: 1.2rem;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .modal-content h2 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 1.6rem;
        }

        .email-box {
            background: rgba(56, 189, 248, 0.05);
            border: 1px dashed rgba(56, 189, 248, 0.2);
            padding: 16px;
            border-radius: var(--radius-md);
            text-align: center;
            margin: 20px 0;
        }

        .email-link {
            color: var(--accent);
            font-size: 1.2rem;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            word-break: break-all;
        }

        .email-link:hover {
            color: var(--accent-hover);
            text-decoration: underline;
        }

        .notice-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 10px;
        }

        /* Cookie Banner */
        .cookie-box {
            position: fixed;
            bottom: -250px;
            right: 24px;
            width: 100%;
            max-width: 350px;
            background: rgba(20, 30, 54, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 24px;
            border-radius: var(--radius-lg);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            transition: bottom 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 999;
        }

        .cookie-box.show {
            bottom: 24px;
        }

        .cookie-box-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cookie-box .btn-all {
            background-color: var(--text-main);
            color: var(--bg-primary);
            border: none;
            padding: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
        }

        .cookie-box .btn-all:hover {
            background-color: #fff;
        }

        .cookie-box .btn-necessary {
            background-color: var(--btn-light);
            color: var(--text-main);
            border: 1px solid var(--glass-border);
            padding: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
        }

        .cookie-box .btn-necessary:hover {
            background-color: var(--btn-light-hover);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .bottom-cards-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .hero h1 {
                font-size: 2.2rem;
            }
            .cookie-box {
                right: 12px;
                left: 12px;
                width: auto;
            }
        }
    </style>
</head>
<body>

    <!-- Header Sektion -->
    <header>
        <div class="header-container">
            <div class="brand-wrapper">
                <img src="<?= e($config['avatar']) ?>" alt="Logo" class="header-avatar">
                <div class="logo"><?= e($config['brand_name']) ?></div>
            </div>
            <button class="nav-btn" onclick="openModal('contactModal')">Kontakt</button>
        </div>
    </header>

    <!-- Willkommen -->
    <div class="hero">
        <h1><?= e($config['hero_title']) ?></h1>
        <p><?= e($config['hero_text']) ?></p>
    </div>

    <!-- Hauptcontainer -->
    <div class="container">

        <!-- 1. Das große Video -->
        <div class="video-wrapper">
            <div class="video-container">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/<?= rawurlencode($config['youtube_id']) ?>"
                    title="YouTube video player"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </div>

        <!-- 2. Partner Sektion -->
        <div class="partners-section">
            <h3>Aktiv bei</h3>
            <div class="partners-grid">
                <?php foreach ($config['partners'] as $partner): ?>
                    <a href="<?= e($partner['url']) ?>" target="_blank" rel="noopener noreferrer" class="partner-badge">
                        <img
                            src="<?= e($partner['logo']) ?>"
                            alt="<?= e($partner['name']) ?> Logo"
                            class="partner-logo"
                            onerror="this.src='<?= e($partner['fallback']) ?>'"
                        >
                        <span class="partner-name"><?= e($partner['name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 3. Untere Boxen -->
        <div class="bottom-cards-grid">
            <div class="card">
                <h3>Meine Socials</h3>
                <p><a href="<?= e($config['linktree']) ?>" target="_blank" rel="noopener noreferrer" style="color: var(--accent); text-decoration: none;">linktr.ee/therealgeo</a></p>
            </div>
            <div class="card">
                <h3>Updates & News</h3>
                <p><?= e($config['news_text']) ?></p>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer>
        <nav>
            <button onclick="openModal('legalModal')">Kontakt</button>
            <button onclick="openModal('datenschutzModal')">Datenschutz</button>
        </nav>
        <div>&copy; <?= e((string) $config['copyright_yr']) ?> Alle Rechte vorbehalten.</div>
    </footer>

    <!-- POP-UP: DIREKTKONTAKT -->
    <div id="contactModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'contactModal')">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('contactModal')">&times;</button>
            <h2>Lass uns quatschen!</h2>
            <p>Du hast Fragen, Feedback oder möchtest ein Projekt besprechen? Melde dich einfach direkt per E-Mail bei mir.</p>

            <div class="email-box">
                <span class="notice-badge">Business & Booking</span><br>
                <a href="mailto:<?= e($config['email']) ?>" class="email-link"><?= e($config['email']) ?></a>
            </div>

            <p style="font-size: 0.9rem; color: var(--text-muted); text-align: center;">
                💡 <strong>Auftrag schneiden?</strong> Schreib mir deine Vorstellungen, Rohmaterial-Details und Deadlines einfach direkt in die Mail!
            </p>
        </div>
    </div>

    <!-- POP-UP: KONTAKT -->
    <div id="legalModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'legalModal')">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('legalModal')">&times;</button>
            <h2>Kontakt</h2>
            <p><strong>Direkter Kontakt:</strong><br>
                E-Mail: <?= e($config['email']) ?><br>
            </p>
            <p><strong>Verantwortlich für den Inhalt:</strong><br>
                <?= e($config['owner']) ?><br>
            </p>
        </div>
    </div>

    <!-- POP-UP: DATENSCHUTZ -->
    <div id="datenschutzModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'datenschutzModal')">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal('datenschutzModal')">&times;</button>
            <h2>Datenschutzerklärung</h2>
            <h3>1. Datenschutz auf einen Blick</h3>
            <p>Wir behandeln deine personenbezogenen Daten vertraulich und entsprechend der gesetzlichen Datenschutzvorschriften (DSGVO) sowie dieser Datenschutzerklärung.</p>
            <h3>2. Datenerfassung auf unserer Website</h3>
            <p>Wenn du uns per E-Mail kontaktierst, werden deine Angaben inklusive der von dir dort angegebenen Kontaktdaten zwecks Bearbeitung der Anfrage bei uns gespeichert.</p>
            <h3>3. Plugins und Tools</h3>
            <p>Diese Seite bindet Videos der Plattform YouTube ein. Wir nutzen den erweiterten Datenschutzmodus (youtube-nocookie.com), sodass Daten erst bei Klick auf das Video übertragen werden.</p>
        </div>
    </div>

    <!-- COOKIE BANNER -->
    <div id="cookieBox" class="cookie-box">
        <h4 style="margin: 0 0 10px 0; font-size: 1.1rem;">Cookie-Einstellungen</h4>
        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0 0 20px 0; line-height: 1.5;">Wir nutzen Cookies, um dir die beste Erfahrung zu bieten. Details findest du in den Pop-Ups im Footer.</p>
        <div class="cookie-box-buttons">
            <button id="cookieAll" class="btn-all">Alle akzeptieren</button>
            <button id="cookieNecessary" class="btn-necessary">Nur notwendige</button>
        </div>
    </div>

    <script>
        // --- MODAL MANAGEMENT (Pop-Ups) ---
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('open');
            document.body.style.overflow = '';
        }

        function closeModalOnOverlay(event, modalId) {
            if (event.target === document.getElementById(modalId)) {
                closeModal(modalId);
            }
        }

        // --- COOKIE BANNER MANAGEMENT ---
        document.addEventListener("DOMContentLoaded", function() {
            const cookieBox = document.getElementById("cookieBox");
            const btnAll = document.getElementById("cookieAll");
            const btnSpec = document.getElementById("cookieNecessary");

            if (!localStorage.getItem("cookieBoxChoice")) {
                setTimeout(() => {
                    cookieBox.classList.add("show");
                }, 800);
            }

            function setCookieChoice(choice) {
                cookieBox.classList.remove("show");
                localStorage.setItem("cookieBoxChoice", choice);

                const body = new URLSearchParams({ cookie_choice: choice });
                fetch(window.location.href, {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: body.toString()
                }).catch(() => {});
            }

            btnAll.addEventListener("click", () => setCookieChoice("all"));
            btnSpec.addEventListener("click", () => setCookieChoice("necessary"));
        });
    </script>

</body>
</html>
