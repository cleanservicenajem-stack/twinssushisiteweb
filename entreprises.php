<?php
/* Twins Sushi : page « Box et plateaux sushi pour entreprises et événements » (plan référencement, décembre 2026).
   Contenu : rapports/commercial_page-site-entreprises-evenements_2_decembre_2026.md (agent Commercial B2B).
   Barème dégressif validé par Houssam le 21 nov. 2026 ; délai 1 h, paiement, facture, Sidi Maârouf et Casanearshore : 21 nov. 2026 ; carte (TPE) seulement à la caisse : dit par Houssam le 3 déc. 2026.
   Formule Bureau (entreprises, dès 10 pers.) : 49 / 46 / 43, composition et prix dits par Houssam le 3 déc. 2026.
   Garde-fou : une ligne du barème ne s'affiche que si son prix « 1 à 4 pers. » est encore le prix de la carte (base). */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
date_default_timezone_set('Africa/Casablanca');
try {
    $S = settings();
    $M = menu();
} catch (Throwable $e) {
    http_response_code(503);
    header('Retry-After: 120');
    require __DIR__ . '/inc/indisponible.php';
    exit;
}
$v = fn(string $f) => $f . '?v=' . substr((string)@md5_file(__DIR__ . '/' . $f), 0, 10);
require __DIR__ . '/inc/icons.php';
$zones = require __DIR__ . '/inc/zones.php';

/* Prix de la carte (base), par nom de plat et par option */
$carte = [];
foreach ($M['categories'] as $c) foreach ($c['items'] as $i) {
    $carte[$i['name']] = ['p' => (int)$i['price'], 'o' => []];
    foreach ((array)($i['opts'] ?? []) as $o) if (isset($o['l'], $o['p'])) $carte[$i['name']]['o'][$o['l']] = (int)$o['p'];
}
function base_ok(array $carte, string $nom, ?string $opt, int $prix): bool {
    if (!isset($carte[$nom])) return false;
    return $opt === null ? $carte[$nom]['p'] === $prix : (($carte[$nom]['o'][$opt] ?? null) === $prix);
}

/* Barème validé le 21 nov. 2026 : [1-4, 5-9, 10-19, 20+] */
$formules = [
    ['Formule Wok', 'nouilles ou riz cantonais, dessert et boisson', ['Veggie' => [79, 75, 71, 67], 'Poulet' => [95, 90, 86, 81], 'Crevette' => [99, 94, 89, 84], 'Bœuf' => [105, 100, 95, 89]]],
    ['Formule Nouilles + Yakitori', 'nouilles sautées, 1 paire de yakitori et boisson', ['Veggie' => [89, 85, 80, 76], 'Poulet' => [99, 94, 89, 84], 'Crevette' => [103, 98, 93, 88], 'Bœuf' => [113, 107, 102, 96]]],
    ['Formule Riz Cantonais + California', 'riz cantonais, 4 california et boisson', ['Veggie' => [80, 76, 72, 68], 'Poulet' => [96, 91, 86, 82], 'Crevette' => [100, 95, 90, 85], 'Bœuf' => [106, 101, 95, 90]]],
];
$menus = [
    ['Menu California', '12 pièces', [99, 94, 89, 84]],
    ['Menu Veggie', '14 pièces', [85, 81, 77, 72]],
    ['Menu Crousty', '10 pièces, cuit', [95, 90, 86, 81]],
];
$boxes = [
    ['Street Box', '24 pièces · 2 pers.', [139, 132, 125, 118]],
    ['Classic Box', '40 pièces · 2-3 pers.', [259, 246, 233, 220]],
    ['Premium Box', '54 pièces · 3-4 pers.', [369, 351, 332, 314]],
    ['Twins Deluxe', '60 pièces · 3-4 pers.', [379, 360, 341, 322]],
    ['Party Box', '72 pièces · 5-6 pers.', [419, 398, 377, 356]],
];
$paliers = ['1 à 4 pers.', '5 à 9 pers.', '10 à 19 pers.', '20 pers. et +'];

