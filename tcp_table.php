<?php
include "functions.php";

// Check SNMP connection
if (!isSNMPAlive()) {
    die("<h2 style='color:red'>SNMP Agent not reachable!</h2>");
}

// Get TCP Table
$tcpTable = getTCPTable();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TCP Connection Table</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="container header-content">
            <h1 class="logo"> SNMP Manager</h1>

            <nav class="navbar">
                <a href="index.html" class="nav-item ">Dashboard</a>
                <a href="system.php" class="nav-item">System Group</a>
                <a href="tcp_table.php" class="nav-item active">TCP Table</a>
                <a href="tcp_stats.php" class="nav-item">TCP Stats</a>
            </nav>
        </div>
    </header>
    <div class="container">
        <table class="tcp-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Local Address</th>
                    <th>Local Port</th>
                    <th>Remote Address</th>
                    <th>Remote Port</th>
                    <th>State</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($tcpTable)): ?>
                    <tr>
                        <td colspan="6">No TCP connections found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tcpTable as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['local_ip']) ?></td>
                            <td><?= htmlspecialchars($row['local_port']) ?></td>
                            <td><?= htmlspecialchars($row['remote_ip']) ?></td>
                            <td><?= htmlspecialchars($row['remote_port']) ?></td>
                            <td><?= htmlspecialchars($row['state']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    </div>

    <footer>
        <p>Computer Networks 2 - SNMP and Security Assignment | Fall 2025 | Marah Zaid & Jana Droubi </p>
    </footer>
</body>

</html>