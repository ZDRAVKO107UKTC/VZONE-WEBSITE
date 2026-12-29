<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

require_once "../INCLUDES/db.php";

if (isset($_POST["id"]) && is_numeric($_POST["id"])) {
    $id = intval($_POST["id"]);

    // Изтриване от order_items първо (ако има поръчки с това ястие)
    $conn->execute_query("DELETE FROM order_items WHERE menu_item_id = ?", [$id]);

    // След това изтриване от menu_items
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
