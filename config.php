<?php
session_start();
$db = new mysqli('localhost', 'root', '', 'undi');
if ($db->connect_error) {
    http_response_code(500);
    exit('Ralat sambungan pangkalan data');
}
$db->set_charset('utf8mb4');
