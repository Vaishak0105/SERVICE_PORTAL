<?php
require_once 'config/config.php';

echo "Base URL: " . BASE_URL . "<br>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

// Test redirect function
if (isset($_GET['test'])) {
    redirect('engineer/dashboard.php');
}

echo '<a href="?test=1">Test Redirect</a>';
?>
