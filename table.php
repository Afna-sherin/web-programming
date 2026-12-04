<?php
$players = array(
    array("Virat Kohli", "15 Crore"),
    array("Rohit Sharma", "16 Crore"),
    array("MS Dhoni", "4 Crore"),
    array("Hardik Pandya", "15 Crore"),
    array("Jasprit Bumrah", "18 Crore"));
    ?>
<html>
<body>
<h2>Indian Cricket Players Details</h2>
<table border="1" cellpadding="10">
<tr>
<th>Sl. No</th>
<th>Player Name</th>
<th>Salary</th>
</tr>
<?php
foreach ($players as $key => $player)
{
echo "<tr>";
echo "<td>" . ($key + 1) . "</td>";
echo "<td>" . $player[0] . "</td>";
echo "<td>" . $player[1] . "</td>";
echo "</tr>";
}
?>
</table>
</body>
</html>


