<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
</head>
<body>
    <h1>Your Cart</h1>
    <?php if (!empty($cart)): ?>
        <form method="post" action="update_cart.php">
            <table>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($cart as $id => $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="0"></td>
                        <td>₱<?= number_format($item['price'] / 100, 2) ?></td>
                        <td>₱<?= number_format(($item['price'] * $item['quantity']) / 100, 2) ?></td>
                        <td>
                            <button type="submit" name="remove_item" value="<?= $id ?>">Remove</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <button type="submit" name="update_cart">Update Cart</button>
            <button type="submit" name="clear_cart">Clear Cart</button>
        </form>
        <form method="post" action="checkout.php">
            <button type="submit">Checkout</button>
        </form>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <a href="index.php">Continue Shopping</a>
</body>
</html>