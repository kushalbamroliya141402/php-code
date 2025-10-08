<?php

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'Unknown';

$requestUri = $_SERVER['REQUEST_URI'] ?? 'Unknown';

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Request Info</title>
</head>
<body>
    <h2>Server-Side Request Information</h2>
    <ul>
        <li><strong>IP Address:</strong> <?php echo htmlspecialchars($ipAddress); ?></li>
        <li><strong>Request Method:</strong> <?php echo htmlspecialchars($requestMethod); ?></li>
        <li><strong>Requested URI:</strong> <?php echo htmlspecialchars($requestUri); ?></li>
        <li><strong>User Agent:</strong> <?php echo htmlspecialchars($userAgent); ?></li>
    </ul>
</body>
</html>
