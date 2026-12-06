<?php require 'config.php';

$error = '';
$ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if ($mysqli->multi_query($sql)) {
        // odbierz wszystkie wyniki (obsługa wielu zapytań)
        do {
            if ($r = $mysqli->store_result()) { $r->free(); }
        } while ($mysqli->more_results() && $mysqli->next_result());
    }

    if ($mysqli->errno) {
        $error = $mysqli->error;
    } else {
        $ok = 'Konto założone. Możesz się zalogować.';
    }
}

include 'header.php';
?>
<div class="auth">
  <div class="card">
    <h1>Załóż konto</h1>
    <?php if ($error): ?><div class="msg err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="msg ok"><?= $ok ?></div><?php endif; ?>
    <form method="post">
      <label>Nazwa użytkownika</label>
      <input name="username" autofocus autocomplete="off">
      <label>Hasło</label>
      <input name="password" type="password" autocomplete="off">
      <button class="btn" type="submit">Utwórz konto</button>
    </form>
    <div class="switch">Masz już konto? <a href="login.php">Zaloguj się</a></div>
  </div>
</div>
<?php include 'footer.php'; ?>
