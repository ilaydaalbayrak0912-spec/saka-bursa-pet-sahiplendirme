<?php
$id = filter_var($_GET['id'] ?? $_GET['ilan_id'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
header('Location: '.($id ? 'detay.php?id='.$id : './#ilanlar'), true, 303);
exit;
