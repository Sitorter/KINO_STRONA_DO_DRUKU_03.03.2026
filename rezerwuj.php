<?php
$db = new mysqli('localhost', 'root', '', 'kino');
if ($db->connect_error) die("Błąd połączenia: " . $db->connect_error);

$sala_id = (int)($_GET['sala'] ?? 0);
$row = $db->query("SELECT * FROM sale WHERE id = $sala_id")->fetch_assoc();
if (!$row) die("Nieprawidłowa sala");

$sala = $row;

$miejsca = $db->query("SELECT numer, status, rzad FROM miejsca WHERE sala_id = $sala_id ORDER BY numer");
$stan = [];
while ($m = $miejsca->fetch_assoc()) {
    $stan[$m['numer']] = ['status' => $m['status'], 'rzad' => $m['rzad']];
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sala['nazwa']) ?> – Rezerwacja miejsc</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h1><?= htmlspecialchars($sala['nazwa']) ?> – <?= htmlspecialchars($sala['film']) ?></h1>

    <div class="ekran">EKRAN</div>

    <div class="sala">
        <?php for ($r = 1; $r <= 10; $r++): ?>
            <div class="rzad">
                <div class="rzad-label">Rząd <?= $r ?></div>
                <?php for ($m = 1; $m <= 13; $m++):
                    $numer = ($r-1)*13 + $m;
                    $info = $stan[$numer] ?? ['status' => 'wolne'];
                    $klasa = $info['status'] === 'zajete' ? 'zajete' : 'wolne';
                    ?>
                    <div class="miejsce <?= $klasa ?>"
                         data-numer="<?= $numer ?>"
                         data-rzad="<?= $r ?>"
                         data-msc="<?= $m ?>">
                        <?= $m ?>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endfor; ?>
    </div>

    <div class="actions">
        <button id="rezBtn" type="button" onclick="goToTicket()" disabled>
            <i class="fas fa-ticket-alt"></i> Przejdź do biletu
        </button>
        <a id="btnPrw" href="index.php"> <- STRONA GLOWNA</a>
    </div>
</div>

<form id="frm" action="bilet.php" method="post" style="display:none;">
    <input type="hidden" name="sala" value="<?= $sala_id ?>">
    <input type="hidden" name="miejsca" id="miejsca">

</form>



<script>
    let isDragging = false;
    let startWasSelected = false;

    function updateButton() {
        const btn = document.getElementById('rezBtn');
        if (btn) {
            btn.disabled = document.querySelectorAll('.wybrane').length === 0;
        }
    }

    function handleMouseDown(e) {
        const el = e.target.closest('.miejsce');
        if (!el || el.classList.contains('zajete')) return;

        e.preventDefault();
        isDragging = true;

        startWasSelected = el.classList.contains('wybrane');

        if (startWasSelected) {
            el.classList.remove('wybrane');
        } else {
            el.classList.add('wybrane');
        }

        updateButton();
    }

    function handleMouseOver(e) {
        if (!isDragging) return;

        const el = e.target.closest('.miejsce');
        if (!el || el.classList.contains('zajete')) return;

        if (startWasSelected) {
            el.classList.remove('wybrane');
        } else {
            el.classList.add('wybrane');
        }

        updateButton();
    }

    function handleMouseUp() {
        isDragging = false;
        startWasSelected = false;
    }

    function goToTicket() {
        const selected = [];
        document.querySelectorAll('.wybrane').forEach(el => {
            selected.push(`${el.dataset.rzad}-${el.dataset.msc}`);
        });

        if (selected.length === 0) {
            alert('Nie wybrano żadnego miejsca!');
            return;
        }

        document.getElementById('miejsca').value = selected.join(',');
        document.getElementById('frm').submit();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sala = document.querySelector('.sala');
        if (sala) {
            sala.addEventListener('mousedown', handleMouseDown);
            sala.addEventListener('mouseover', handleMouseOver);
            document.addEventListener('mouseup', handleMouseUp);
            sala.addEventListener('selectstart', e => e.preventDefault());
        }
        updateButton();
    });
</script>

</body>
</html>