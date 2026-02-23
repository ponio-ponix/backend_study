<?php
function h(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>

<h1>Search Result: <?= h($keyword) ?></h1>

<?php if (empty($parts)): ?>
    <p>No parts found.</p>
<?php else: ?>
    <ul>
        <?php foreach ($parts as $part): ?>
            <li>
                <?= h($part['id']) ?> :
                <?= h($part['name']) ?> (<?= h($part['type']) ?> / <?= h($part['brand']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>