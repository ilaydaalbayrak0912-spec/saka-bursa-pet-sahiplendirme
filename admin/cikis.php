<?php
require_once __DIR__.'/../app/oturum.php';
istekKontrol();
$_SESSION = [];
session_destroy();
header('Location: giris.php', true, 303);
exit;
