<?php
declare(strict_types=1);
use BizStock\Support\Ui;

$groups = [
    'Overview' => [['/dashboard', 'Dashboard', 'dashboard']],
    'Inventory' => [['/products', 'Products', 'box'], ['/categories', 'Categories', 'lookup']],
];
if ($user['role'] !== 'Viewer') {
    $groups['Inventory'][] = ['/suppliers', 'Suppliers', 'truck'];
    $groups['Operations'] = [
        ['/movements', 'Stock movements', 'move'], ['/history', 'History', 'history'],
        ['/stock-counts', 'Physical counts', 'audit'],
    ];
    $groups['Reporting'] = [
        ['/reports/inventory', 'Inventory reports', 'report'],
        ['/reports/transactions', 'Transaction reports', 'report'],
        ['/analytics', 'Movement analytics', 'chart'],
    ];
}
$groups['Workspace'] = [];
if ($user['role'] === 'Admin') {
    $groups['Workspace'][] = ['/users', 'Users', 'users'];
    $groups['Workspace'][] = ['/audit-events', 'Audit log', 'audit'];
}
$groups['Workspace'][] = ['/account', 'Your account', 'user'];
$groups['Workspace'][] = ['/help', 'Help', 'help'];
$currentPath = explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0];
foreach ($groups as $group => $links): ?>
<p class="nav-section-label"><?= Ui::escape($group) ?></p>
<?php foreach ($links as [$path, $label, $icon]): $href = $config->url($path); ?>
<a class="nav-link" href="<?= Ui::escape($href) ?>"<?= $currentPath === $href ? ' aria-current="page"' : '' ?>><?= $ui->icon($icon) ?><?= Ui::escape($label) ?></a>
<?php endforeach; endforeach; ?>
