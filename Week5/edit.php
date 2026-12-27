<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, ModuleCode, ResourceTitle, ResourceURL, MainImage
     FROM Resources WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$modules = $pdo->query('SELECT ModuleCode, Title FROM Module ORDER BY ModuleCode')->fetchAll();
$title = $record['ResourceTitle'];
$moduleCode = $record['ModuleCode'] ?? '';
$url = $record['ResourceURL'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $moduleCode = trim($_POST['module_code'] ?? '');
    $url = trim($_POST['url'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if ($url === '' || mb_strlen($url) > 250) {
        $errors[] = 'Resource URL is required (max 250 characters).';
    }
    $validModules = array_column($modules, 'ModuleCode');
    if ($moduleCode === '' || !in_array($moduleCode, $validModules, true)) {
        $errors[] = 'Please select a valid module.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resources
                 SET ModuleCode = :module_code,
                     ResourceTitle = :title,
                     ResourceURL = :url,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'module_code' => $moduleCode,
                'title' => $title,
                'url' => $url,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource</title>
</head>
<body>
<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <label for="module_code">Module</label>
    <select id="module_code" name="module_code">
        <option value="">Select a module</option>
        <?php foreach ($modules as $mod): ?>
            <option value="<?= htmlspecialchars($mod['ModuleCode']) ?>"
                <?= $moduleCode === $mod['ModuleCode'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($mod['ModuleCode'] . ' - ' . $mod['Title']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="title">Resource Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

    <label for="url">Resource URL</label>
    <input type="text" id="url" name="url" value="<?= htmlspecialchars($url) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

    <button type="submit">Save changes</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>
