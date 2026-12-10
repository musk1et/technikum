<?php include "templates/header.php"; ?>

<section class="card">
  <h2>Logowanie</h2>
  <form method="POST" action="login_kontroler.php">
    <label for="login">Login</label>
    <input type="text" id="login" name="login" required autofocus>
    <label for="haslo">Hasło</label>
    <input type="password" id="haslo" name="haslo" required>
    <button type="submit">Zaloguj</button>
  </form>
  <?php if (!empty($blad)): ?>
  <div class="alert alert-error"><?= htmlspecialchars($blad) ?></div>
  <?php endif; ?>
</section>

<?php include "templates/footer.php"; ?>
