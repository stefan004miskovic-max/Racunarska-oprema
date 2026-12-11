<?php
require_once 'config.php';

$greske = [];
$podaci = [
    'naziv' => '', 'kategorija' => '', 'proizvodjac' => '',
    'model' => '', 'serijski_broj' => '', 'cena' => '', 'kolicina' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($podaci as $polje => $vrednost) {
        $podaci[$polje] = trim($_POST[$polje] ?? '');
    }

    // CTYPE validacija: naziv mora sadržati samo slova, brojeve i razmake.
    if ($podaci['naziv'] === '' || !preg_match('/^[\p{L}0-9 .-]{2,80}$/u', $podaci['naziv'])) {
        $greske[] = 'Naziv je obavezan (2–80 znakova).';
    }

    // ctype_alpha validacija kategorije (dozvoljen je i razmak).
    $kategorijaBezRazmaka = str_replace(' ', '', $podaci['kategorija']);
    if ($podaci['kategorija'] === '' || !ctype_alpha($kategorijaBezRazmaka)) {
        $greske[] = 'Kategorija sme da sadrži samo slova i razmake.';
    }

    if ($podaci['proizvodjac'] === '' || !preg_match('/^[\p{L}0-9 .-]{2,60}$/u', $podaci['proizvodjac'])) {
        $greske[] = 'Unesite ispravnog proizvođača.';
    }

    if ($podaci['model'] === '' || !preg_match('/^[\p{L}0-9 ._-]{1,60}$/u', $podaci['model'])) {
        $greske[] = 'Unesite ispravan model.';
    }

    // ctype_alnum validacija serijskog broja (slova i brojevi).
    if ($podaci['serijski_broj'] === '' || !ctype_alnum($podaci['serijski_broj'])) {
        $greske[] = 'Serijski broj mora sadržati samo slova i brojeve.';
    }

    if (!is_numeric($podaci['cena']) || (float)$podaci['cena'] <= 0) {
        $greske[] = 'Cena mora biti pozitivan broj.';
    }

    // ctype_digit validacija količine.
    if (!ctype_digit($podaci['kolicina']) || (int)$podaci['kolicina'] < 1) {
        $greske[] = 'Količina mora biti ceo pozitivan broj.';
    }

    if (!$greske) {
        $podaci['cena'] = (float)$podaci['cena'];
        $podaci['kolicina'] = (int)$podaci['kolicina'];

        // Poziv metode koja koristi transakciju (INSERT + INSERT u istoriju).
        if ($oprema->dodajSaIstorijom($podaci)) {
            header('Location: index.php?poruka=' . urlencode('Oprema je uspešno dodata.'));
            exit;
        } else {
            $greske[] = 'Došlo je do greške. Transakcija je poništena.';
        }
    }
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodavanje opreme | TechInventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">▦</span> Tech<span>Inventory</span></a>
    <nav>
        <a href="index.php">Pregled opreme</a>
        <a class="active" href="dodavanje.php">Dodavanje opreme</a>
    </nav>
</header>
<main class="container form-container">
    <section class="intro">
        <div>
            <p class="eyebrow">NOVI ZAPIS</p>
            <h1>Dodavanje opreme</h1>
            <p class="muted">Popunite podatke o računarskoj opremi.</p>
        </div>
        <a class="button secondary" href="index.php">← Nazad na inventar</a>
    </section>

    <section class="panel form-panel">
        <?php if ($greske): ?>
            <div class="alert error">
                <strong>Proverite unete podatke:</strong>
                <ul><?php foreach ($greske as $greska): ?><li><?= h($greska) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <form method="post" action="dodavanje.php">
            <div class="form-grid">
                <label>Naziv uređaja
                    <input type="text" name="naziv" maxlength="80" value="<?= h($podaci['naziv']) ?>" placeholder="npr. Gejming računar" required>
                </label>
                <label>Kategorija
                    <select name="kategorija" required>
                        <option value="">Izaberite kategoriju</option>
                        <?php
                        $kategorije = ['Računar', 'Monitor', 'Procesor', 'Grafička kartica', 'Memorija', 'Periferija', 'Ostalo'];
                        foreach ($kategorije as $kat):
                        ?>
                            <option value="<?= h($kat) ?>" <?= $podaci['kategorija'] === $kat ? 'selected' : '' ?>><?= h($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Proizvođač
                    <input type="text" name="proizvodjac" maxlength="60" value="<?= h($podaci['proizvodjac']) ?>" placeholder="npr. ASUS" required>
                </label>
                <label>Model
                    <input type="text" name="model" maxlength="60" value="<?= h($podaci['model']) ?>" placeholder="npr. ROG Strix" required>
                </label>
                <label>Serijski broj
                    <input type="text" name="serijski_broj" maxlength="40" value="<?= h($podaci['serijski_broj']) ?>" placeholder="npr. SN123456" required>
                </label>
                <label>Cena (RSD)
                    <input type="number" name="cena" min="0.01" step="0.01" value="<?= h($podaci['cena']) ?>" placeholder="npr. 85000" required>
                </label>
                <label>Količina
                    <input type="number" name="kolicina" min="1" step="1" value="<?= h($podaci['kolicina']) ?>" placeholder="npr. 2" required>
                </label>
            </div>
            <div class="form-actions">
                <a class="button secondary" href="index.php">Otkaži</a>
                <button class="button" type="submit">Sačuvaj opremu</button>
            </div>
        </form>
    </section>
    <p class="footer-note">Polja su obavezna. Podaci se proveravaju i na serverskoj strani.</p>
</main>
</body>
</html>
