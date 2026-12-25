<?php
$config = [
    'site_title'    => 'TheRealGeo - Links',
    'brand_name'    => 'TheRealGeo',
    'tagline'       => 'Video Editor & Creator · Aktiv bei VHeart',
    'avatar'        => 'profil.jpg',
    'channel_id'    => 'DEINE_CHANNEL_ID', // z. B. UCxxxxxxxxxxxxxxxxxxxxxx
    'fallback_vid'  => 'DEINE_VIDEO_ID',   // Falls der Feed kurz nicht erreichbar ist
    'email'         => 'therealgeoyt@outlook.de',
    'owner'         => 'Georg Wamser',
    'copyright_yr'  => date('Y'),
    'cache_file'    => __DIR__ . '/cache_latest_video.json',
    'cache_ttl'     => 900, // 15 Minuten Cache
    'links'         => [
        [
            'label'    => 'Linktree / Alle Socials',
            'sub'      => 'linktr.ee/therealgeo',
            'url'      => 'https://linktr.ee/therealgeo',
            'badge'    => 'HUB',
            'external' => true,
        ],
        [
            'label'    => 'VHeart Clips (Aktiv bei)',
            'sub'      => 'YouTube-Kanal öffnen',
            'url'      => 'https://www.youtube.com/@vheartclips',
            'badge'    => 'PARTNER',
            'external' => true,
        ],
        [
            'label'    => 'Gratis Probeprojekt sichern',
            'sub'      => 'Updates & News · Direkt anfragen',
            'url'      => '#contact',
            'badge'    => 'NEWS',
            'external' => false,
            'modal'    => 'contactModal',
        ],
        [
            'label'    => 'Business & Booking',
            'sub'      => 'therealgeoyt@outlook.de',
            'url'      => '#contact',
            'badge'    => 'MAIL',
            'external' => false,
            'modal'    => 'contactModal',
        ],
    ],
];

function getLatestYoutubeVideo(array $config): array
{
    $fallback = [
        'id'    => $config['fallback_vid'],
        'title' => 'Aktuelles Video',
    ];

    $channelId = trim((string) $config['channel_id']);
    if ($channelId === '' || $channelId === 'DEINE_CHANNEL_ID') {
        return $fallback;
    }

    $cacheFile = $config['cache_file'];
    $ttl = (int) $config['cache_ttl'];

    if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        $cached = json_decode((string) file_get_contents($cacheFile), true);
        if (is_array($cached) && !empty($cached['id'])) {
            return $cached;
        }
    }

    $feedUrl = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode($channelId);
    $xmlRaw = false;

    if (function_exists('curl_init')) {
        $ch = curl_init($feedUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT      => 'TheRealGeo-Webspace/1.0',
        ]);
        $xmlRaw = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code < 200 || $code >= 300) {
            $xmlRaw = false;
        }
    } elseif (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create(['http' => ['timeout' => 6, 'user_agent' => 'TheRealGeo-Webspace/1.0']]);
        $xmlRaw = @file_get_contents($feedUrl, false, $ctx);
    }

    if ($xmlRaw === false) {
        return is_file($cacheFile)
            ? (json_decode((string) file_get_contents($cacheFile), true) ?: $fallback)
            : $fallback;
    }

    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xmlRaw);
    if (!$xml || !isset($xml->entry[0])) {
        return $fallback;
    }

    $entry = $xml->entry[0];
    $ytNs = $entry->children('http://www.youtube.com/xml/schemas/2015');
    $videoId = isset($ytNs->videoId) ? trim((string) $ytNs->videoId) : '';
    $title = isset($entry->title) ? trim((string) $entry->title) : 'Neuestes Video';

    if (!preg_match('/^[A-Za-z0-9_-]{6,20}$/', $videoId)) {
        return $fallback;
    }

    $result = ['id' => $videoId, 'title' => $title];
    @file_put_contents($cacheFile, json_encode($result, JSON_UNESCAPED_UNICODE));
    return $result;
}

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

