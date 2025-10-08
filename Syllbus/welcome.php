<?php
if (isset($_GET['name']) && !empty(trim($_GET['name']))) {
    $name = htmlspecialchars(trim($_GET['name']));
    echo "Welcome, " . $name . "!";
} else {
    echo "Please enter your name.";
    echo '<br><a href="http://localhost/4072/unit-1/welcome.html">Go back</a>';
}
?>
