<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

$cmd = $_GET['cmd'];

$proc = popen($cmd, 'r');

while (!feof($proc)) {
    $line = trim(fgets($proc));

    if ($line === '') continue;

    echo "data: $line\n\n";
    flush();
}

pclose($proc);
?>