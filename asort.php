
<?php
echo "<center>";
echo "<h1><b>SORTED ARRAY</b></h1>";
echo "<head><title>ARRAY SORT</title></head>";
echo "<body bgcolor=beige>";


$students=array("Alice","Bob","Charlie","David","Eve");

echo "<h2><u>ORGINAL ARRAY:</u></h2>";
print_r($students);

asort($students);
echo "<h3><u>ARRAY SORTED IN ASCENDING ORDER(asort):</u></h3>";
print_r($students);

arsort($students);
echo "<h3><u>ARRAY SORTED IN DESCENDING ORDER(asort):</u></h3>";
print_r($students);

echo "</center>";
echo "</body>";
?>
