<?php
require_once __DIR__ . '/bootstrap.php';

$message = '';
$error = '';
$job = null;

if (isset($_POST['submit'])) {
    $cvFileName = null;

    if (!empty($_FILES['cv']['name']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $extension = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['pdf', 'doc', 'docx'];

        if (in_array($extension, $allowedExtensions, true)) {
            if (!is_dir(__DIR__ . '/cvs')) {
                mkdir(__DIR__ . '/cvs', 0775, true);
            }

            $cvFileName = uniqid('cv_', true) . '.' . $extension;
            move_uploaded_file($_FILES['cv']['tmp_name'], __DIR__ . '/cvs/' . $cvFileName);
        } else {
            $error = 'CV must be a PDF, DOC or DOCX file.';
        }
    }

    if ($error === '') {
        $applicantsTable->insert([
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'details' => trim($_POST['details'] ?? ''),
            'jobId' => $_POST['jobId'] ?? null,
            'cv' => $cvFileName
        ]);

        $message = 'Your application is complete. We will contact you after the closing date.';
    }
} else {
    $result = $jobsTable->find('id', $_GET['id'] ?? 0);
    $job = $result[0] ?? null;

    if (!$job) {
        $error = 'Job not found.';
    }
}

$title = "Jo's Jobs - Apply";

ob_start();
?>
<main class="sidebar">
    <section class="left">
        <ul>
            <?php foreach ($categories as $category): ?>
                <li><a href="jobs.php?categoryId=<?= $category['id'] ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></a></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="right">
        <?php if ($message): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php elseif ($error): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <h2>Apply for <?= htmlspecialchars($job['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <form action="apply.php" method="POST" enctype="multipart/form-data">
                <label>Your name</label>
                <input type="text" name="name" required>

                <label>Email address</label>
                <input type="email" name="email" required>

                <label>Cover letter</label>
                <textarea name="details" required></textarea>

                <label>CV</label>
                <input type="file" name="cv">

                <input type="hidden" name="jobId" value="<?= htmlspecialchars($job['id'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="submit" name="submit" value="Apply">
            </form>
        <?php endif; ?>
    </section>
</main>
<?php
$output = ob_get_clean();
include __DIR__ . '/templates/layout.html.php';
