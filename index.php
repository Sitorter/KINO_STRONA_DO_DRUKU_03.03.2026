<?php
$db = new mysqli('localhost', 'root', '', 'kino');
if ($db->connect_error) die("Błąd połączenia: " . $db->connect_error);

$sale = $db->query("SELECT * FROM sale");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wybierz seans – Kino</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h1>Wybierz seans</h1>

    <form id="filmForm" action="rezerwuj.php" method="get">
        <input type="hidden" name="sala" id="selectedSala" value="">

        <div class="film-cards">
            <?php while($film = $sale->fetch_assoc()): ?>
                <div class="film-card"
                     data-sala="<?= $film['id'] ?>"
                     onclick="selectFilm(this)">
                    <div class="film-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <div class="film-info">
                        <h3><?= htmlspecialchars($film['nazwa']) ?></h3>
                        <p><?= htmlspecialchars($film['film']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <button type="submit" class="btn-big" id="submitBtn" disabled>
            Przejdź do wyboru miejsc →
        </button>
    </form>
</div>

<script>
    function selectFilm(card) {
        document.querySelectorAll('.film-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');

        document.getElementById('selectedSala').value = card.dataset.sala;
        document.getElementById('submitBtn').disabled = false;
    }
</script>

</body>
</html>