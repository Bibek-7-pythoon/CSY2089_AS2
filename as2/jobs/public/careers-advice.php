<?php
require_once __DIR__ . '/bootstrap.php';

$title = "Jo's Jobs - Careers Advice";

ob_start();
?>
<main>
    <h1>Careers Advice</h1>
    <p>Finding the right job is easier when you prepare carefully. Jo's Jobs recommends keeping your CV up to date, reading each job description fully, and applying only for roles that match your skills and experience.</p>

    <h2>Before applying</h2>
    <p>Check the job location, salary, closing date and required skills. Make sure your application explains why you are suitable for that specific role.</p>

    <h2>Interview tips</h2>
    <p>Research the company, arrive on time and prepare examples of your previous work. Clear communication and a positive attitude can help you make a strong first impression.</p>
</main>
<?php
$output = ob_get_clean();
require __DIR__ . '/templates/layout.html.php';