$url = $S['url'] . '/entreprises';
$waB2B = 'https://wa.me/' . $S['wa'] . '?text=' . rawurlencode("Bonjour Twins Sushi, commande pour une entreprise.\nNombre de personnes : \nDate et heure : \nAdresse de livraison : ");
$title = 'Plateaux et box sushi pour entreprises à Casablanca · Twins Sushi';
$desc = 'Déjeuner d’équipe, réunion, séminaire : Twins Sushi livre vos bureaux à Casablanca. Formules avec boisson, box à partager, prix dégressifs dès 5 personnes. Commande sur WhatsApp.';
$horTxt = implode(' ; ', array_map(fn($hh) => $hh['label'] . ' ' . $hh['text'], $S['horaires']));
$ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'Restaurant', '@id' => $S['url'] . '/#restaurant', 'name' => 'Twins Sushi', 'url' => $S['url'] . '/', 'telephone' => $S['tel'],
         'address' => ['@type' => 'PostalAddress', 'streetAddress' => $S['rue'], 'addressLocality' => $S['ville'], 'postalCode' => $S['cp'], 'addressCountry' => 'MA'],
         'areaServed' => array_merge(array_map(fn($z) => ['@type' => 'Place', 'name' => $z . ', Casablanca'], $zones),
             [['@type' => 'Place', 'name' => 'Sidi Maârouf, Casablanca'], ['@type' => 'Place', 'name' => 'Casanearshore, Casablanca']])],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Twins Sushi', 'item' => $S['url'] . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Entreprises et événements', 'item' => $url]]],
    ],
];
function ligne(array $p): string { return implode('', array_map(fn($x) => '<td>' . (int)$x . '</td>', $p)); }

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

<main id="top" class="page-b2b">
<section class="b2b-hero"><div class="wrap b2b-hero-in">
<div class="b2b-hero-txt">
<nav class="fil-ariane" aria-label="Fil d’Ariane"><a href="/">Accueil</a> › <span>Entreprises et événements</span></nav>
<span class="kicker">Entreprises · réunions · événements</span>
<h1 class="display">Box et plateaux sushi pour entreprises à <em>Casablanca</em></h1>
<p class="chapo">Déjeuner d’équipe, réunion, anniversaire d’un collègue ou soirée de plateau : Twins Sushi prépare le repas de toute votre équipe, au Maârif, et vous le livre.</p>
<div class="ctas"><a class="btn btn-plein" href="<?= h($waB2B) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander pour mon équipe</a><a class="btn btn-ligne" href="#box">Voir les box</a></div>
<ul class="b2b-atouts"><li><b>Dès 5 pers.</b><span>prix dégressifs</span></li><li><b>1 h</b><span>de délai suffit</span></li><li><b>Facture</b><span>sur demande</span></li></ul>
</div>
<figure class="b2b-hero-photo"><img src="/assets/beaute/couverture-bateau.webp" alt="Bateau de sushis Twins Sushi : california, makis et sushis saumon" width="1500" height="2129" fetchpriority="high"></figure>
</div></section>

<section class="wrap b2b-sec"><div class="b2b-deux">
<div><span class="kicker">Pour toute l’équipe</span><h2 class="display">Chacun choisit son plat</h2>
<p>Du sushi au wok, il y en a pour tous : formules chaudes avec boisson, menus sushi et box à partager jusqu’à 72 pièces. Notre signature : des rolls roulés dans du blanc de dinde fumé (Pink), dans une omelette japonaise (Tamago) ou en maki inversé, le riz à l’extérieur (Neige).</p></div>
<div class="paliers" aria-label="Paliers de prix"><p class="paliers-titre">Plus vous êtes nombreux, moins vous payez</p>
<ol><li><b>1 à 4</b><span>prix de la carte</span></li><li><b>5 à 9</b><span>1er palier</span></li><li><b>10 à 19</b><span>2e palier</span></li><li><b>20 et +</b><span>meilleur prix</span></li></ol>
<p class="small">Le palier dépend du nombre total de personnes de la commande.</p></div>
</div></section>

