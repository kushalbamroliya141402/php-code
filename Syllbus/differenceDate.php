<?php

$date1 = new DateTime("2025-09-01");
$date2 = new DateTime("2025-09-10");

$interval = $date1->diff($date2);

$days = $interval->days;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Date Difference Calculator</title>
</head>
<body>
    <p>Start Date: <?php echo $date1->format("Y-m-d"); ?></p>
    <p>End Date: <?php echo $date2->format("Y-m-d"); ?></p>
    <p>Difference: <?php echo $days; ?> days</p>
</body>
</html>
