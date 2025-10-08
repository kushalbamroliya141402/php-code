<?php
$theme = 'light';
if (isset($_GET['theme'])) {
    $selected_theme = $_GET['theme'];

    if ($selected_theme === 'light' || $selected_theme === 'dark') {
        setcookie('preferred_theme', $selected_theme, time() + (30 * 24 * 60 * 60), "/");
        $theme = $selected_theme;
    }
} elseif (isset($_COOKIE['preferred_theme'])) {
    $theme = $_COOKIE['preferred_theme'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Theme Preference</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: <?php echo $theme === 'dark' ? '#121212' : '#ffffff'; ?>;
            color: <?php echo $theme === 'dark' ? '#f0f0f0' : '#000000'; ?>;
            padding: 20px;
        }
        a {
            color: <?php echo $theme === 'dark' ? '#bb86fc' : '#1a0dab'; ?>;
            text-decoration: none;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <h1>Welcome!</h1>
    <p>Your current theme is: <strong><?php echo htmlspecialchars($theme); ?></strong></p>
    <p>Choose your preferred theme:</p>
    <a href="?theme=light">Light Theme</a>
    <a href="?theme=dark">Dark Theme</a>
</body>
</html>
