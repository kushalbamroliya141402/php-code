<?php

$arr = array(20,50,40,90,60,40,30);

function MaxMin($arr){
    $max = $arr[0];
    $min = $arr[0];
    for($i=0; $i< count($arr); $i++){
        if($arr[$i]>$max){
            $max = $arr[$i];
        }
        if($arr[$i]<$min){
            $min = $arr[$i];
        }
        
    }
    echo "Max : $max and Min : $min";
}
MaxMin($arr);

echo "<br>";
echo(max(2,4,6,8,10) . "<br>");
echo(max(22,14,68,18,15) . "<br>");
echo(max(array(4,6,8,10)) . "<br>");
echo(max(array(44,16,81,12)));
?>