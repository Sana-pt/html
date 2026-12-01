<html>
<body>
<h1><center>ELECTRICITY BILL</center></h1>
<table border=1>
  <tr>
      <th>UNITS RANGE</th>
      <th>TOTAL RATE PER UNIT</th>
  </tr>
  <tr>
      <td>Above 300 units</td>
      <td>$5.00</td>
  </tr>
  <tr>
      <td>201-300 units</td>
      <td>$4.00</td>
  </tr>
  <tr>
      <td>101-200 units</td>
      <td>$2.50</td>
  </tr>
  <tr>
      <td>Upto 100 units</td>
      <td>$1.50</td>
  </tr>
  
</table>

<form method="post">

Consumer Name:<input type="text" name="name" ><br><br>

CU:<input type="CU" name="units" ><br><br>

<input type="submit" nmae="calculate" value="calculate"><br><br>

</form>

<?php
if(isset($_POST["calculate']))
{
$name=$_POST['name'];
$units=$_POST['units'];

 if($units<=100)
       {
$bill=100*1.5;
}

 elseif($units<=200)
       {
$bill=($units-100)*2.5+1.5;
}

 elseif($units<=300)
       {
$bill=($units-200)*4.00+100*1.5+100*2.5;
}

 else
       {
$bill=($units-300)*5.00+100*1.5+100*2.5+100*4.00;
}
echo"<h3>Electricity bill detailks</h3>";
echo"Name=$name<br>";
echo"Total units=$units<br>";
echo"Electricity Bill Rs.$bill<br>";
  }
?>
</body>
</html>