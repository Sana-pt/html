<html>
<head>
 <title>List of cricket players</title>
</head>
<body>
<h2>List of cricket players</h2>
<?php
$players=array("VIRAT KOHLI","ROHIT SHARMA","JASPRIT BUMRAH","SACHIN TENDULKAR","M S DHONI");
echo"<table border='1'>";

echo"<tr>";
echo"<th>SI.NO</th>";
echo"<th>Crickters Name</th>";
echo"</tr>";

for($i=0;$i<count($players);$i++)
{
  echo"<tr>";
  echo"<td>".($i+1)."</td>";
  echo"<td>".$players[$i]."</td>";
  echo"</tr>";
}
echo"</table>";
?>
</body>
</html>