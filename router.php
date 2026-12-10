<?php
// Dipakai server bawaan PHP (Codespaces): blokir file yang tidak boleh diunduh
$path = urldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));
if (preg_match('#(/\.|\.(sql|md)$)#i', $path)) {
    http_response_code(404);
    exit("404 Not Found");
}
return false;
