<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.ResourceTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.ModuleCode = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resources r';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.ModuleCode, r.ResourceTitle, r.ResourceURL, r.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$modules = $pdo->query('SELECT ModuleCode, Title FROM Module ORDER BY ModuleCode')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources</title>
</head>
<body>
<nav>
    <a href="add.php">Add Resource</a>
</nav>

<form method="get" action="index.php">
    <input type="search" name="q" placeholder="Search resources"
           value="<?= htmlspecialchars($search) ?>">
    <select name="filter">
        <option value="">All Modules</option>
        <?php foreach ($modules as $mod): ?>
            <option value="<?= htmlspecialchars($mod['ModuleCode']) ?>"
                <?= $filter === $mod['ModuleCode'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($mod['ModuleCode'] . ' - ' . $mod['Title']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<section class="resource-grid">
<?php if (!$rows): ?>
    <p>No records found.</p>
<?php endif; ?>
<?php foreach ($rows as $row): ?>
    <article class="card">
        <?php if (!empty($row['MainImage'])): ?>
            <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="">
        <?php endif; ?>
        <h3><?= htmlspecialchars($row['ResourceTitle']) ?></h3>
        <p><strong>Module:</strong> <?= htmlspecialchars($row['ModuleCode'] ?? '') ?></p>
        <p><a href="<?= htmlspecialchars($row['ResourceURL']) ?>">Open Resource</a></p>
        <div class="actions">
            <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
        </div>
    </article>
<?php endforeach; ?>
</section>

<div class="pagination">
<?php
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }
    $url = 'index.php?' . http_build_query($linkParams);
    echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
}
?>
</div>
</body>
</html>
