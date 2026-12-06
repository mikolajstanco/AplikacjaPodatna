<?php
session_start();

$mysqli = @new mysqli('db', 'vuln', 'vuln', 'vuln');
if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Błąd połączenia z bazą: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
