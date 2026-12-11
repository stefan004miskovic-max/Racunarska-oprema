<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}
$uredjaj = $oprema->dohvatiOpremu($id);
if (!$uredjaj) {
    header('Location: index.php?poruka=' . urlencode('Tražena oprema nije pronađena.'));
    exit;
}
$greske = [];
$podaci = $uredjaj;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['naziv','kategorija','proizvodjac','model','serijski_broj','cena','kolicina'] as $polje) {
        $podaci[$polje] = trim($_POST[$polje] ?? '');
    }

    if ($podaci['naziv'] === '' || !preg_match('/^[\p{L}0-9 .-]{2,80}$/u', $podaci['naziv'])) {
        $greske[] = 'Naziv je obavezan (2–80 znakova).';
    }

    $kat = str_replace(' ', '', $podaci['kategorija']);
    if ($podaci['kategorija'] === '' || !ctype_alpha($kat)) {
        $greske[] = 'Kategorija sme da sadrži samo slova i razmake.';
    }

    if ($podaci['proizvodjac'] === '' || !preg_match('/^[\p{L}0-9 .-]{2,60}$/u', $podaci['proizvodjac'])) {
        $greske[] = 'Unesite ispravnog proizvođača.';
    }
    if ($podaci['model'] === '' || !preg_match('/^[\p{L}0-9 ._-]{1,60}$/u', $podaci['model'])) {
        $greske[] = 'Unesite ispravan model.';
    }
    if ($podaci['serijski_broj'] === '' || !ctype_alnum($podaci['serijski_broj'])) {
        $greske[] = 'Serijski broj mora sadržati samo slova i brojeve.';
    }
    if (!is_numeric($podaci['cena']) || (float)$podaci['cena'] <= 0) {
        $greske[] = 'Cena mora biti pozitivan broj.';
    }
    if (!ctype_digit($podaci['kolicina']) || (int)$podaci['kolicina'] < 1) {
        $greske[] = 'Količina mora biti ceo pozitivan broj.';
    }

    if (!$greske) {
        $podaci['cena'] = (float)$podaci['cena'];
        $podaci['kolicina'] = (int)$podaci['kolicina'];
        if ($oprema->izmeniOpremu($id, array_intersect_key($podaci, array_flip([
            'naziv','kategorija','proizvodjac','model','serijski_broj','cena','kolicina'
        ])))) {
            header('Location: index.php?poruka=' . urlencode('Podaci su uspešno izmenjeni.'));
            exit;
        }
        $greske[] = 'Izmena nije uspela.';
    }
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izmena opreme | TechInventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">▦</span> Tech<span>Inventory</span></a>
    <nav>
        <a href="index.php">Pregled opreme</a>
        <a href="dodavanje.php">Dodavanje opreme</a>
    </nav>
</header>
<main class="container form-container">
    <section class="intro">
        <div><p class="eyebrow">UREĐIVANJE ZAPISA</p><h1>Izmena opreme</h1><p class="muted">Promenite željene podatke i sačuvajte izmene.</p></div>
        <a class="button secondary" href="index.php">← Nazad na inventar</a>
    </section>
    <section class="panel form-panel">
        <?php if ($greske): ?>
            <div class="alert error"><ul><?php foreach ($greske as $greska): ?><li><?= h($greska) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-grid">
                <label>Naziv uređaja<input type="text" name="naziv" maxlength="80" value="<?= h($podaci['naziv']) ?>" required></label>
                <label>Kategorija
                    <select name="kategorija" required>
                        <option value="">Izaberite kategoriju</option>
                        <?php foreach (['Računar','Monitor','Procesor','Grafička kartica','Memorija','Periferija','Ostalo'] as $kat): ?>
                        <option value="<?= h($kat) ?>" <?= $podaci['kategorija'] === $kat ? 'selected' : '' ?>><?= h($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Proizvođač<input type="text" name="proizvodjac" maxlength="60" value="<?= h($podaci['proizvodjac']) ?>" required></label>
                <label>Model<input type="text" name="model" maxlength="60" value="<?= h($podaci['model']) ?>" required></label>
                <label>Serijski broj<input type="text" name="serijski_broj" maxlength="40" value="<?= h($podaci['serijski_broj']) ?>" required></label>
                <label>Cena (RSD)<input type="number" name="cena" min="0.01" step="0.01" value="<?= h($podaci['cena']) ?>" required></label>
                <label>Količina<input type="number" name="kolicina" min="1" step="1" value="<?= h($podaci['kolicina']) ?>" required></label>
            </div>
            <div class="form-actions"><a class="button secondary" href="index.php">Otkaži</a><button class="button" type="submit">Sačuvaj izmene</button></div>
        </form>
    </section>
</main>
</body>
</html>
