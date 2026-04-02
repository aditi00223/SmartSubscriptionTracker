<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// GET all subscriptions
if ($method == 'GET' && $action == 'getAll') {
    $sql = "SELECT s.*, c.category_name FROM Subscriptions s 
            JOIN Categories c ON s.category_id = c.category_id 
            ORDER BY s.renewal_date ASC";
    $result = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

// GET all categories
if ($method == 'GET' && $action == 'getCategories') {
    $result = mysqli_query($conn, "SELECT * FROM Categories");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    echo json_encode($data);
}

// GET stats
if ($method == 'GET' && $action == 'getStats') {
    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM Subscriptions WHERE status='Active'"))['total'];
    $monthly = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(cost) as sum FROM Subscriptions WHERE status='Active' AND billing_cycle='Monthly'"))['sum'];
    $renewals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM Subscriptions WHERE renewal_date <= CURDATE() + INTERVAL 7 DAY AND status='Active'"))['cnt'];
    echo json_encode([
        "total_subscriptions" => $total,
        "monthly_spend" => $monthly ?? 0,
        "renewals_this_week" => $renewals
    ]);
}

// ADD subscription
if ($method == 'POST' && $action == 'add') {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = mysqli_real_escape_string($conn, $data['service_name']);
    $cat  = (int)$data['category_id'];
    $cost = (float)$data['cost'];
    $cycle = mysqli_real_escape_string($conn, $data['billing_cycle']);
    $start = mysqli_real_escape_string($conn, $data['start_date']);
    $renewal = mysqli_real_escape_string($conn, $data['renewal_date']);
    $status = mysqli_real_escape_string($conn, $data['status']);

    $sql = "INSERT INTO Subscriptions (user_id, service_name, category_id, cost, billing_cycle, start_date, renewal_date, status) 
            VALUES (1, '$name', $cat, $cost, '$cycle', '$start', '$renewal', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true, "message" => "Subscription added!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
}

// EDIT subscription
if ($method == 'PUT' && $action == 'edit') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id   = (int)$data['subscription_id'];
    $name = mysqli_real_escape_string($conn, $data['service_name']);
    $cat  = (int)$data['category_id'];
    $cost = (float)$data['cost'];
    $cycle = mysqli_real_escape_string($conn, $data['billing_cycle']);
    $renewal = mysqli_real_escape_string($conn, $data['renewal_date']);
    $status = mysqli_real_escape_string($conn, $data['status']);

    $sql = "UPDATE Subscriptions SET 
            service_name='$name', category_id=$cat, cost=$cost,
            billing_cycle='$cycle', renewal_date='$renewal', status='$status'
            WHERE subscription_id=$id";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true, "message" => "Subscription updated!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
}

// DELETE subscription
if ($method == 'DELETE' && $action == 'delete') {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM Subscriptions WHERE subscription_id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true, "message" => "Subscription deleted!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
}

mysqli_close($conn);
?>