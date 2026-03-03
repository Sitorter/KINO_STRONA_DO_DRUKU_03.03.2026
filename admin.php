<?php
// admin.php
$db = new mysqli('localhost', 'root', '', 'kino');
if ($db->connect_error) die("Błąd połączenia: " . $db->connect_error);

// Akcja: anuluj pojedyncze miejsce
if (isset($_GET['anuluj_miejsce'])) {
    $id_miejsca = (int)$_GET['anuluj_miejsce'];
    $db->query("UPDATE miejsca SET status = 'wolne' WHERE id = $id_miejsca");
    header("Location: admin.php?info=anulowano_miejsce");
    exit;
}

// Akcja: anuluj wszystkie miejsca w sali
if (isset($_GET['anuluj_sale'])) {
    $sala_id = (int)$_GET['anuluj_sale'];
    $db->query("UPDATE miejsca SET status = 'wolne' WHERE sala_id = $sala_id");
    header("Location: admin.php?info=anulowano_sale");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admina – Zarządzanie rezerwacjami</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-panel {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }
        th, td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background: #1976d2;
            color: white;
        }
        tr:hover {
            background: #f5faff;
        }
        .btn-anuluj {
            background: #e53935;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-anuluj:hover {
            background: #c62828;
        }
        .btn-anuluj-sala {
            background: #ef6c00;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin: 0.8rem 0;
            font-weight: bold;
        }
        .info-box {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 8px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>

<div class="container admin-panel">
    <h1>Panel administracyjny</h1>
    <p style="text-align:center; color:#555; margin-bottom:2rem;">
        Zarządzanie rezerwacjami – anulowanie miejsc i sal
    </p>

    <?php if (isset($_GET['info'])): ?>
        <div class="info-box">
            <?php
            if ($_GET['info'] === 'anulowano_miejsce') echo "Pojedyncze miejsce zostało anulowane.";
            if ($_GET['info'] === 'anulowano_sale')   echo "Wszystkie miejsca w wybranej sali zostały anulowane.";
            ?>
        </div>
    <?php endif; ?>

    <?php
    $sale = $db->query("SELECT id, nazwa, film FROM sale ORDER BY id");
    while ($s = $sale->fetch_assoc()):
        $sala_id = $s['id'];

        // Ile zajętych w tej sali
        $zajete = $db->query("SELECT COUNT(*) AS cnt FROM miejsca WHERE sala_id = $sala_id AND status = 'zajete'")->fetch_assoc()['cnt'];
        $wszystkie = 130; // stałe 10×13
        $wolne = $wszystkie - $zajete;
        ?>

        <h2 style="margin-top:2.5rem;">
            <?= htmlspecialchars($s['nazwa']) ?> – <?= htmlspecialchars($s['film']) ?>
            <small style="color:#555; font-size:0.95rem;">
                (zajęte: <strong><?= $zajete ?></strong> / wolne: <strong><?= $wolne ?></strong>)
            </small>
        </h2>

        <a href="?anuluj_sale=<?= $sala_id ?>"
           class="btn-anuluj-sala"
           onclick="return confirm('Na pewno anulować WSZYSTKIE rezerwacje w tej sali?');">
            Anuluj wszystkie rezerwacje w tej sali
        </a>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Rząd</th>
                <th>Miejsce</th>
                <th>Numer globalny</th>
                <th>Akcja</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $rez = $db->query("
          SELECT id, rzad, numer 
          FROM miejsca 
          WHERE sala_id = $sala_id 
            AND status = 'zajete' 
          ORDER BY rzad, numer
        ");

            if ($rez->num_rows === 0): ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:#777; padding:2rem;">
                        Brak aktywnych rezerwacji w tej sali
                    </td>
                </tr>
            <?php else:
                while ($row = $rez->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['rzad'] ?></td>
                        <td><?= ($row['numer'] - (($row['rzad']-1)*13)) ?></td>
                        <td><?= $row['numer'] ?></td>
                        <td>
                            <a href="?anuluj_miejsce=<?= $row['id'] ?>"
                               class="btn-anuluj"
                               onclick="return confirm('Anulować to miejsce?');">
                                Anuluj
                            </a>
                        </td>
                    </tr>
                <?php endwhile;
            endif; ?>
            </tbody>
        </table>

    <?php endwhile; ?>

    <div style="text-align:center; margin-top:3rem;">
        <a href="index.php" style="color:#1976d2; font-weight:bold; text-decoration:none;">
            ← Wróć do strony głównej
        </a>
    </div>
</div>

</body>
</html>
