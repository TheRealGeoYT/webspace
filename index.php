<?php
$config = [
    'site_title'    => 'TheRealGeo - Links',
    'brand_name'    => 'TheRealGeo',
    'tagline'       => 'Video Editor & Creator · Aktiv bei VHeart',
    'avatar'        => 'profil.jpg',
    'channel_id'    => 'DEINE_CHANNEL_ID', // z. B. UCxxxxxxxxxxxxxxxxxxxxxx
    'fallback_vid'  => 'DEINE_VIDEO_ID',
    'email'         => 'therealgeoyt@outlook.de',
    'owner'         => 'Georg Wamser',
    'copyright_yr'  => date('Y'),
    'cache_file'    => __DIR__ . '/cache_latest_video.json',
    'cache_ttl'     => 900,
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
        $ctx = stream_context_create([
            'http' => ['timeout' => 6, 'user_agent' => 'TheRealGeo-Webspace/1.0'],
        ]);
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
    <link rel="stylesheet" href="style.css">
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
                    <button type="button" class="link-btn" data-open-modal="<?= e($item['modal']) ?>">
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
            <button type="button" data-open-modal="legalModal">Kontakt</button>
            <button type="button" data-open-modal="datenschutzModal">Datenschutz</button>
        </div>
        <div>&copy; <?= e((string) $config['copyright_yr']) ?> <?= e($config['brand_name']) ?></div>
    </footer>

    <div id="contactModal" class="modal-overlay">
        <div class="modal-content">
            <button type="button" class="close-modal" data-close-modal="contactModal">&times;</button>
            <h2>Lass uns quatschen!</h2>
            <p>Projekt anfragen, Feedback geben oder ein Gratis-Probeprojekt besprechen.</p>
            <div class="email-box">
                <a href="mailto:<?= e($config['email']) ?>" class="email-link"><?= e($config['email']) ?></a>
            </div>
        </div>
    </div>

    <div id="legalModal" class="modal-overlay">
        <div class="modal-content">
            <button type="button" class="close-modal" data-close-modal="legalModal">&times;</button>
            <h2>Kontakt</h2>
            <p><strong>E-Mail:</strong> <?= e($config['email']) ?></p>
            <p><strong>Verantwortlich:</strong> <?= e($config['owner']) ?></p>
        </div>
    </div>

    <div id="datenschutzModal" class="modal-overlay">
        <div class="modal-content">
            <button type="button" class="close-modal" data-close-modal="datenschutzModal">&times;</button>
            <h2>Datenschutzerklärung</h2>
            <p>Personenbezogene Daten werden gemäß DSGVO vertraulich behandelt. YouTube wird über <code>youtube-nocookie.com</code> eingebunden.</p>
        </div>
    </div>

    <div id="cookieBox" class="cookie-box">
        <strong>Cookie-Einstellungen</strong>
        <p class="cookie-box-desc">Details findest du im Datenschutz-Pop-up.</p>
        <div class="cookie-box-buttons">
            <button type="button" id="cookieAll" class="btn-all">Alle akzeptieren</button>
            <button type="button" id="cookieNecessary" class="btn-necessary">Nur notwendige</button>
        </div>
    </div>

    <script src="script.js" defer></script>
</body>
</html>