<section class="wrap b2b-sec" id="formule-bureau" aria-labelledby="h-bureau">
<div class="bureau">
<div class="bureau-txt"><span class="kicker">Réservée aux entreprises · dès 10 personnes</span>
<h2 id="h-bureau" class="display">La Formule Bureau</h2>
<p>2 nems poulet, 2 chicken fingers, riz blanc et une boisson : le déjeuner d’équipe simple et généreux, pour tout le monde.</p>
<dl class="bureau-prix"><div><dt>10 à 14 pers.</dt><dd>49</dd></div><div><dt>15 à 19 pers.</dt><dd>46</dd></div><div><dt>20 pers. et +</dt><dd>43</dd></div></dl>
<p class="small">Prix par personne, boisson comprise, en dirhams TTC.</p>
<div class="ctas"><a class="btn btn-plein" href="<?= h($waB2B) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander la Formule Bureau</a></div></div>
<div class="bureau-photos" aria-hidden="true"><img src="/assets/menu/nems-poulet.webp" alt="" loading="lazy"><img src="/assets/menu/chicken-fingers.webp" alt="" loading="lazy"><img src="/assets/menu/riz-blanc.webp" alt="" loading="lazy"><p class="bureau-note">Photos des portions de la carte : la formule contient 2 nems et 2 chicken fingers.</p></div>
</div>
</section>

<section class="b2b-bande" aria-label="Bateau de sushis"><img src="/assets/beaute/bateau-pres.webp" alt="Bateau de sushis vu de près : makis, california et rolls" width="1640" height="920" loading="lazy"></section>

<section class="wrap b2b-sec" id="box" aria-labelledby="h-box"><span class="kicker">À partager</span><h2 id="h-box" class="display">Les bateaux et box</h2>
<p class="small">Prix par box selon le nombre total de personnes de la commande, en dirhams TTC.</p>
<div class="box-grille">
<?php foreach ($boxes as [$nom, $det, $p]): if (!base_ok($carte, $nom, null, $p[0])) continue; $img = strtolower(str_replace(' ', '-', $nom)); ?>
<article class="box-carte"><div class="box-photo"><img src="/assets/menu/<?= h($img) ?>.webp" alt="<?= h($nom) ?>, <?= h($det) ?>" loading="lazy"></div>
<h3><?= h($nom) ?></h3><p class="box-det"><?= h($det) ?></p>
<dl class="box-prix"><?php foreach ($paliers as $k => $pl): ?><div<?= $k === 0 ? ' class="base"' : '' ?>><dt><?= ['1-4', '5-9', '10-19', '20+'][$k] ?></dt><dd><?= (int)$p[$k] ?></dd></div><?php endforeach; ?></dl>
</article>
<?php endforeach; ?>
</div>
<p class="exemples">Exemple : pour 12 personnes, 2 Party Box à 377, soit 754.</p>
</section>

