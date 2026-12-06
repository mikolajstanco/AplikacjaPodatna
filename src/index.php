<?php require 'config.php';
$me = $_SESSION['user'] ?? null;

// Dodanie wpisu (tylko zalogowani)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $me && isset($_POST['body'])) {
    $body = $_POST['body'];

    // Opcjonalny załącznik — zapisywany bez żadnej walidacji typu.
    $attachment = '';
    if (!empty($_FILES['attachment']['name'])) {
        $name = basename($_FILES['attachment']['name']);
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], __DIR__ . '/uploads/' . $name)) {
            $attachment = 'uploads/' . $name;
        }
    }

    // Treść zapisywana przez prepared statement (żeby każdy znak przeszedł),
    // ale przy wyświetlaniu NIE jest kodowana -> trafia do HTML tak jak jest.
    $stmt = $mysqli->prepare("INSERT INTO posts (author, body, attachment) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $me, $body, $attachment);
    $stmt->execute();

    header('Location: index.php');
    exit;
}

// Usuwanie wpisu (tylko zalogowani) — wygoda przy prezentacji, np. szybkie
// skasowanie posta z XSS. Parametryzowane: to funkcja porządkowa, nie element pokazu.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $me && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $mysqli->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: index.php');
    exit;
}

include 'header.php';
?>
<main>
<form class="search" method="get" action="index.php">
  <input name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Szukaj na tablicy…" autocomplete="off">
  <button class="btn" type="submit">Szukaj</button>
</form>
<?php $q = $_GET['q'] ?? ''; if ($q !== ''): ?>
  <p class="search-info">Wyniki wyszukiwania dla: <?= $q ?></p>
<?php endif; ?>

<?php if ($me): ?>
  <form class="compose" method="post" enctype="multipart/form-data">
    <textarea name="body" placeholder="Co słychać, @<?= htmlspecialchars($me) ?>?"></textarea>
    <div class="row">
      <label class="file-label">📎 Załącznik <input type="file" name="attachment"></label>
      <button class="btn" type="submit">Opublikuj</button>
    </div>
  </form>
<?php else: ?>
  <p class="hint"><a href="login.php">Zaloguj się</a> lub <a href="register.php">załóż konto</a>, żeby dodać wpis.</p>
<?php endif; ?>

<?php
$res = null;
try {
    if ($q !== '') {
        // Filtr wyszukiwania — parametryzowany (sam filtr nie jest tu wektorem;
        // wektorem jest echo zapytania wyżej, w nagłówku wyników).
        $stmt = $mysqli->prepare("SELECT id, author, body, attachment, created_at FROM posts WHERE body LIKE ? ORDER BY id DESC");
        $like = '%' . $q . '%';
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $res = $stmt->get_result();
    } else {
        $res = $mysqli->query("SELECT id, author, body, attachment, created_at FROM posts ORDER BY id DESC");
    }
} catch (mysqli_sql_exception $e) {
    echo '<div class="msg err">Błąd bazy: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
while ($res && $row = $res->fetch_assoc()):
    $initial = strtoupper(substr($row['author'], 0, 1));
?>
  <article class="post">
    <div class="avatar"><?= htmlspecialchars($initial) ?></div>
    <div class="content">
      <div class="head">
        <span class="author"><?= htmlspecialchars($row['author']) ?></span>
        <span class="time"><?= htmlspecialchars($row['created_at']) ?></span>
        <?php if ($me): ?>
          <form method="post" class="del-form" onsubmit="return confirm('Usunąć ten wpis?');">
            <input type="hidden" name="delete_id" value="<?= (int) $row['id'] ?>">
            <button type="submit" class="del-btn" title="Usuń wpis">Usuń</button>
          </form>
        <?php endif; ?>
      </div>
      <div class="body"><?= $row['body'] ?></div>
      <?php if (!empty($row['attachment'])): ?>
        <a class="attach" href="<?= htmlspecialchars($row['attachment']) ?>">📎 <?= htmlspecialchars(basename($row['attachment'])) ?></a>
      <?php endif; ?>
    </div>
  </article>
<?php endwhile; ?>
</main>
<?php include 'footer.php'; ?>
