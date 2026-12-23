<?php
/* Page de gestion de la boutique : produits, prix, photos et réglages. */
require __DIR__ . '/fonctions.php';

$https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
session_name('econoplus');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => $https]);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: frame-ancestors 'none'");

$_SESSION['jeton'] ??= bin2hex(random_bytes(32));
$nouvelle = !is_file(MOTDEPASSE);
$ouvert = !$nouvelle && !empty($_SESSION['ok']);
$erreur = '';
$saisie = null;

function aller(string $ou, string $message = ''): never
{
    if ($message) $_SESSION['message'] = $message;
    header("Location: index.php$ou", true, 303);
    exit;
}
function champ(string $nom, int $max = 200): string
{
    $v = $_POST[$nom] ?? '';
    return mb_substr(trim(is_string($v) ? $v : ''), 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = champ('action');
    $jeton = $_POST['jeton'] ?? '';
    try {
        if (!$_POST) throw new InvalidArgumentException('L’envoi était trop lourd. Choisissez une photo plus petite.');
        if (!is_string($jeton) || !hash_equals($_SESSION['jeton'], $jeton)) throw new InvalidArgumentException('La page était ouverte depuis trop longtemps. Essayez de nouveau.');

        if ($action === 'creer' && $nouvelle) {
            $mdp = is_string($_POST['mdp'] ?? null) ? $_POST['mdp'] : '';
            if (mb_strlen($mdp) < 10) throw new InvalidArgumentException('Le mot de passe doit avoir au moins 10 caractères.');
            if ($mdp !== ($_POST['mdp2'] ?? '')) throw new InvalidArgumentException('Les deux mots de passe ne sont pas pareils.');
            if (!@file_put_contents(MOTDEPASSE, '<?php return ' . var_export(password_hash($mdp, PASSWORD_DEFAULT), true) . ";\n", LOCK_EX)) throw new RuntimeException('Le dossier « donnees » n’est pas accessible en écriture.');
            session_regenerate_id(true);
            $_SESSION['ok'] = true;
            aller('', 'Mot de passe créé. Bienvenue !');
        }
        if ($action === 'connexion' && !$nouvelle) {
            if (bloque()) throw new InvalidArgumentException('Trop d’essais. Attendez une minute.');
            if (!password_verify(is_string($_POST['mdp'] ?? null) ? $_POST['mdp'] : '', require MOTDEPASSE)) {
                noter_echec();
                throw new InvalidArgumentException('Mot de passe incorrect.');
            }
            @unlink(ESSAIS);
            session_regenerate_id(true);
            $_SESSION['ok'] = true;
            aller('');
        }
        if (!$ouvert) aller('');
        if ($action === 'deconnexion') { session_destroy(); aller(''); }

        if ($action === 'produit') {
            $id = champ('id');
            $details = array_values(array_filter(array_map('trim', explode("\n", champ('details', 2000)))));
            $saisie = ['id' => $id, 'nom' => champ('nom', 80), 'info' => champ('info', 120), 'prix' => champ('prix', 20), 'rayon' => champ('rayon'), 'details' => $details, 'visible' => isset($_POST['visible']), 'vedette' => isset($_POST['vedette'])];
            $montant = prix($saisie['prix']);
            $nouveauRayon = champ('nouveau_rayon', 40);
            if ($saisie['nom'] === '') throw new InvalidArgumentException('Donnez un nom au produit.');
            if ($montant === null) throw new InvalidArgumentException('Le prix n’est pas valide. Exemple : 12,99');
            if ($saisie['rayon'] === '+' && $nouveauRayon === '') throw new InvalidArgumentException('Donnez un nom au nouveau rayon.');
            $fichier = $_FILES['photo'] ?? null;
            $avecPhoto = $fichier && is_int($fichier['error']) && $fichier['error'] !== UPLOAD_ERR_NO_FILE;
            if ($id === '' && !$avecPhoto) throw new InvalidArgumentException('Ajoutez une photo du produit.');

            modifier(function (array &$b) use ($id, $saisie, $montant, $nouveauRayon, $fichier, $avecPhoto) {
                $place = $id === '' ? null : array_search($id, array_column($b['produits'], 'id'), true);
                if ($place === false) throw new InvalidArgumentException('Ce produit n’existe plus.');
                $p = $place === null ? ['id' => identifiant($saisie['nom'], array_column($b['produits'], 'id'))] : $b['produits'][$place];
                $rayon = $saisie['rayon'];
                if ($rayon === '+') {
                    $rayon = identifiant($nouveauRayon, array_column($b['rayons'], 'id'));
                    $b['rayons'][] = ['id' => $rayon, 'nom' => $nouveauRayon];
                } elseif (!in_array($rayon, array_column($b['rayons'], 'id'), true)) throw new InvalidArgumentException('Choisissez un rayon.');
                if ($avecPhoto) $p = array_merge($p, ['image' => photo($fichier, $p['id']), 'photo' => true]);
                $p = array_merge($p, $saisie, ['id' => $p['id'], 'prix' => $montant, 'rayon' => $rayon]);
                if ($place === null) array_unshift($b['produits'], $p); else $b['produits'][$place] = $p;
            });
            aller('', "« {$saisie['nom']} » est enregistré.");
        }
        if ($action === 'supprimer') {
            $id = champ('id');
            modifier(function (array &$b) use ($id) { $b['produits'] = array_values(array_filter($b['produits'], fn($p) => $p['id'] !== $id)); });
            aller('', 'Le produit est supprimé.');
        }
        if ($action === 'reglages') {
            [$l, $g, $pal] = [prix(champ('livraison')), prix(champ('gratuite') ?: '0'), champ('palette')];
            if ($l === null || $g === null) throw new InvalidArgumentException('Un des montants n’est pas valide. Exemple : 9,99');
            if (!isset(PALETTES[$pal])) throw new InvalidArgumentException('Choisissez des couleurs.');
            modifier(function (array &$b) use ($l, $g, $pal) { $b = array_merge($b, ['livraison' => $l, 'gratuiteDes' => $g, 'palette' => $pal]); });
            aller('?reglages', 'Les réglages sont enregistrés.');
        }
        aller('');
    } catch (InvalidArgumentException | RuntimeException $e) {
        $erreur = $e->getMessage();
    }
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
$jeton = '<input type="hidden" name="jeton" value="' . h($_SESSION['jeton']) . '">';
$b = $ouvert ? lire() : null;
$vue = 'liste';
if ($saisie || isset($_GET['produit'])) {
    $vue = 'produit';
    $id = $saisie['id'] ?? (is_string($_GET['produit']) ? $_GET['produit'] : '');
    $actuel = $ouvert ? (array_values(array_filter($b['produits'], fn($x) => $x['id'] === $id))[0] ?? null) : null;
    $p = array_merge(['id' => '', 'nom' => '', 'info' => '', 'prix' => '', 'rayon' => '', 'details' => [], 'visible' => true, 'vedette' => false, 'image' => '', 'photo' => false], $actuel ?? [], $saisie ?? []);
    if (is_float($p['prix']) || is_int($p['prix'])) $p['prix'] = number_format($p['prix'], 2, ',', '');
} elseif (isset($_GET['reglages'])) $vue = 'reglages';
?>
<!DOCTYPE html>
<html lang="fr-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<title>Gestion | Écono +</title>
<link rel="icon" href="../images/favicon.svg">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&display=swap">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<?php if (!$ouvert): ?>
<main class="porte">
  <h1>Écono + <small>Gestion de la boutique</small></h1>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif ?>
  <form method="post"><?= $jeton ?>
  <?php if ($nouvelle): ?>
    <p>Première visite : choisissez le mot de passe qui protégera cette page.</p>
    <input type="hidden" name="action" value="creer">
    <label for="mdp">Mot de passe (10 caractères ou plus)</label><input id="mdp" name="mdp" type="password" minlength="10" required autocomplete="new-password">
    <label for="mdp2">Encore une fois</label><input id="mdp2" name="mdp2" type="password" minlength="10" required autocomplete="new-password">
    <button class="btn">Créer le mot de passe</button>
  <?php else: ?>
    <input type="hidden" name="action" value="connexion">
    <label for="mdp">Mot de passe</label><input id="mdp" name="mdp" type="password" required autofocus autocomplete="current-password">
    <button class="btn">Entrer</button>
  <?php endif ?>
  </form>
</main>
<?php else: ?>
<header>
  <a class="logo" href="index.php">Écono +</a>
  <nav><a href="index.php"<?= $vue !== 'reglages' ? ' aria-current="page"' : '' ?>>Produits</a><a href="?reglages"<?= $vue === 'reglages' ? ' aria-current="page"' : '' ?>>Réglages</a><a href="../index.html" target="_blank">Voir le site</a></nav>
  <form method="post"><?= $jeton ?><button class="lien" name="action" value="deconnexion">Quitter</button></form>
</header>
<main>
  <?php if ($message): ?><p class="ok" role="status"><?= h($message) ?></p><?php endif ?>
  <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif ?>

<?php if ($vue === 'liste'): $noms = array_column($b['rayons'], 'nom', 'id'); ?>
  <div class="haut"><h1>Vos produits</h1><a class="btn" href="?produit">Ajouter un produit</a></div>
  <label for="cherche">Chercher un produit</label><input id="cherche" type="search" autocomplete="off">
  <ul id="liste">
  <?php foreach ($b['produits'] as $x): ?>
    <li data-nom="<?= h($x['nom'] . ' ' . ($noms[$x['rayon']] ?? '')) ?>"><a href="?produit=<?= h($x['id']) ?>">
      <img src="../<?= h($x['image']) ?>" alt="" loading="lazy" class="<?= $x['photo'] ? 'photo' : '' ?>">
      <span><b><?= h($x['nom']) ?></b><small><?= h($noms[$x['rayon']] ?? '') ?><?= $x['vedette'] ? ', en vedette' : '' ?><?= $x['visible'] ? '' : ', caché' ?></small></span>
      <strong><?= argent($x['prix']) ?></strong><em>Modifier</em></a></li>
  <?php endforeach ?>
  </ul>
  <p id="rien" hidden>Aucun produit ne correspond.</p>

<?php elseif ($vue === 'produit'): ?>
  <h1><?= $p['id'] ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
  <form method="post" enctype="multipart/form-data" id="formulaire"><?= $jeton ?>
    <input type="hidden" name="action" value="produit"><input type="hidden" name="id" value="<?= h($p['id']) ?>">
    <div class="deux">
      <div class="zone"><img id="apercu" src="<?= $p['image'] ? '../' . h($p['image']) : '' ?>" alt=""<?= $p['image'] ? '' : ' hidden' ?>>
        <label for="photo" class="btn clair"><?= $p['image'] ? 'Changer la photo' : 'Choisir une photo' ?></label>
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
        <small>Une photo carrée, sur fond clair, donne le plus beau résultat.</small></div>
      <div>
        <label for="nom">Nom du produit</label><input id="nom" name="nom" required maxlength="80" value="<?= h($p['nom']) ?>" placeholder="Casserole émaillée">
        <label for="prix">Prix</label><div class="argent"><input id="prix" name="prix" required inputmode="decimal" value="<?= h($p['prix']) ?>" placeholder="12,99"><span>$</span></div>
        <label for="rayon">Rayon</label><select id="rayon" name="rayon" required><option value="">Choisir…</option>
          <?php foreach ($b['rayons'] as $r): ?><option value="<?= h($r['id']) ?>"<?= $r['id'] === $p['rayon'] ? ' selected' : '' ?>><?= h($r['nom']) ?></option><?php endforeach ?>
          <option value="+"<?= $p['rayon'] === '+' ? ' selected' : '' ?>>Créer un nouveau rayon…</option></select>
        <div id="autre"<?= $p['rayon'] === '+' ? '' : ' hidden' ?>><label for="nouveau_rayon">Nom du nouveau rayon</label><input id="nouveau_rayon" name="nouveau_rayon" maxlength="40" value="<?= h($_POST['nouveau_rayon'] ?? '') ?>"></div>
        <label for="info">Courte description (facultatif)</label><input id="info" name="info" maxlength="120" value="<?= h($p['info']) ?>" placeholder="4 litres, avec couvercle">
        <label for="details">Détails, un par ligne (facultatif)</label><textarea id="details" name="details" rows="4"><?= h(implode("\n", $p['details'])) ?></textarea>
        <label class="case"><input type="checkbox" name="visible"<?= $p['visible'] ? ' checked' : '' ?>> Afficher sur le site</label>
        <label class="case"><input type="checkbox" name="vedette"<?= $p['vedette'] ? ' checked' : '' ?>> Mettre en vedette à l’accueil</label>
      </div>
    </div>
    <div class="bas"><button class="btn">Enregistrer</button><a href="index.php">Annuler</a></div>
  </form>
  <?php if ($p['id']): ?><form method="post" id="supprimer" data-nom="<?= h($p['nom']) ?>"><?= $jeton ?><input type="hidden" name="id" value="<?= h($p['id']) ?>"><button class="lien rouge" name="action" value="supprimer">Supprimer ce produit</button></form><?php endif ?>

<?php else: ?>
  <h1>Réglages</h1>
  <form method="post"><?= $jeton ?><input type="hidden" name="action" value="reglages">
    <fieldset><legend>Couleurs du site</legend><div class="palettes">
    <?php foreach (PALETTES as $cle => [$nom, $c1, $c2]): ?>
      <label><input type="radio" name="palette" value="<?= $cle ?>"<?= $cle === $b['palette'] ? ' checked' : '' ?>><i style="background:linear-gradient(90deg,<?= $c1 ?> 62%,<?= $c2 ?> 62%)"></i><?= h($nom) ?></label>
    <?php endforeach ?></div></fieldset>
    <label for="livraison">Frais de livraison</label><div class="argent"><input id="livraison" name="livraison" required inputmode="decimal" value="<?= h(number_format($b['livraison'], 2, ',', '')) ?>"><span>$</span></div>
    <label for="gratuite">Livraison gratuite à partir de (0 pour jamais)</label><div class="argent"><input id="gratuite" name="gratuite" inputmode="decimal" value="<?= h(number_format($b['gratuiteDes'], 2, ',', '')) ?>"><span>$</span></div>
    <div class="bas"><button class="btn">Enregistrer</button></div>
  </form>
<?php endif ?>
</main>
<script src="admin.js"></script>
<?php endif ?>
</body>
</html>
