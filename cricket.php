<html>
<head>
    <title>Cricket</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
        }
        th, td {
            border: 2px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color:#A7D6EB;
        }
        h1 {
            text-align: center;
            font-family: Arial, sans-serif
        }
    </style>
</head>
<body bgcolor="#f2f2f2">
    <center>
        <h1>INDIAN CRICKET PLAYERS</h1>
        <?php
        $indianPlayers = array(
            "Virat Kohli",
            "Rohit Sharma",
            "Jasprit Bumrah",
            "Ravindra Jadeja",
            "Hardik Pandya",
            "Shubman Gill"
        );

        $playerEarnings = array(
            "Virat Kohli" => 23904,
            "Rohit Sharma" => 20000,
            "Jasprit Bumrah" => 15000,
            "Ravindra Jadeja" => 12000,
            "Hardik Pandya" => 10000,
            "Shubman Gill" => 8000
        );

        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>PLAYERS</th>";
        echo "<th>EARNINGS(Yearly)</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        foreach ($indianPlayers as $player) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($player) . "</td>";
            echo "<td>₹" . number_format($playerEarnings[$player]) . "</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        ?>
    </center>
</body>
</html>
