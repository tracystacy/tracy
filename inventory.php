<!-- inventory.php for Fashion Store Part 2 -->
<?php
// Database connection
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = ""; // Default XAMPP password
$dbname = "fashion_store";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sample data insertion (run once or as needed)
$sql = "INSERT INTO inventory (item_name, bought, sold, in_stock, revenue) VALUES 
('Designer Dress', 100, 30, 70, 2100),
('Casual Jeans', 200, 50, 150, 1750),
('Sporty Sneakers', 150, 40, 110, 2240)";

if ($conn->query($sql) === TRUE) {
    // Data inserted
} else {
    // Handle error or assume data exists
}

// Fetch data
$sql = "SELECT * FROM inventory";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - Fashion Store</title>
    <link rel="stylesheet" href="style.css"> <!-- Reuse Part 1 CSS -->
</head>
<body>
    <header>
        <h1>Fashion Store Inventory</h1>
    </header>

    <section id="inventory">
        <h2>Inventory Tracking</h2>
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Bought</th>
                    <th>Sold</th>
                    <th>In Stock</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>" . $row["item_name"] . "</td>
                            <td>" . $row["bought"] . "</td>
                            <td>" . $row["sold"] . "</td>
                            <td>" . $row["in_stock"] . "</td>
                            <td>$" . $row["revenue"] . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No data available</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </section>

    <footer>
        <p>&copy; 2025 Fashion Store. All rights reserved.</p>
    </footer>
</body>
</html>