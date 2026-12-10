<?php
if (!isset($_SESSION)) { header("Location: kontroler.php"); exit; } // wejście bezpośrednio do widoku
$spalanie = $spalanie ?? null;
$blad = $blad ?? "";
include "templates/header.php";
?>

<section class="card">
  <h2>Obliczanie spalania paliwa</h2>
  <?php if ($_SESSION["rola"] !== "menedzer"): ?>
  <p class="hint">Jako pracownik możesz obliczać trasy do <?= LIMIT_KM_PRACOWNIK ?> km.</p>
  <?php endif; ?>
  <form method="POST" action="kontroler.php">
    <label for="litry">Zużyte paliwo (litry)</label>
    <input type="number" id="litry" name="litry" step="any" min="0.01" required>
    <label for="kilometry">Przejechane kilometry</label>
    <input type="number" id="kilometry" name="kilometry" step="any" min="0.01" required>
    <button type="submit">Oblicz spalanie</button>
  </form>
  <?php if ($blad != ""): ?>
  <div class="alert alert-error"><?= htmlspecialchars($blad) ?></div>
  <?php endif; ?>
  <?php if ($spalanie !== null): ?>
  <div class="result">
    Średnie spalanie wynosi:<br>
    <strong><?= number_format($spalanie, 2, ",", " ") ?> l/100 km</strong>
  </div>
  <?php endif; ?>
</section>

<?php include "templates/footer.php"; ?>
