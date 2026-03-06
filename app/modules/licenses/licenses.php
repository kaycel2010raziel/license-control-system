<?php
session_start();
include("../../config/database.php");
?>

<h2>Licencias</h2>

<table border="1">
<tr>
<th>Titulo</th>
<th>Proveedor</th>
<th>Cantidad</th>
<th>Disponible</th>
<th>Utilizada</th>
<th>Vencimiento</th>
</tr>

<?php
$sql="SELECT * FROM licencias";
$res=$conn->query($sql);

while($row=$res->fetch_assoc()){
echo "<tr>
<td>".$row['titulo']."</td>
<td>".$row['proveedor']."</td>
<td>".$row['cantidad_licencias']."</td>
<td>".$row['cantidad_disponible']."</td>
<td>".$row['cantidad_utilizada']."</td>
<td>".$row['fecha_vencimiento']."</td>
</tr>";
}
?>

</table>