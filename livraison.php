<?php
/* Twins Sushi : page « Livraison de sushis à Casablanca » (plan référencement du 2 décembre 2026).
   Uniquement des informations déjà validées : adresse, horaires (admin), quartiers livrés (Houssam, 26 nov. 2026),
   modes de commande (mêmes phrases que l'accueil). */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
date_default_timezone_set('Africa/Casablanca');
try {
    $S = settings();
} catch (Throwable $e) {
    http_response_code(503);
    header('Retry-After: 120');
    require __DIR__ . '/inc/indisponible.php';
    exit;
}
$v = fn(string $f) => $f . '?v=' . substr((string)@md5_file(__DIR__ . '/' . $f), 0, 10);
require __DIR__ . '/inc/icons.php';
$zones = require __DIR__ . '/inc/zones.php';

$url = $S['url'] . '/livraison';
$waOrder = 'https://wa.me/' . $S['wa'] . '?text=' . rawurlencode('Bonjour Twins Sushi, je souhaite passer une commande.');
$maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Twins Sushi ' . $S['rue'] . ' ' . $S['ville']);
$title = 'Livraison de sushis à Casablanca · Maârif et 20 quartiers · Twins Sushi';
$desc = 'Twins Sushi livre ses sushis, rolls, makis, california, poke et bentos à Maârif, Gauthier, Racine, Bourgogne, Anfa, CIL et dans 21 quartiers de Casablanca, 7j/7. Commande sur WhatsApp.';
$daymap = ['0' => 'Sunday', '1' => 'Monday', '2' => 'Tuesday', '3' => 'Wednesday', '4' => 'Thursday', '5' => 'Friday', '6' => 'Saturday'];
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'Restaurant', '@id' => $S['url'] . '/#restaurant', 'name' => 'Twins Sushi', 'url' => $S['url'] . '/',
         'telephone' => $S['tel'], 'servesCuisine' => ['Sushi', 'Japonaise', 'Asiatique'],
         'address' => ['@type' => 'PostalAddress', 'streetAddress' => $S['rue'], 'addressLocality' => $S['ville'],
                       'postalCode' => $S['cp'], 'addressRegion' => 'Casablanca-Settat', 'addressCountry' => 'MA'],
         'areaServed' => array_map(fn($z) => ['@type' => 'Place', 'name' => $z . ', Casablanca'], $zones),
         'openingHoursSpecification' => array_map(fn($hh) => ['@type' => 'OpeningHoursSpecification',
             'dayOfWeek' => array_map(fn($d) => $daymap[trim($d)] ?? '', explode(',', $hh['days'])),
             'opens' => $hh['open'], 'closes' => $hh['close']], $S['horaires'])],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Twins Sushi', 'item' => $S['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Livraison', 'item' => $url]]],
    ],
];

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: public, max-age=120');
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($title) ?></title>
<meta name="description" content="<?= h($desc) ?>">
<link rel="canonical" href="<?= h($url) ?>">
<meta name="theme-color" content="#182130">
<meta name="color-scheme" content="dark light">
<script>try{var t=localStorage.getItem("twins-theme-v2");if(t==="alt"||t==="main")document.documentElement.setAttribute("data-theme",t)}catch(e){}</script>
<link rel="icon" type="image/png" href="/favicon.png"><link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<meta property="og:type" content="website"><meta property="og:locale" content="fr_MA"><meta property="og:site_name" content="Twins Sushi">
<meta property="og:title" content="<?= h($title) ?>"><meta property="og:description" content="<?= h($desc) ?>">
<meta property="og:url" content="<?= h($url) ?>"><meta property="og:image" content="<?= h($S['url']) ?>/assets/img/og-twins-sushi.jpg">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/<?= $v('assets/site.css') ?>">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body class="page-sec">
<header class="bar"><div class="wrap">
<a class="brand" href="/" aria-label="Twins Sushi, accueil"><img class="logo-d" src="/assets/img/logo-creme-240.webp" alt="Twins Sushi" width="66" height="60"><img class="logo-l" src="/assets/img/logo-96.webp" alt="Twins Sushi" width="66" height="60"></a>
<nav class="nav" aria-label="Navigation principale"><a href="/#carte">La carte</a><a href="/#commander">Commander</a><a href="/#infos">Infos pratiques</a><a href="/#y-aller">Y aller</a></nav>
<a class="go-pin" href="/#y-aller" aria-label="Y aller : adresse et plan"><?= $ICON['pin'] ?><span>Y aller</span></a>
</div></header>

