
<?php
require __DIR__ . '/connect.php';

// Get search and filter values
$search = trim($_GET['q'] ?? '');
$filter = $_GET['type'] ?? '';

// Pagination settings
$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

// Prepare search conditions
$where = " WHERE Title LIKE ?";
$params = ['%' . $search . '%'];

// Apply resource type filter
if (in_array($filter, ['PDF', 'Video', 'Tutorial'], true)) {
    $where .= " AND ResourceType = ?";
    $params[] = $filter;
}

// Count matching resources
$countSql = "SELECT COUNT(*) FROM LearningResource" . $where;
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalResources = (int)$countStmt->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int)ceil($totalResources / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

// Get resources for current page
$sql = "SELECT ResourceID, Title, ResourceType, ResourceURL, ResourceImage
        FROM LearningResource"
        . $where .
        " ORDER BY ResourceID
          LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build pagination links while keeping search and filter
function pageUrl($page, $search, $filter) {
    return '?' . http_build_query([
        'q' => $search,
        'type' => $filter,
        'page' => $page
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub - Learning Resources</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263248;
        }

        header {
            background: #243b67;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 26px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        nav a:hover {
            color: #8fd3ff;
        }

        .hero {
            background: linear-gradient(135deg, #315a96, #557fc0);
            color: white;
            text-align: center;
            padding: 55px 20px;
        }

        .hero h2 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 17px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .section-heading {
            margin-bottom: 25px;
        }

        .section-heading h2 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #243b67;
        }

        .resource-count {
            color: #64748b;
        }

        /* Search and filter */
        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .search-form input,
        .search-form select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        .search-form input {
            flex: 1;
            min-width: 180px;
        }

        .search-form button {
            background: #315a96;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-form button:hover {
            background: #243b67;
        }

        .reset {
            padding: 12px 18px;
            background: #e2e8f0;
            color: #263248;
            border-radius: 6px;
            text-decoration: none;
        }

        .resource-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .resource-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .resource-card:hover {
            transform: translateY(-5px);
        }

        .resource-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
            background: #e2e8f0;
        }

        .no-image {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dce8f8;
            color: #315a96;
            font-size: 45px;
        }

        .resource-content {
            padding: 20px;
        }

        .resource-content h3 {
            color: #243b67;
            margin-bottom: 12px;
            font-size: 21px;
        }

        .resource-content p {
            margin-bottom: 10px;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .type {
            display: inline-block;
            background: #e4edff;
            color: #315a96;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .resource-link {
            display: inline-block;
            margin-top: 8px;
            color: #315a96;
            font-weight: bold;
            text-decoration: none;
        }

        .resource-link:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .actions a {
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .edit {
            background: #2878c8;
        }

        .delete {
            background: #dc4545;
        }

        .actions a:hover {
            opacity: 0.85;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #64748b;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            background: white;
            color: #315a96;
            border: 1px solid #dbe3ef;
        }

        .pagination .active {
            background: #315a96;
            color: white;
            border-color: #315a96;
        }

        footer {
            background: #243b67;
            color: white;
            text-align: center;
            padding: 22px;
            margin-top: 60px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
            }

            nav a {
                margin: 0 8px;
            }

            .hero h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>📚 StudyHub</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="resources.php">Resources</a>
        <a href="add.php">Add Resource</a>
    </nav>
</header>

<section class="hero">
    <h2>Explore Learning Resources</h2>
    <p>Discover useful study materials and improve your knowledge.</p>
</section>

<main class="container">

    <div class="section-heading">
        <h2>Our Learning Resources</h2>
        <p class="resource-count">
            Total Matching Resources: <?= $totalResources ?>
        </p>
    </div>

    <!-- Search and Filter Form -->
    <form method="get" action="resources.php" class="search-form">

        <input
            type="text"
            name="q"
            placeholder="Search resources by title..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="type">
            <option value="">All Resource Types</option>
            <option value="PDF" <?= $filter === 'PDF' ? 'selected' : '' ?>>PDF</option>
            <option value="Video" <?= $filter === 'Video' ? 'selected' : '' ?>>Video</option>
            <option value="Tutorial" <?= $filter === 'Tutorial' ? 'selected' : '' ?>>Tutorial</option>
        </select>

        <button type="submit">Search</button>

        <a href="resources.php" class="reset">Reset</a>

    </form>

    <?php if (count($resources) > 0): ?>

        <div class="resource-grid">

            <?php foreach ($resources as $resource): ?>

                <article class="resource-card">

                    <?php if (!empty($resource['ResourceImage'])): ?>

                        <img
                            class="resource-image"
                            src="uploads/<?= htmlspecialchars(basename($resource['ResourceImage'])) ?>"
                            alt="<?= htmlspecialchars($resource['Title']) ?>"
                        >

                    <?php else: ?>

                        <div class="no-image">📖</div>

                    <?php endif; ?>

                    <div class="resource-content">

                        <h3><?= htmlspecialchars($resource['Title']) ?></h3>

                        <p>
                            <span class="type">
                                <?= htmlspecialchars($resource['ResourceType']) ?>
                            </span>
                        </p>

                        <p>
                            Resource ID:
                            <?= htmlspecialchars((string)$resource['ResourceID']) ?>
                        </p>

                        <a
                            class="resource-link"
                            href="<?= htmlspecialchars($resource['ResourceURL']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            View Resource →
                        </a>

                        <div class="actions">
                            <a class="edit"
                               href="edit.php?id=<?= (int)$resource['ResourceID'] ?>">
                                Edit
                            </a>

                            <a class="delete"
                               href="delete.php?id=<?= (int)$resource['ResourceID'] ?>">
                                Delete
                            </a>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>
                    <a href="<?= htmlspecialchars(pageUrl($page - 1, $search, $filter)) ?>">
                        Previous
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars(pageUrl($i, $search, $filter)) ?>">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= htmlspecialchars(pageUrl($page + 1, $search, $filter)) ?>">
                        Next
                    </a>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    <?php else: ?>

        <div class="empty">
            <h3>No resources found.</h3>
            <p>Try another search or select a different resource type.</p>
        </div>

    <?php endif; ?>

</main>

<footer>
    <p>© 2026 StudyHub - Student Learning Platform</p>
</footer>

</body>
</html>
