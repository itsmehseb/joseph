<?php
$data = json_decode(file_get_contents("dataset.json"), true);
foreach ($data as $p)
    if (isset($p['school']) && $p['school'] === "Ateneo de Naga" &&"Bicol University" )
        echo $p['first_name'] . " " . $p['last_name'] . PHP_EOL;
?>