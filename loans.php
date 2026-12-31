<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Join three tables
$loans = $pdo->query(
    "SELECT l.id, l.borrower_name, l.loan_date, l.returned_at,
            GROUP_CONCAT(CONCAT(e.name, ' x ', li.quantity) SEPARATOR ', ') AS items
     FROM loans l
     JOIN loan_items li ON li.loan_id = l.id
     JOIN equipment e ON e.id = li.equipment_id
     GROUP BY l.id, l.borrower_name, l.loan_date, l.returned_at
     ORDER BY l.id DESC
     LIMIT 50"
);

$title = 'Senarai Pinjaman';
require __DIR__ . '/header.php';
?>

<table class="table">
    <tr>
        <th>No.</th>
        <th>Peminjam</th>
        <th>Tarikh</th>
        <th>Peralatan</th>
        <th>Status</th>
    </tr>

    <?php foreach ($loans as $loan): ?>
    <tr>
        <td><?= $loan['id'] ?></td>
        <td><?= escape($loan['borrower_name']) ?></td>
        <td><?= $loan['loan_date'] ?></td>
        <td><?= escape($loan['items']) ?></td>
        <td><?= $loan['returned_at'] === null ? 'Dipinjam' : 'Dipulangkan' ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>