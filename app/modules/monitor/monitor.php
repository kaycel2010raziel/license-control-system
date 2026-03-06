<?php
include("../../config/database.php");

$total=$conn->query("SELECT count(*) total FROM licencias")->fetch_assoc()['total'];

$vencidas=$conn->query("
SELECT count(*) total
FROM licencias
WHERE fecha_vencimiento < CURDATE()
")->fetch_assoc()['total'];
?>

<h1>Monitor de Licencias</h1>

<h2>Total Licencias: <?php echo $total;?></h2>
<h2>Vencidas: <?php echo $vencidas;?></h2>

<script>
setInterval(function(){
 location.reload();
},60000)
</script>