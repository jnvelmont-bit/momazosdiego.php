 <body>
<?php

$file_with_ips = 'ips.json';
$contenido = array();

if (file_exists($file_with_ips)) {
    $ips = file_get_contents($file_with_ips);
    if ($ips !== false) {
        $decoded = json_decode($ips, true);
        if ($decoded !== null && is_array($decoded)) {
            $contenido = $decoded;
        }
    }
}

if (isset($_GET["k"]) && isset($_GET["mostrar"])) {
    if (isset($contenido[$_GET["k"]])) {
        echo "<p>IP: <b>" . htmlspecialchars($contenido[$_GET["k"]]) . "</b></p>";
    }
} elseif (isset($_GET["k"])) {
    $contenido[$_GET["k"]] = $_SERVER['REMOTE_ADDR'];
    file_put_contents($file_with_ips, json_encode($contenido));
    echo "<p>Buenos DiasIP.</p>";
}
