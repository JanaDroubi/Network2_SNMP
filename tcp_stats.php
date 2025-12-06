<?php
include "functions.php";

// TCP Group names and their OIDs
$tcpStatsOIDs = [
    "RtoAlgorithm" => "1.3.6.1.2.1.6.1.0",
    "RtoMin" => "1.3.6.1.2.1.6.2.0",
    "RtoMax" => "1.3.6.1.2.1.6.3.0",
    "MaxConn" => "1.3.6.1.2.1.6.4.0",
    "ActiveOpens" => "1.3.6.1.2.1.6.5.0",
    "PassiveOpens" => "1.3.6.1.2.1.6.6.0",
    "AttemptFails" => "1.3.6.1.2.1.6.7.0",
    "EstabResets" => "1.3.6.1.2.1.6.8.0",
    "CurrEstab" => "1.3.6.1.2.1.6.9.0",
    "InSegs" => "1.3.6.1.2.1.6.10.0",
    "OutSegs" => "1.3.6.1.2.1.6.11.0",
    "RetransSegs" => "1.3.6.1.2.1.6.12.0",
    "ConnTable" => "1.3.6.1.2.1.6.13.0", // table, use snmp2_walk
    "InErrs" => "1.3.6.1.2.1.6.14.0",
    "OutRsts" => "1.3.6.1.2.1.6.15.0"
];

// Get the TCP statistics using a function
$tcpStats = [];
foreach ($tcpStatsOIDs as $name => $oid) {
    if ($name == "ConnTable") {
        // For the table, we can use snmp2_walk to get multiple rows
        $value = @snmp2_walk("127.0.0.1", "public", $oid);
        $tcpStats[$name] = $value ? implode("<br>", $value) : "N/A";
    } else {
        $value = @snmp2_get("127.0.0.1", "public", $oid);
        $tcpStats[$name] = $value !== false ? str_replace(['STRING: ', '"'], '', $value) : "N/A";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TCP Statistics</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="container header-content">
            <h1 class="logo"> SNMP Manager</h1>
            <nav class="navbar">
                <a href="index.html" class="nav-item ">Dashboard</a>
                <a href="system.php" class="nav-item">System Group</a>
                <a href="tcp_table.php" class="nav-item">TCP Table</a>
                <a href="tcp_stats.php" class="nav-item active">TCP Stats</a>
            </nav>
        </div>
    </header>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>OID</th>
                    <th>Value</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tcpStatsOIDs as $name => $oid): ?>
                    <tr>
                        <td><?= $name ?></td>
                        <td><?= $oid ?></td>
                        <td><?= $tcpStats[$name] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>



    </div>

    <footer>
        <p>Computer Networks 2 - SNMP and Security Assignment | Fall 2025 | Marah Zaid & Jana Droubi </p>
    </footer>
</body>

</html>