$latestVideo = getLatestYoutubeVideo($config);
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($config['site_title']) ?></title>
    <style>
        :root {
            --bg-primary: #0b1120;
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(15, 23, 42, 0.72);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent: #38bdf8;
            --accent-hover: #0ea5e9;
            --radius-lg: 22px;
            --radius-md: 16px;
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 36px 16px 28px;
            background-color: var(--bg-primary);
            background-image:
                radial-gradient(at 50% 0%, rgba(56, 189, 248, 0.18) 0px, transparent 55%),
                radial-gradient(at 85% 100%, rgba(16, 185, 129, 0.1) 0px, transparent 50%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .bio-wrapper {
            width: 100%;
            max-width: 560px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            flex: 1;
        }

        /* Linktree Profilkopf */
        .profile {
            text-align: center;
            padding-bottom: 4px;
        }

        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(56, 189, 248, 0.55);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }

        .profile h1 {
            margin: 14px 0 4px;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .profile p {
            margin: 0;
            color: var(--text-muted);
            font-size: 0.98rem;
        }

        /* Video-Card */
        .video-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 12px;
            backdrop-filter: blur(14px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.38);
        }

        .video-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 2px 4px 10px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .live-pill {
            background: rgba(56, 189, 248, 0.14);
            color: var(--accent);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 2px 8px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.72rem;
            white-space: nowrap;
        }

        .video-title {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--text-main);
            font-weight: 600;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            border-radius: var(--radius-md);
            overflow: hidden;
            background: #000;
        }

        .video-container iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Link-Buttons */
        .links-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .link-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
            text-align: left;
            text-decoration: none;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            padding: 15px 18px;
            color: var(--text-main);
            cursor: pointer;
            transition: var(--transition);
            backdrop-filter: blur(12px);
        }

        .link-btn:hover {
            transform: translateY(-2px);
            border-color: rgba(56, 189, 248, 0.55);
            background: rgba(30, 41, 59, 0.85);
        }

        .link-texts {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .link-label {
            font-weight: 700;
            font-size: 1rem;
        }

        .link-sub {
            font-size: 0.84rem;
            color: var(--text-muted);
        }

        .link-badge {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: var(--bg-primary);
            background: var(--accent);
            padding: 5px 9px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        /* Footer */
        footer {
            width: 100%;
            max-width: 560px;
            margin-top: 28px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        footer button {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.85rem;
            cursor: pointer;
            margin: 0 8px 6px;
            padding: 0;
        }

        footer button:hover { color: var(--accent); }

        /* Modals */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(4, 7, 13, 0.8);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
            padding: 16px;
        }

        .modal-overlay.open { opacity: 1; pointer-events: auto; }

        .modal-content {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 28px;
            max-width: 480px;
            width: 100%;
            max-height: 82vh;
            overflow-y: auto;
            position: relative;
        }

        .close-modal {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .email-box {
            background: rgba(56, 189, 248, 0.08);
            border: 1px dashed rgba(56, 189, 248, 0.3);
            padding: 14px;
            border-radius: var(--radius-md);
            text-align: center;
            margin: 16px 0;
        }

        .email-link {
            color: var(--accent);
            font-weight: 700;
            text-decoration: none;
            word-break: break-all;
        }

        /* Cookie Banner */
        .cookie-box {
            position: fixed;
            bottom: -260px;
            right: 20px;
            width: 100%;
            max-width: 340px;
            background: rgba(15, 23, 42, 0.92);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 20px;
            transition: bottom 0.45s ease;
            z-index: 999;
        }

        .cookie-box.show { bottom: 20px; }

        .cookie-box-buttons { display: flex; flex-direction: column; gap: 8px; margin-top: 14px; }

        .cookie-box button {
            padding: 10px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-all { background: var(--text-main); color: var(--bg-primary); }
        .btn-necessary { background: rgba(51, 65, 85, 0.85); color: var(--text-main); }

        @media (max-width: 520px) {
            .cookie-box { left: 12px; right: 12px; width: auto; }
        }
    </style>
</head>
<body>
    <main class="bio-wrapper">
        <section class="profile">
            <img src="<?= e($config['avatar']) ?>" alt="<?= e($config['brand_name']) ?>" class="avatar">
            <h1><?= e($config['brand_name']) ?></h1>
            <p><?= e($config['tagline']) ?></p>
        </section>

        <section class="video-card" aria-label="Neuestes YouTube-Video">
            <div class="video-meta">
                <span class="live-pill">NEUSTES VIDEO</span>
                <span class="video-title"><?= e($latestVideo['title']) ?></span>
            </div>
            <div class="video-container">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/<?= rawurlencode($latestVideo['id']) ?>"
                    title="<?= e($latestVideo['title']) ?>"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </section>

        <section class="links-list" aria-label="Links">
            <?php foreach ($config['links'] as $item): ?>
                <?php if (!empty($item['modal'])): ?>
                    <button type="button" class="link-btn" onclick="openModal('<?= e($item['modal']) ?>')">
                        <span class="link-texts">
                            <span class="link-label"><?= e($item['label']) ?></span>
                            <span class="link-sub"><?= e($item['sub']) ?></span>
                        </span>
                        <span class="link-badge"><?= e($item['badge']) ?></span>
                    </button>
                <?php else: ?>
                    <a
                        href="<?= e($item['url']) ?>"
                        <?= !empty($item['external']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                        class="link-btn"
                    >
                        <span class="link-texts">
                            <span class="link-label"><?= e($item['label']) ?></span>
                            <span class="link-sub"><?= e($item['sub']) ?></span>
                        </span>
                        <span class="link-badge"><?= e($item['badge']) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
    </main>

    <footer>
        <div>
            <button type="button" onclick="openModal('legalModal')">Kontakt</button>
            <button type="button" onclick="openModal('datenschutzModal')">Datenschutz</button>
        </div>
        <div>&copy; <?= e((string) $config['copyright_yr']) ?> <?= e($config['brand_name']) ?></div>
    </footer>

    <div id="contactModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'contactModal')">
        <div class="modal-content">
            <button type="button" class="close-modal" onclick="closeModal('contactModal')">&times;</button>
            <h2>Lass uns quatschen!</h2>
            <p>Projekt anfragen, Feedback geben oder ein Gratis-Probeprojekt besprechen.</p>
            <div class="email-box">
                <a href="mailto:<?= e($config['email']) ?>" class="email-link"><?= e($config['email']) ?></a>
            </div>
        </div>
    </div>

    <div id="legalModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'legalModal')">
        <div class="modal-content">
            <button type="button" class="close-modal" onclick="closeModal('legalModal')">&times;</button>
            <h2>Kontakt</h2>
            <p><strong>E-Mail:</strong> <?= e($config['email']) ?></p>
            <p><strong>Verantwortlich:</strong> <?= e($config['owner']) ?></p>
        </div>
    </div>

    <div id="datenschutzModal" class="modal-overlay" onclick="closeModalOnOverlay(event, 'datenschutzModal')">
        <div class="modal-content">
            <button type="button" class="close-modal" onclick="closeModal('datenschutzModal')">&times;</button>
            <h2>Datenschutzerklärung</h2>
            <p>Personenbezogene Daten werden gemäß DSGVO vertraulich behandelt. YouTube wird über <code>youtube-nocookie.com</code> eingebunden.</p>
        </div>
    </div>

    <div id="cookieBox" class="cookie-box">
        <strong>Cookie-Einstellungen</strong>
        <p style="font-size:0.84rem;color:var(--text-muted);margin:8px 0 0;">Details findest du im Datenschutz-Pop-up.</p>
        <div class="cookie-box-buttons">
            <button type="button" id="cookieAll" class="btn-all">Alle akzeptieren</button>
            <button type="button" id="cookieNecessary" class="btn-necessary">Nur notwendige</button>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
            document.body.style.overflow = '';
        }
        function closeModalOnOverlay(e, id) {
            if (e.target === document.getElementById(id)) closeModal(id);
        }
        document.addEventListener('DOMContentLoaded', () => {
            const box = document.getElementById('cookieBox');
            if (!localStorage.getItem('cookieBoxChoice')) {
                setTimeout(() => box.classList.add('show'), 800);
            }
            const save = (choice) => {
                box.classList.remove('show');
                localStorage.setItem('cookieBoxChoice', choice);
                fetch(window.location.href, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ cookie_choice: choice }).toString()
                }).catch(() => {});
            };
            document.getElementById('cookieAll').addEventListener('click', () => save('all'));
            document.getElementById('cookieNecessary').addEventListener('click', () => save('necessary'));
        });
    </script>
</body>
</html>
