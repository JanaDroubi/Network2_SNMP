<?php
include "functions.php";

// Editable OIDs
$editableOIDs = [
    "sysContact" => "1.3.6.1.2.1.1.4.0",
    "sysName" => "1.3.6.1.2.1.1.5.0",
    "sysLocation" => "1.3.6.1.2.1.1.6.0"
];

// Handle POST update
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $name = $_POST['update'];
    if (isset($editableOIDs[$name]) && isset($_POST[$name]) && trim($_POST[$name]) !== "") {
        $value = substr(trim($_POST[$name]), 0, 64); // Limit to 64 chars
        $success = setSNMPValue($editableOIDs[$name], $value);
        if ($success) {
            $message = "$name updated successfully.";
        } else {
            $message = "Failed to update $name. Check SNMP write permissions.";
        }
    }
}

// All System Group OIDs
$systemGroupOIDs = [
    "sysDescr" => "1.3.6.1.2.1.1.1.0",
    "sysObjectID" => "1.3.6.1.2.1.1.2.0",
    "sysUpTime" => "1.3.6.1.2.1.1.3.0",
    "sysContact" => "1.3.6.1.2.1.1.4.0",
    "sysName" => "1.3.6.1.2.1.1.5.0",
    "sysLocation" => "1.3.6.1.2.1.1.6.0"
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>System Group</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f4f4f4;
        }

        input[type="text"] {
            width: 80%;
            padding: 5px;
        }

        .btn {
            padding: 6px 12px;
            margin-left: 5px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .alert {
            padding: 10px;
            margin-top: 10px;
            border-radius: 4px;
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>

<body>
    <header>
        <div class="container header-content">
            <h1 class="logo"> SNMP Manager</h1>

            <nav class="navbar">
                <a href="index.html" class="nav-item ">Dashboard</a>
                <a href="system.php" class="nav-item active">System Group</a>
                <a href="tcp_table.php" class="nav-item">TCP Table</a>
                <a href="tcp_stats.php" class="nav-item">TCP Stats</a>
            </nav>
        </div>
    </header>

    <div class="container">

        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Object</th>
                    <th>OID</th>
                    <th>Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($systemGroupOIDs as $name => $oid):
                    $value = getSNMPValue($oid); ?>
                    <tr>
                        <td><?= htmlspecialchars($name) ?></td>
                        <td><?= htmlspecialchars($oid) ?></td>
                        <td>
                            <?php if (isset($editableOIDs[$name])): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="text" name="<?= htmlspecialchars($name) ?>"
                                        value="<?= htmlspecialchars($value) ?>">
                                    <button type="submit" name="update" value="<?= htmlspecialchars($name) ?>"
                                        class="btn">Update</button>
                                </form>
                            <?php else: ?>
                                <?= htmlspecialchars($value) ?>
                            <?php endif; ?>
                        </td>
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