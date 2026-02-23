<?php
// $part は Controller から渡されている前提
function h(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<h1>Random Computer Part</h1>
<ul>
    <li><strong>Name:</strong> <?= h($part['name']) ?></li>
    <li><strong>Type:</strong> <?= h($part['type']) ?></li>
    <li><strong>Brand:</strong> <?= h($part['brand']) ?></li>
    <li><strong>Model:</strong> <?= h($part['model_number']) ?></li>
    <li><strong>Price:</strong> $<?= h($part['market_price']) ?></li>
</ul>
