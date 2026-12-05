<?php
$students = array("Rahul", "Anu", "Vijay", "Meera", "Arun");
echo "Original Array:<br>";
print_r($students);
asort($students);
echo "<br><br>Ascending Order:<br>";
print_r($students);
arsort($students);
echo "<br><br>Descending Order:<br>";
print_r($students);
?>

