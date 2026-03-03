<?php
$db = new mysqli('localhost', 'root', '', 'kino');
if ($db->connect_error) die("Błąd połączenia: " . $db->connect_error);

$sala_id = (int)($_POST['sala'] ?? 0);
$wybrane_str = trim($_POST['miejsca'] ?? '');

if ($wybrane_str === '') {
    die("Nie wybrano żadnych miejsc.");
}

$wybrane_pairs = explode(',', $wybrane_str);
$wybrane_numery = [];

// Przeliczamy na numery wewnętrzne
foreach ($wybrane_pairs as $pair) {
    [$rzad, $msc] = explode('-', trim($pair));
    $rzad = (int)$rzad;
    $msc  = (int)$msc;
    $numer = ($rzad - 1) * 13 + $msc;
    $wybrane_numery[] = $numer;
}

// ZAPISUJEMY rezerwację TYLKO jeśli naciśnięto "zatwierdź"
$justConfirmed = false;
if (isset($_POST['zatwierdz'])) {
    foreach ($wybrane_numery as $nr) {
        $db->query("UPDATE miejsca SET status = 'zajete' WHERE sala_id = $sala_id AND numer = $nr");
    }
    $justConfirmed = true;
}

$sala = $db->query("SELECT * FROM sale WHERE id = $sala_id")->fetch_assoc();

// Do rysowania sali (aktualny stan bazy)
$miejsca_info = $db->query("SELECT numer, status, rzad FROM miejsca WHERE sala_id = $sala_id");
$stan = [];
while ($m = $miejsca_info->fetch_assoc()) {
    $stan[$m['numer']] = ['status' => $m['status'], 'rzad' => $m['rzad']];
}

// Grupowanie wybranych (do wyświetlenia)
$grupy = [];
foreach ($wybrane_pairs as $pair) {
    [$rzad, $msc] = explode('-', trim($pair));
    $grupy[(int)$rzad][] = (int)$msc;
}
foreach ($grupy as &$lista) sort($lista);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Bilet – <?= htmlspecialchars($sala['nazwa'] ?? 'Seans') ?></title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Jeśli właśnie zatwierdzono → od razu drukuj
        window.onload = function() {
            <?php if ($justConfirmed): ?>
            window.print();
            <?php endif; ?>
        };
    </script>
</head>
<body>

<div class="container bilet">
    <h1><?= htmlspecialchars($sala['nazwa']) ?> – <?= htmlspecialchars($sala['film']) ?></h1>

    <h2>Twoje miejsca:</h2>

    <div class="wybrane-grupy">
        <?php foreach ($grupy as $rzad => $miejsca): ?>
            <div class="grupa-rzedu">
                Rząd <?= $rzad ?> – miejsca <?= implode(', ', $miejsca) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="ekran">EKRAN</div>

    <div class="sala">
        <?php for ($r = 1; $r <= 10; $r++): ?>
            <div class="rzad">
                <div class="rzad-label">Rząd <?= $r ?></div>
                <?php for ($m = 1; $m <= 13; $m++):
                    $numer = ($r-1)*13 + $m;
                    $info = $stan[$numer] ?? ['status' => 'wolne'];
                    $klasa = $info['status'] === 'zajete' ? 'zajete' : 'wolne';
                    if (in_array($m, $grupy[$r] ?? [])) $klasa = 'twoje';
                    ?>
                    <div class="miejsce <?= $klasa ?>"><?= $m ?></div>
                <?php endfor; ?>
            </div>
        <?php endfor; ?>
    </div>

    <?php if (!$justConfirmed): ?>
        <div class="noprint actions" style="margin-top: 2.5rem; text-align: center;">
            <form method="post">
                <input type="hidden" name="sala" value="<?= $sala_id ?>">
                <input type="hidden" name="miejsca" value="<?= htmlspecialchars($wybrane_str) ?>">
                <button type="submit" name="zatwierdz">
                    <i class="fas fa-print"></i> Drukuj i zatwierdź rezerwację
                </button>
            </form>

            <a href="rezerwuj.php?sala=<?= $sala_id ?>" class="back-link" style="margin-left: 2rem;">
                ← Wróć i zmień wybór
            </a>
        </div>
    <?php else: ?>
        <div class="noprint" style="margin-top: 2rem; text-align: center; color: #555; font-size: 0.95rem;">
            Rezerwacja zatwierdzona. Możesz zamknąć to okno lub wrócić do strony głównej.
            <br><br>
            <a href="index.php" class="back-link">← Strona główna</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>