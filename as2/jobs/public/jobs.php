<?php
require_once __DIR__ . '/bootstrap.php';

$date = new DateTime();
$categoryId = $_GET['categoryId'] ?? '';
$titleSearch = trim($_GET['title'] ?? '');
$locationSearch = trim($_GET['location'] ?? '');

$query = 'SELECT job.*, category.name AS categoryName
          FROM job
          INNER JOIN category ON job.categoryId = category.id
          WHERE job.closingDate > :date AND job.archived = 0';
$criteria = ['date' => $date->format('Y-m-d')];

if ($categoryId !== '') {
    $query .= ' AND job.categoryId = :categoryId';
    $criteria['categoryId'] = $categoryId;
}

if ($titleSearch !== '') {
    $query .= ' AND job.title LIKE :title';
    $criteria['title'] = '%' . $titleSearch . '%';
}

if ($locationSearch !== '') {
    $query .= ' AND job.location LIKE :location';
    $criteria['location'] = '%' . $locationSearch . '%';
}

$query .= ' ORDER BY job.closingDate ASC';
$stmt = $pdo->prepare($query);
$stmt->execute($criteria);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$currentCategory = null;
foreach ($categories as $category) {
    if ((string)$category['id'] === (string)$categoryId) {
        $currentCategory = $category;
        break;
    }
}

$title = $currentCategory ? "Jo's Jobs - " . $currentCategory['name'] . ' Jobs' : "Jo's Jobs - Jobs";

ob_start();
?>
<main class="sidebar">
    <section class="left">
        <ul>
            <li><a href="jobs.php">All Jobs</a></li>
            <?php foreach ($categories as $category): ?>
                <li class="<?= (string)$category['id'] === (string)$categoryId ? 'current' : '' ?>">
                    <a href="jobs.php?categoryId=<?= $category['id'] ?>">
                        <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="right">
        <h1><?= htmlspecialchars($currentCategory['name'] ?? 'All Jobs', ENT_QUOTES, 'UTF-8') ?></h1>

        <form method="get" action="jobs.php">
            <?php if ($categoryId !== ''): ?>
                <input type="hidden" name="categoryId" value="<?= htmlspecialchars($categoryId, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <label>Job title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($titleSearch, ENT_QUOTES, 'UTF-8') ?>">
            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($locationSearch, ENT_QUOTES, 'UTF-8') ?>">
            <input type="submit" value="Filter jobs">
            <a href="jobs.php<?= $categoryId !== '' ? '?categoryId=' . urlencode($categoryId) : '' ?>">Clear filter</a>
        </form>

        <ul class="listing">
            <?php foreach ($jobs as $job): ?>
                <li>
                    <div class="details">
                        <h2><?= htmlspecialchars($job['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <h3><?= htmlspecialchars($job['salary'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p>Category: <?= htmlspecialchars($job['categoryName'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Location: <?= htmlspecialchars($job['location'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><?= nl2br(htmlspecialchars($job['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <a class="more" href="apply.php?id=<?= $job['id'] ?>">Apply for this job</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (count($jobs) === 0): ?>
            <p>No jobs matched your search.</p>
        <?php endif; ?>
    </section>
</main>
<?php
$output = ob_get_clean();
require __DIR__ . '/templates/layout.html.php';
