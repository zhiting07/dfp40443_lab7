<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/loan_service.php';

$error = '';
$borrower = trim((string) filter_input(INPUT_POST, 'borrower'));
$entered = filter_input(INPUT_POST, 'items', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY) ?: [];

// Skip empty fields, then validate quantity
$entered = array_filter($entered, fn ($value) => $value !== '');

$items = filter_var($entered, FILTER_VALIDATE_INT, [
    'flags' => FILTER_REQUIRE_ARRAY,
    'options' => ['min_range' => 1, 'max_range' => 100],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($borrower === '' || mb_strlen($borrower) > 100 || $items === []) {
        $error = 'Isi nama peminjam dan sekurang-kurangnya satu kuantiti.';
    } elseif (in_array(false, $items, true)) {
        $error = 'Kuantiti mesti nombor bulat dari 1 hingga 100.';
    } else {
        try {
            createLoan($pdo, $borrower, $items);
            redirectTo('loans.php');
        } catch (DomainException $exception) {
            $error = $exception->getMessage() . ' Seluruh pinjaman dibatalkan.';
        }
    }
}

$equipment = $pdo->query('SELECT id, name, quantity FROM equipment ORDER BY name');

$title = 'Pinjam Peralatan';
require __DIR__ . '/header.php';
?>

<?= $error !== '' ? '<p class="alert alert-danger">' . escape($error) . '</p>' : '' ?>

<form method="post" class="col-md-8">
    <label for="borrower" class="form-label">Nama peminjam</label>
    <input id="borrower" name="borrower" class="form-control mb-3" maxlength="100"
           value="<?= escape($borrower) ?>">

    <table class="table">
        <tr><th>Peralatan</th><th>Baki</th><th>Kuantiti pinjam</th></tr>
        <?php foreach ($equipment as $item): ?>
        <tr>
            <td><?= escape($item['name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>
                <input type="number" min="1" name="items[<?= $item['id'] ?>]"
                       class="form-control" aria-label="<?= escape($item['name']) ?>"
                       value="<?= escape($entered[$item['id']] ?? '') ?>">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <button class="btn btn-primary">Sahkan Pinjaman</button>
</form>

<?php require __DIR__ . '/footer.php'; ?>