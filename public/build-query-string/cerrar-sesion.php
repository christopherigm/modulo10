<?php
$query = http_build_query(['finalizada' => time()]);
header('Location: ./login.php?' . $query);
exit;