<section class="wrap b2b-sec" aria-labelledby="h-formules"><span class="kicker">Chaud, avec boisson</span><h2 id="h-formules" class="display">Formules chaudes</h2>
<p class="small">Prix par personne, boisson comprise, en dirhams TTC.</p>
<div class="form-grille">
<?php foreach ($formules as [$nom, $det, $opts]): $rows = array_filter($opts, fn($p, $o) => base_ok($carte, $nom, $o, $p[0]), ARRAY_FILTER_USE_BOTH); if (!$rows) continue; ?>
<article class="form-carte"><h3><?= h($nom) ?></h3><p class="box-det"><?= h($det) ?></p>
<table class="bareme"><thead><tr><th></th><?php foreach ($paliers as $pl): ?><th><?= h(str_replace(' pers.', '', $pl)) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach ($rows as $o => $p): ?><tr><th><?= h($o) ?></th><?= ligne($p) ?></tr><?php endforeach; ?>
</tbody></table></article>
<?php endforeach; ?>
<article class="form-carte"><h3>Menus sushi</h3><p class="box-det">avec salade de chou ou riz vinaigré, boisson et 2 sauces</p>
<table class="bareme"><thead><tr><th></th><?php foreach ($paliers as $pl): ?><th><?= h(str_replace(' pers.', '', $pl)) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach ($menus as [$nom, $det, $p]): if (!base_ok($carte, $nom, null, $p[0])) continue; ?><tr><th><?= h(str_replace('Menu ', '', $nom)) ?><small><?= h($det) ?></small></th><?= ligne($p) ?></tr><?php endforeach; ?>
</tbody></table></article>
</div>
<p class="exemples">Exemple : une équipe de 10 en Formule Wok Poulet, 86 par personne.</p>
</section>

<section class="wrap b2b-sec" aria-labelledby="h-conditions"><span class="kicker">Bon à savoir</span><h2 id="h-conditions" class="display">Simple à commander</h2>
<div class="cond-grille">
<div class="cond"><b>1 h</b><p>Commandez au moins 1 h avant l’heure de livraison souhaitée.</p></div>
<div class="cond"><b>7j/7</b><p>Livraison pendant nos heures d’ouverture : <?= h($horTxt) ?>.</p></div>
<div class="cond"><b>Vos bureaux</b><p>Partout dans nos <?= count($zones) ?> quartiers, y compris Sidi Maârouf et Casanearshore. <a href="/livraison">Voir la liste</a></p></div>
<div class="cond"><b>Paiement</b><p>Chèque, virement ou espèces. Carte bancaire uniquement sur place, à la cuisine. Facture sur demande.</p></div>
<div class="cond"><b>Événements</b><p>Mariages, réceptions : demandez-nous un devis sur WhatsApp.</p></div>
</div>
</section>

<section class="b2b-final" aria-labelledby="h-commande"><img src="/assets/beaute/box-compo.webp" alt="Twins Deluxe, Premium Box et Party Box" width="1640" height="920" loading="lazy">
<div class="wrap b2b-final-in"><span class="kicker">Une seule commande</span><h2 id="h-commande" class="display">Votre équipe a faim ?</h2>
<p>Écrivez-nous sur WhatsApp au <?= h($S['wa_affiche']) ?> avec le nombre de personnes, la date et l’heure : nous vous confirmons votre commande.</p>
<div class="ctas"><a class="btn btn-plein" href="<?= h($waB2B) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander sur WhatsApp</a></div></div>
</section>
</main>

<footer class="foot2"><div class="wrap">
<img class="f-logo" src="/assets/img/logo-creme-240.webp" alt="Twins Sushi" width="120" height="110" loading="lazy">
<p class="f-slogan">« Jamais l’un sans l’autre »</p>
<div class="links"><a href="/">Accueil</a><a href="/#carte">La carte</a><a href="/livraison">Livraison</a><a href="/#infos">Infos pratiques</a><a href="/assets/carte/carte-twins-sushi-smartphone.pdf" target="_blank" rel="noopener">Carte (téléphone)</a></div>
<p class="f-small"><?= h($S['rue']) ?> · <?= h($S['quartier']) ?> · <?= h($S['ville']) ?> · <a href="<?= h($waB2B) ?>" target="_blank" rel="noopener">WhatsApp <?= h($S['wa_affiche']) ?></a></p>
<p class="f-small">Prix en dirhams TTC. © <?= date('Y') ?> Twins Sushi</p>
</div></footer>
<div class="mbar"><a class="btn btn-wa" href="<?= h($waB2B) ?>" target="_blank" rel="noopener"><?= $ICON['wa'] ?>Commander pour mon équipe</a></div>
<script defer src="/_vercel/insights/script.js"></script>
</body>
</html>
