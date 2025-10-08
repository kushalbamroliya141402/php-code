<?php

$personalInfo = [
    "name" => "kushal bamroliya",
    "email" => "kushal@gmail.com",
    "phone" => "+91 9512674845",
    "address" => "shadhna main road,"
];
$education = [
    [
        "degree" => "Bachelor of Computer Applications",
        "collage" => "Marwadi University",
        "year" => "2025"
    ],
];
$skills = ["PHP", "JavaScript", "HTML", "CSS", "MySQL", "Java"];
function generateResume($personalinfo, $education, $skill) {
    $resume = "== Resume == <br>";
    // Personal Info
    $resume .= "Name: {$personalinfo['name']} <br>";
    $resume .= "Email: {$personalinfo['email']}<br>";
    $resume .= "Phone: {$personalinfo['phone']}<br>";
    $resume .= "Address: {$personalinfo['address']}<br><br>";

    $resume .= "Education:<br>";
    foreach ($education as $edu) {
        $resume .= "- {$edu['degree']} ({$edu['year']})<br>";
    }
    $resume .= "<br>";

    $resume .= "Skills: <br>";
    $resume .= implode(", ", $skill) . "<br>";

    return $resume;
}

echo generateResume($personalInfo, $education, $skills);

?>
