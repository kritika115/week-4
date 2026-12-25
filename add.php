
<?php
require __DIR__ . '/connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? '';
    $url = trim($_POST['url'] ?? '');
    $courseID = filter_var($_POST['courseID'] ?? '', FILTER_VALIDATE_INT);
    $categoryID = filter_var($_POST['categoryID'] ?? '', FILTER_VALIDATE_INT);

    $errors = [];

    if (
        $title === '' ||
        !in_array($type, ['PDF', 'Video', 'Tutorial'], true) ||
        $courseID === false || $courseID <= 0 ||
        $categoryID === false || $categoryID <= 0
    ) {
        $errors[] = 'Please enter valid information in all required fields.';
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

    // Save uploaded image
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
            $sql = "INSERT INTO LearningResource
                    (Title, ResourceType, ResourceURL, CourseID, CategoryID, ResourceImage)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $type,
                $url,
                $courseID,
                $categoryID,
                $imageFile
            ]);

            header('Location: resources.php');
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());

            $message = 'Could not add the resource. Please try again.';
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
    <title>Add Learning Resource</title>
</head>
<body>

<h1>Add a Learning Resource</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="POST" action="add.php" enctype="multipart/form-data">

    <label>Title:</label>
    <input type="text" name="title" required>
    <br><br>

    <label>Resource Type:</label>
    <select name="type" required>
        <option value="PDF">PDF</option>
        <option value="Video">Video</option>
        <option value="Tutorial">Tutorial</option>
    </select>
    <br><br>

    <label>Resource URL:</label>
    <input type="text" name="url">
    <br><br>

    <label>Course ID:</label>
    <input type="number" name="courseID" min="1" required>
    <br><br>

    <label>Category ID:</label>
    <input type="number" name="categoryID" min="1" required>
    <br><br>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB):</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">
    <br><br>

    <button type="submit">Add Resource</button>

</form>

<p><a href="resources.php">Back to Resources</a></p>

</body>
</html>
