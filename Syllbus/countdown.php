<?php
$eventdate = "2025-09-10 ";
$today = strtotime(date("Y-m-d"));
$event = strtotime($eventdate);

$diffinseconds = $event - $today;


$daysleft = floor($diffinseconds / (60 * 60 * 24));

if ($daysleft > 0) {
    echo "There are $daysleft days left until $eventdate.";
} elseif ($daysleft == 0) {
    echo "Today is the event day!";
} else {
    echo "event has already passed.";
}
?>
