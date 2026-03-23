<!DOCTYPE html>
<html>
<head>
    <title>PHP Multiplication Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 30px;
            background-color: #f0f8ff;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
        }
        td, th {
            border: 2px solid black;
            padding: 8px 12px;
        }
        th {
            background-color: #add8e6;
        }
        input {
            padding: 5px;
            margin: 5px;
            width: 60px;
        }
        button {
            padding: 5px 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Multiplication Table Generator</h2>

<form method="post">
    Enter a number: 
    <input type="number" name="number" min="1" value="">
    <button type="submit">Generate Table</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["number"])) {
    $num = intval($_POST["number"]);
    echo "<h3>Multiplication Table (1 to $num)</h3>";
    echo "<table>";

    // Header row
    echo "<tr><th>x</th>";
    for ($col = 1; $col <= $num; $col++) {
        echo "<th>$col</th>";
    }
    echo "</tr>";

    // Table rows
    for ($row = 1; $row <= $num; $row++) {
        echo "<tr>";
        echo "<th>$row</th>"; // row header
        for ($col = 1; $col <= $num; $col++) {
            echo "<td>" . ($row * $col) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
