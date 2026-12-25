
<?php
require __DIR__ . '/connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('Invalid resource ID.');
}

// Get resource title and image
$stmt = $pdo->prepare(
    "SELECT Title, ResourceImage
     FROM LearningResource
     WHERE ResourceID = ?"
);
$stmt->execute([$id]);
$resource = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$resource) {
    exit('Resource not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirmID = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($confirmID !== $id) {
        exit('Invalid request.');
    }

    try {
        // Delete resource from database
        $stmt = $pdo->prepare(
            "DELETE FROM LearningResource WHERE ResourceID = ?"
        );
        $stmt->execute([$id]);

        // Delete uploaded image
        if (!empty($resource['ResourceImage'])) {
            $path = __DIR__ . '/uploads/'
                . basename($resource['ResourceImage']);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: resources.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit('The resource could not be deleted. Please try again.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Resource</title>
</head>
<body>

<h1>Delete Learning Resource</h1>

<p>
    Are you sure you want to delete
    <strong><?= htmlspecialchars($resource['Title']) ?></strong>?
</p>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button type="submit">Yes, Delete</button>
</form>

<p><a href="resources.php">Cancel</a></p>

</body>
</html>
