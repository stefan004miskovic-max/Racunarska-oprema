<?php
require_once 'config.php';
$lista = $oprema->dohvatiSvuOpremu();
$broj = $oprema->brojUredjaja();
$vrednost = $oprema->ukupnaVrednost();

function h($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evidencija računarske opreme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">▦</span> Tech<span>Inventory</span></a>
    <nav>
        <a class="active" href="index.php">Pregled opreme</a>
        <a href="dodavanje.php">Dodavanje opreme</a>
    </nav>
</header>

<main class="container">
    <section class="intro">
        <div>
            <p class="eyebrow">UPRAVLJANJE INVENTAROM</p>
            <h1>Evidencija računarske opreme</h1>
            <p class="muted">Pregled i upravljanje uređajima u inventaru.</p>
        </div>
        <a class="button" href="dodavanje.php">＋ Dodaj opremu</a>
    </section>

    <section class="stats">
        <article class="stat-card">
            <span class="stat-label">Ukupno komada</span>
            <strong><?= $broj ?></strong>
            <span class="stat-note">Uređaja u inventaru</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Ukupna vrednost</span>
            <strong><?= number_format($vrednost, 2, ',', '.') ?> RSD</strong>
            <span class="stat-note">Vrednost svih evidentiranih komada</span>
        </article>
        <article class="stat-card">
            <span class="stat-label">Različitih stavki</span>
            <strong><?= count($lista) ?></strong>
            <span class="stat-note">Vrsta opreme u evidenciji</span>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Inventar opreme</h2>
                <p class="muted">Lista svih registrovanih uređaja</p>
            </div>
            <span class="count"><?= count($lista) ?> stavki</span>
        </div>

        <?php if (isset($_GET['poruka'])): ?>
            <div class="alert success"><?= h($_GET['poruka']) ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Naziv uređaja</th>
                        <th>Kategorija</th>
                        <th>Proizvođač / model</th>
                        <th>Serijski broj</th>
                        <th>Cena</th>
                        <th>Količina</th>
                        <th>Akcije</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($lista) > 0): ?>
                    <?php foreach ($lista as $uredjaj): ?>
                    <tr>
                        <td class="device-name"><?= h($uredjaj['naziv']) ?></td>
                        <td><span class="tag"><?= h($uredjaj['kategorija']) ?></span></td>
                        <td><?= h($uredjaj['proizvodjac']) ?> <?= h($uredjaj['model']) ?></td>
                        <td><?= h($uredjaj['serijski_broj']) ?></td>
                        <td><?= number_format((float)$uredjaj['cena'], 2, ',', '.') ?> RSD</td>
                        <td><?= (int)$uredjaj['kolicina'] ?></td>
                        <td class="actions">
                            <a class="action-link" href="izmena.php?id=<?= (int)$uredjaj['id'] ?>">Izmeni</a>
                            <a class="action-link delete" href="brisanje.php?id=<?= (int)$uredjaj['id'] ?>"
                               onclick="return confirm('Da li ste sigurni da želite da obrišete ovu stavku?')">Obriši</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty">Još nema unete opreme. Dodajte prvu stavku.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <p class="footer-note">TechInventory · Školski projekat iz PHP-a i MySQL-a</p>
</main>
</body>
</html>
