<?php
require_once __DIR__ . '/bootstrap.php';
$enquiriesTable = new \CSY2089\DatabaseTable($pdo, 'enquiries', 'id');
$message = '';
if (isset($_POST['submit'])) {
    $enquiriesTable->insert([
        'firstName' => trim($_POST['firstName'] ?? ''),
        'surname' => trim($_POST['surname'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'enquiry' => trim($_POST['enquiry'] ?? ''),
        'status' => 'Pending'
    ]);
    $message = 'Thank you. Your enquiry has been saved and a member of staff will deal with it.';
}
$title = "Jo's Jobs - Contact";
ob_start();
?>
<main>
<h2>Contact Jo's Jobs</h2>
<?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
<label>First name</label><input type="text" name="firstName" required>
<label>Surname</label><input type="text" name="surname" required>
<label>Email</label><input type="email" name="email" required>
<label>Telephone</label><input type="text" name="telephone" required>
<label>Enquiry</label><textarea name="enquiry" required></textarea>
<input type="submit" name="submit" value="Send Enquiry">
</form>
</main>
<?php
$output = ob_get_clean();
require __DIR__ . '/templates/layout.html.php';
