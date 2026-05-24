<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'interior_mgmt');

define('APP_NAME', 'Interior Management');
define('APP_SHORT', 'IMS');
define('CURRENCY', '₹');

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('DB Connection failed: ' . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function q($sql, $params = [], $types = '') {
    $stmt = db()->prepare($sql);
    if (!$stmt) { die('SQL Prepare error: ' . db()->error . ' | SQL: ' . $sql); }
    if (!empty($params)) {
        if ($types === '') {
            $types = str_repeat('s', count($params));
        }
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    return $res === false ? $stmt->affected_rows : $res;
}

function fetch_all($sql, $params = [], $types = '') {
    $r = q($sql, $params, $types);
    if (is_int($r)) return [];
    $rows = [];
    while ($row = $r->fetch_assoc()) $rows[] = $row;
    return $rows;
}

function fetch_one($sql, $params = [], $types = '') {
    $r = q($sql, $params, $types);
    if (is_int($r)) return null;
    return $r->fetch_assoc();
}

function fetch_val($sql, $params = [], $types = '') {
    $row = fetch_one($sql, $params, $types);
    if (!$row) return 0;
    return array_values($row)[0];
}

function money($n) {
    if ($n === null) return CURRENCY . '0';
    $n = (float)$n;
    // Indian numbering format
    $sign = $n < 0 ? '-' : '';
    $n = abs($n);
    $int = (int)$n;
    $s = (string)$int;
    if (strlen($s) > 3) {
        $last3 = substr($s, -3);
        $rest = substr($s, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $s = $rest . ',' . $last3;
    }
    return $sign . CURRENCY . $s;
}

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header('Location: ' . $url); exit; }

function flash($msg = null, $type = 'success') {
    if ($msg === null) {
        if (!empty($_SESSION['flash'])) {
            $f = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $f;
        }
        return null;
    }
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function log_activity($type, $message) {
    $uid = $_SESSION['user']['id'] ?? null;
    q("INSERT INTO activity_log (user_id, type, message) VALUES (?, ?, ?)",
       [$uid, $type, $message], 'iss');
}
