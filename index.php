<?php
// Start a session so we can store orders between page loads
session_start();

// If this is the first time, create some sample orders
if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [
        [
            'customer' => 'Alice',
            'product'  => 'Organic T-Shirt',
            'size'     => 'M',
            'status'   => 'pending'
        ],
        [
            'customer' => 'Bob',
            'product'  => 'Hoodie',
            'size'     => 'L',
            'status'   => 'printing'
        ],
    ];
}

// Handle form submit (adding a new order)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = trim($_POST['customer'] ?? '');
    $product  = trim($_POST['product'] ?? '');
    $size     = trim($_POST['size'] ?? '');
    $status   = $_POST['status'] ?? 'pending';

    if ($customer !== '' && $product !== '') {
        $_SESSION['orders'][] = [
            'customer' => $customer,
            'product'  => $product,
            'size'     => $size,
            'status'   => $status,
        ];
    }

    // Redirect to avoid resubmitting if the user refreshes
    header('Location: index.php');
    exit;
}

$orders = $_SESSION['orders'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Orders Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f4f4f4; text-align: left; }
        h1 { text-align: center; }
        form { display: flex; gap: 8px; margin-top: 20px; flex-wrap: wrap; }
        input, select, button { padding: 6px; }
    </style>
</head>
<body>

<h1>Orders Dashboard</h1>

<h2>Add New Order</h2>
<form method="post">
    <input name="customer" placeholder="Customer name" required>
    <input name="product" placeholder="Product" required>
    <input name="size" placeholder="Size (e.g. M)">
    <select name="status">
        <option value="pending">Pending</option>
        <option value="printing">Printing</option>
        <option value="shipped">Shipped</option>
    </select>
    <button type="submit">Add Order</button>
</form>

<h2>Current Orders</h2>
<table>
    <thead>
        <tr>
            <th>Customer</th>
            <th>Product</th>
            <th>Size</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= htmlspecialchars($order['customer']) ?></td>
            <td><?= htmlspecialchars($order['product']) ?></td>
            <td><?= htmlspecialchars($order['size']) ?></td>
            <td><?= htmlspecialchars($order['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>