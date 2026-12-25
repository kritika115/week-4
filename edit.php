
<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$message = '';

if (!$id) {
    exit('Invalid resource ID.');
}

// Get existing resource
$stmt = $pdo->prepare(
    "SELECT ResourceID, Title, ResourceType, ResourceURL, ResourceImage
     FROM LearningResource
     WHERE ResourceID = ?"
);
$stmt->execute([$id]);
$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit('Resource not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
    $url = trim($_POST['url'] ?? '');

    $errors = [];

    if ($title === '' || !in_array($type, ['PDF', 'Video', 'Tutorial'], true)) {
        $errors[] = 'Please enter valid information.';
    }

    // Secure image upload validation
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

    // Save new image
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
                "UPDATE LearningResource
                 SET Title = ?,
                     ResourceType = ?,
                     ResourceURL = ?,
                     ResourceImage = COALESCE(?, ResourceImage)
                 WHERE ResourceID = ?"
            );

            $stmt->execute([
                $title,
                $type,
                $url,
                $imageFile,
                $id
            ]);

            // Remove old image after successful update
            if ($imageFile !== null && !empty($resource['ResourceImage'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ResourceImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: resources.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $message = 'The resource could not be updated. Please try again.';
        }
    } else {
        $message = implode(' ', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Learning Resource</title>
</head>
<body>

<h1>Edit Learning Resource</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST" enctype="multipart/form-data">

    <label>Title:</label>
    <input type="text" name="title"
           value="<?= htmlspecialchars($resource['Title']) ?>" required>
    <br><br>

    <label>Resource Type:</label>
    <select name="type">
        <option value="PDF" <?= $resource['ResourceType'] === 'PDF' ? 'selected' : '' ?>>PDF</option>
        <option value="Video" <?= $resource['ResourceType'] === 'Video' ? 'selected' : '' ?>>Video</option>
        <option value="Tutorial" <?= $resource['ResourceType'] === 'Tutorial' ? 'selected' : '' ?>>Tutorial</option>
    </select>
    <br><br>

    <label>Resource URL:</label>
    <input type="text" name="url"
           value="<?= htmlspecialchars($resource['ResourceURL'] ?? '') ?>">
    <br><br>

    <label for="file">New Image (JPG, PNG or WEBP, maximum 2 MB):</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">
    <br><br>

    <button type="submit">Update Resource</button>

</form>

<p><a href="resources.php">Back to Resources</a></p>

</body>
</html>
