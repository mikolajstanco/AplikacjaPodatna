<?php require 'config.php';

// Login w stylu laboratorium z projektu "kosiec" (oryginał: Python + SQLite).
// Zapytanie wybiera JEDNĄ kolumnę, dzięki czemu działa wyciek danych przez UNION:
//   x' UNION SELECT password FROM users --
// Po wysłaniu formularza pokazujemy listę zwróconych rekordów oraz samo zapytanie.

$sql = '';
$error = '';
$found = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = true;
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Celowo podatne: wejście trafia do treści zapytania zamiast do parametrów.
    $sql = "SELECT username FROM users WHERE username = '$username' AND password = '$password'";

    try {
        $res = $mysqli->query($sql);
        while ($res && $row = $res->fetch_row()) {
            $found[] = $row[0];
        }
    } catch (mysqli_sql_exception $e) {
        $error = $e->getMessage();
    }

    if ($found) {
        // Ustaw sesję na pierwszy zwrócony rekord, żeby tablica działała po zalogowaniu.
        $_SESSION['user'] = $found[0];
    }
}

include 'header.php';
?>
<div class="auth">
  <div class="card">
    <h1>Zaloguj się</h1>

    <?php if ($submitted): ?>
      <?php if ($error !== ''): ?>
        <div class="msg err">Błąd bazy: <?= htmlspecialchars($error) ?></div>
      <?php elseif ($found): ?>
        <div class="msg ok">Zalogowano jako: <?= htmlspecialchars(implode(', ', $found)) ?></div>
      <?php else: ?>
        <div class="msg err">Nieprawidłowa nazwa użytkownika lub hasło.</div>
      <?php endif; ?>

      <p class="query-label">Zapytanie wysłane do bazy:</p>
      <pre class="query"><?= htmlspecialchars($sql) ?></pre>
      <?php if ($found): ?>
        <a class="btn" href="index.php">Przejdź do tablicy</a>
      <?php endif; ?>
    <?php endif; ?>

    <form method="post">
      <label>Nazwa użytkownika</label>
      <input name="username" autofocus autocomplete="off">
      <label>Hasło</label>
      <input name="password" type="password" autocomplete="off">
      <button class="btn" type="submit">Zaloguj</button>
    </form>
    <div class="switch">Nie masz konta? <a href="register.php">Załóż konto</a></div>
  </div>
</div>
<?php include 'footer.php'; ?>
