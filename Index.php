<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Add Transaction</h2>
        <form method="post" action="create.php">
            <label>Item</label>
            <input type="text" name="item" required>
            <label>Price</label>
            <input type="number" name="price" required>
            <label>Quantity</label>
            <input type="number" name="qty" required>
            <button type="submit">Save</button>
        </form>
        <p><a href="Read.php">View Transactions</a></p>
    </div>
</div>