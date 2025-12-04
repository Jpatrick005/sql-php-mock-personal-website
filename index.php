<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home'; 
switch ($page) {
    case 'about':
        $contentFile = 'about.php';
        break;
    case 'services':
        $contentFile = 'services.php';
        break;
    case 'reviews':
        $contentFile = 'reviews.php';
        break;
    case 'contact':
        $contentFile = 'contact.php';
        break;
    case 'home':
    default:
        $contentFile = 'home.php';
        break;
}
require 'header.php';
if (file_exists($contentFile)) {
    require $contentFile;
} else {
    echo '<section style="padding: 150px 20px; text-align: center;">';
    echo '<h2>404 Page Not Found</h2>';
    echo '<p>The page ' . htmlspecialchars($page) . ' could not be found.</p>';
    echo '</section>';
}

require 'footer.php';
?>