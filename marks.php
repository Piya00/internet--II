<?php
$marks = 75; 

if ($marks >= 80) {
    echo "Distinction";
} elseif ($marks >= 60) {
    echo "First Division";
} elseif ($marks >= 45) {
    echo "Second Division";
} else {
    echo "Fail";
}
?>