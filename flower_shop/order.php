<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bloom Haven - Order Now</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🌸 Bloom Haven – Order Flowers 🌸</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="order.php">Order Now</a>
</nav>

<section>
    <h2>Place Your Order</h2>

    <form method="post" action="save_order.php">
        <label>Your Name:</label>
        <input type="text" name="name" required>

        <label>Flower Type:</label>
        <select name="flower">
            <option value="Roses">Roses</option>
            <option value="Sunflowers">Sunflowers</option>
            <option value="Lotus">Lotus</option>
            <option value="Orchids">Orchids</option>
            <option value="Tulips">Tulips</option>
        </select>

        <label>Quantity:</label>
        <input type="number" name="qty" required>

        <button type="submit">Submit Order</button>
    </form>

</section>

<footer>
    <p>© 2025 Bloom Haven. All rights reserved.</p>
</footer>

</body>
</html>
