<?php

$str = "     I love iphone, in case of no phone.";
echo $str;
$str2 = "I love iphone, in case of no phone.";
echo $str;

echo "<br>";
echo "<br>";

echo "<br>";
// echo "comparison: " . strcmp($str, $str2,);
echo "<br>";

echo "<br>";
echo "trim: " . trim($str);
echo "<br>";

echo "length: " . strlen(trim($str));
$datatrimmed = trim($str);


echo "<br>";
echo "StrPos: " . strpos($str, $str2, 5);
echo "<br>";

?>