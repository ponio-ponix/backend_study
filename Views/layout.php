<!-- Views/layout.php -->
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>My Computer Parts Store</title>
</head>
<body>
    <header>
        <h1>共通ヘッダー</h1>
    </header>

    <main>
        <?= $content ?>  <!-- ここに parts.php / random-part.php の中身が入る -->
    </main>

    <footer>
        <p>© 2025 MyComputerPartsStore.com</p>
    </footer>
</body>
</html>