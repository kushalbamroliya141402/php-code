<?php
// Define a global counter variable
$counter = 0;

function incrementCounter() {
    // Access and update the global variable using $GLOBALS
    $GLOBALS['counter']++;
}

// Call the function multiple times
incrementCounter();
incrementCounter();
incrementCounter();

// Output the updated counter value
echo "Counter value: " . $counter;  // Output: Counter value: 3
?>
