<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode(['count' => (int) array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'))]);