<main id="top" class="sec page-livraison"><div class="wrap">
<nav class="fil-ariane" aria-label="Fil d’Ariane"><a href="/">Accueil</a> › <span>Livraison</span></nav>
<h1 class="display">Livraison de sushis à Casablanca</h1>
<p class="chapo">Twins Sushi prépare chaque jour des sushis et de la cuisine asiatique au <?= h($S['rue']) ?>, à <?= h($S['quartier']) ?> : makis, california, rolls Tamago, Pink et Neige, chirashi, poke et bentos. Livraison et à emporter, 7j/7.</p>
<div class="ctas"><a class="btn btn-plein" href="<?= h($waOrder) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander sur WhatsApp</a><a class="btn btn-ligne" href="/#carte">Voir la carte</a></div>

<section aria-labelledby="h-zones"><h2 id="h-zones">Les quartiers livrés</h2>
<p>Nous livrons dans ces <?= count($zones) ?> quartiers de Casablanca :</p>
<ul class="zones-liste"><?php foreach ($zones as $z): ?><li><?= h($z) ?></li><?php endforeach; ?></ul>
<p class="small">Votre quartier n’est pas dans la liste ? Écrivez-nous sur WhatsApp au <?= h($S['wa_affiche']) ?>.</p>
</section>

<section aria-labelledby="h-comment"><h2 id="h-comment">Comment commander</h2>
<ol class="etapes">
<li><b>Composez votre commande</b> avec le bouton + sur <a href="/#carte">la carte du site</a> : on reçoit la liste complète sur WhatsApp, prête à préparer.</li>
<li><b>Ou écrivez-nous directement</b> sur <a href="<?= h($waOrder) ?>" target="_blank" rel="noopener">WhatsApp au <?= h($S['wa_affiche']) ?></a>, au prix de la carte, sans commission.</li>
<li><b>Nous confirmons</b> l’heure, la livraison ou le retrait.</li>
</ol>
<?php $apps = array_filter(['Glovo' => (string)($S['glovo'] ?? ''), 'Yassir' => (string)($S['yassir'] ?? ''), 'Kool' => (string)($S['kool'] ?? '')]);
if ($apps): ?><p>Nous sommes aussi sur <?php $l = []; foreach ($apps as $nom => $u) $l[] = '<a href="' . h($u) . '" target="_blank" rel="noopener">' . $nom . '</a>'; echo implode(', ', $l); ?>.</p><?php endif; ?>
</section>

<section aria-labelledby="h-horaires"><h2 id="h-horaires">Horaires de livraison</h2>
<table class="hours"><tbody><?php foreach ($S['horaires'] as $hh): ?><tr><td><?= h($hh['label']) ?></td><td><?= h($hh['text']) ?></td></tr><?php endforeach; ?></tbody></table>
</section>

<section aria-labelledby="h-emporter"><h2 id="h-emporter">À emporter</h2>
<p>À récupérer directement à la cuisine, au même prix : <?= h($S['rue']) ?>, <?= h($S['quartier']) ?>, <?= h($S['cp']) ?> <?= h($S['ville']) ?>. Prévenez-nous sur WhatsApp ou par téléphone, c’est prêt à votre arrivée. <a href="<?= h($maps) ?>" target="_blank" rel="noopener">Itinéraire Google Maps</a></p>
</section>
</div></main>

<footer class="foot2"><div class="wrap">
<img class="f-logo" src="/assets/img/logo-creme-240.webp" alt="Twins Sushi" width="120" height="110" loading="lazy">
<p class="f-slogan">« Jamais l’un sans l’autre »</p>
<div class="links"><a href="/">Accueil</a><a href="/#carte">La carte</a><a href="/#commander">Commander</a><a href="/#infos">Infos pratiques</a><a href="/assets/carte/carte-twins-sushi-smartphone.pdf" target="_blank" rel="noopener">Carte (téléphone)</a></div>
<p class="f-small"><?= h($S['rue']) ?> · <?= h($S['quartier']) ?> · <?= h($S['ville']) ?> · <a href="<?= h($waOrder) ?>" target="_blank" rel="noopener">WhatsApp <?= h($S['wa_affiche']) ?></a></p>
<p class="f-small">Prix en dirhams TTC. © <?= date('Y') ?> Twins Sushi</p>
</div></footer>
<div class="mbar"><a class="btn btn-wa" href="<?= h($waOrder) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander</a></div>
<script defer src="/_vercel/insights/script.js"></script>
</body>
</html>
