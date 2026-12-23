<?php
/* Lecture et écriture des données, mot de passe, photos. */

const DONNEES = __DIR__ . '/../donnees/';
const FICHIER = DONNEES . 'boutique.js';
const MOTDEPASSE = DONNEES . 'motdepasse.php';
const ESSAIS = DONNEES . 'essais.json';
const PHOTOS = __DIR__ . '/../images/produits/';
const PALETTES = [
    'argile' => ['Argile et pétrole', '#ead5ca', '#1f4a4d'],
    'bleu' => ['Bleu faïence', '#d3dfec', '#2b4a7f'],
    'prune' => ['Prune et rose poudré', '#edd9df', '#6a2f4d'],
    'noir' => ['Noir et blanc', '#e7e6e4', '#1a1a1a'],
];

function h($t): string { return htmlspecialchars((string) $t, ENT_QUOTES, 'UTF-8'); }
function argent(float $n): string { return number_format($n, 2, ',', ' ') . ' $'; }

function lire(): array
{
    $t = file_get_contents(FICHIER);
    return json_decode(substr($t, strpos($t, '{'), strrpos($t, '}') - strpos($t, '{') + 1), true, 512, JSON_THROW_ON_ERROR);
}

/** Relit, modifie et réécrit les données sous verrou. Garde les 20 dernières versions. */
function modifier(callable $changement): void
{
    $verrou = fopen(DONNEES . 'verrou.txt', 'c');
    if (!$verrou || !flock($verrou, LOCK_EX)) throw new RuntimeException('Le dossier « donnees » n’est pas accessible en écriture.');
    $b = lire();
    $changement($b);
    $json = json_encode($b, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    if (!is_dir(DONNEES . 'sauvegardes')) mkdir(DONNEES . 'sauvegardes');
    copy(FICHIER, DONNEES . 'sauvegardes/boutique-' . date('Y-m-d-His') . '.js');
    $anciennes = glob(DONNEES . 'sauvegardes/boutique-*.js');
    foreach (array_slice($anciennes, 0, max(0, count($anciennes) - 20)) as $f) unlink($f);
    $tmp = DONNEES . 'boutique.tmp';
    if (file_put_contents($tmp, "const BOUTIQUE = $json;\n") === false || !rename($tmp, FICHIER)) throw new RuntimeException('L’enregistrement a échoué.');
    flock($verrou, LOCK_UN);
}

/** « 12,99 $ », « 12.99 » ou « 12 » deviennent 12.99 ; null si ce n’est pas un prix. */
function prix(string $t): ?float
{
    $t = str_replace([' ', "\u{a0}", "\u{202f}", '$'], '', $t);
    return preg_match('/^\d{1,6}([.,]\d{1,2})?$/', $t) ? (float) str_replace(',', '.', $t) : null;
}

/** « Poêle à crêpes » devient « poele-a-crepes », avec un numéro si déjà pris. */
function identifiant(string $nom, array $pris): string
{
    $sans = strtr(mb_strtolower($nom), ['à'=>'a','â'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','î'=>'i','ï'=>'i','ô'=>'o','ö'=>'o','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','œ'=>'oe','æ'=>'ae']);
    $base = trim(substr(preg_replace('/[^a-z0-9]+/', '-', $sans), 0, 50), '-') ?: 'article';
    for ($id = $base, $n = 2; in_array($id, $pris, true); $n++) $id = "$base-$n";
    return $id;
}

/** Vérifie la photo, la réduit et l’enregistre sous un nom choisi par le serveur. */
function photo(array $f, string $id): string
{
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) throw new InvalidArgumentException('La photo est trop lourde.');
    if ($f['error'] !== UPLOAD_ERR_OK) throw new InvalidArgumentException('La photo ne s’est pas rendue. Essayez de nouveau.');
    $infos = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$infos[2] ?? 0] ?? null;
    if (!$ext || $infos[0] * $infos[1] > 40_000_000) throw new InvalidArgumentException('Choisissez une photo JPG, PNG ou WebP.');
    $nom = $id . '-' . bin2hex(random_bytes(4));
    if (function_exists('imagecreatefromstring')) {
        $src = @imagecreatefromstring(file_get_contents($f['tmp_name']));
        if (!$src) throw new InvalidArgumentException('Cette photo est illisible.');
        [$l, $ht] = [imagesx($src), imagesy($src)];
        $r = min(1, 1200 / max($l, $ht));
        [$nl, $nh] = [max(1, (int) ($l * $r)), max(1, (int) ($ht * $r))];
        $dst = imagecreatetruecolor($nl, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nl, $nh, $l, $ht);
        $nom .= '.jpg';
        $ok = imagejpeg($dst, PHOTOS . $nom, 85);
    } else {
        $nom .= ".$ext";
        $ok = move_uploaded_file($f['tmp_name'], PHOTOS . $nom);
    }
    if (!$ok) throw new RuntimeException('Le dossier « images/produits » n’est pas accessible en écriture.');
    return "images/produits/$nom";
}

/** Après 5 mauvais mots de passe, une minute d’attente. */
function bloque(): bool
{
    $e = is_file(ESSAIS) ? json_decode(file_get_contents(ESSAIS), true) : null;
    return $e && $e['nb'] >= 5 && time() - $e['quand'] < 60;
}
function noter_echec(): void
{
    $e = is_file(ESSAIS) ? json_decode(file_get_contents(ESSAIS), true) : null;
    $nb = $e && time() - $e['quand'] < 60 ? $e['nb'] + 1 : 1;
    file_put_contents(ESSAIS, json_encode(['nb' => $nb, 'quand' => time()]), LOCK_EX);
}
