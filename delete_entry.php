<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: application/json; charset=utf-8');

$user = require_login();

require_post();
require_csrf();

$type = (string)($_GET['type'] ?? '');
$id   = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    json_fail(400, 'معرف غير صالح');
}

$staffRoles = ['admin', 'manager'];

if ($type === 'order') {
    require_role($staffRoles);

    $conn->begin_transaction();
    try {
        $items = mysqli_query($conn, 'SELECT item_id, quantity FROM order_items WHERE order_id = ' . $id);
        if (!$items) {
            throw new RuntimeException('load order items failed');
        }

        $restore = $conn->prepare('UPDATE items SET stock_quantity = stock_quantity + ? WHERE id = ?');
        while ($row = mysqli_fetch_assoc($items)) {
            $itemId = intval($row['item_id']);
            $qty    = intval($row['quantity']);
            $restore->bind_param('ii', $qty, $itemId);
            $restore->execute();
        }
        $restore->close();

        $delItems = $conn->prepare('DELETE FROM order_items WHERE order_id = ?');
        $delItems->bind_param('i', $id);
        $delItems->execute();
        $delItems->close();

        $delOrder = $conn->prepare('DELETE FROM orders WHERE id = ?');
        $delOrder->bind_param('i', $id);
        $delOrder->execute();
        $delOrder->close();

        $conn->commit();
        echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        $conn->rollback();
        json_fail(500, 'تعذّر حذف الطلب');
    }
    exit;
}

if ($type === 'item') {
    require_role($staffRoles);

    $check = mysqli_query($conn, 'SELECT COUNT(*) AS cnt FROM order_items WHERE item_id = ' . $id);
    $cnt = $check ? (int)mysqli_fetch_assoc($check)['cnt'] : 0;
    if ($cnt > 0) {
        json_fail(409, 'لا يمكن حذف الصنف، يوجد طلبات مرتبطة به');
    }

    $stmt = $conn->prepare('DELETE FROM items WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($type === 'category') {
    require_role($staffRoles);

    $check = mysqli_query($conn, 'SELECT COUNT(*) AS cnt FROM items WHERE category_id = ' . $id);
    $cnt = $check ? (int)mysqli_fetch_assoc($check)['cnt'] : 0;
    if ($cnt > 0) {
        json_fail(409, 'لا يمكن حذف القسم، يوجد أصناف مرتبطة به');
    }

    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($type === 'supplier') {
    require_role($staffRoles);

    $check = mysqli_query($conn, 'SELECT COUNT(*) AS cnt FROM purchase_invoices WHERE supplier_id = ' . $id);
    $cnt = $check ? (int)mysqli_fetch_assoc($check)['cnt'] : 0;
    if ($cnt > 0) {
        json_fail(409, 'لا يمكن حذف المورد، يوجد فواتير مشتريات مرتبطة به');
    }

    $stmt = $conn->prepare('DELETE FROM suppliers WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($type === 'user') {
    // Only a verified admin can delete accounts.
    $admin = require_role_fresh($conn, ['admin']);

    if ($id === $admin['id']) {
        json_fail(400, 'لا يمكن حذف المستخدم الحالي');
    }

    $stmt = $conn->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $target = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$target) {
        json_fail(404, 'المستخدم غير موجود');
    }

    if ($target['role'] === 'admin') {
        $count = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM users WHERE role = 'admin'");
        $admins = $count ? (int)mysqli_fetch_assoc($count)['cnt'] : 0;
        if ($admins <= 1) {
            json_fail(409, 'لا يمكن حذف آخر مستخدم أدمن');
        }
    }

    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

json_fail(400, 'نوع غير معروف');
