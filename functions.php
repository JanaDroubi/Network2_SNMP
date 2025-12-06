<?php
// SNMP agent configuration
$agentIP = "127.0.0.1"; // Change to your SNMP agent IP
$communityRead = "public";
$communityWrite = "private";

// Enable error reporting for development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if SNMP agent is reachable
function isSNMPAlive()
{
    global $agentIP, $communityRead;
    $test = @snmp2_get($agentIP, $communityRead, "1.3.6.1.2.1.1.1.0"); // sysDescr
    return $test !== false;
}

// Get SNMP single value
function getSNMPValue($oid)
{
    global $agentIP, $communityRead;
    $value = @snmp2_get($agentIP, $communityRead, $oid);
    return $value !== false ? str_replace(["STRING: ", '"'], "", $value) : "N/A";
}

// Set SNMP value
function setSNMPValue($oid, $value)
{
    global $agentIP, $communityWrite;
    return @snmp2_set($agentIP, $communityWrite, $oid, "s", $value);
}

// Convert TCP state integer to human-readable name
function tcpStateName($state)
{
    $states = [
        1 => "closed",
        2 => "listen",
        3 => "synSent",
        4 => "synReceived",
        5 => "established",
        6 => "finWait1",
        7 => "finWait2",
        8 => "closeWait",
        9 => "lastAck",
        10 => "closing",
        11 => "timeWait",
        12 => "deleteTCB"
    ];
    return $states[$state] ?? "unknown";
}

// Get TCP Connection Table
function getTCPTable()
{
    global $agentIP, $communityRead;

    $stateCol = @snmp2_walk($agentIP, $communityRead, "1.3.6.1.2.1.6.13.1.1") ?: [];
    $localAddrCol = @snmp2_walk($agentIP, $communityRead, "1.3.6.1.2.1.6.13.1.2") ?: [];
    $localPortCol = @snmp2_walk($agentIP, $communityRead, "1.3.6.1.2.1.6.13.1.3") ?: [];
    $remoteAddrCol = @snmp2_walk($agentIP, $communityRead, "1.3.6.1.2.1.6.13.1.4") ?: [];
    $remotePortCol = @snmp2_walk($agentIP, $communityRead, "1.3.6.1.2.1.6.13.1.5") ?: [];

    $tcpTable = [];
    $count = min(count($stateCol), count($localAddrCol), count($localPortCol), count($remoteAddrCol), count($remotePortCol));

    for ($i = 0; $i < $count; $i++) {
        $state = intval(str_replace("INTEGER: ", "", $stateCol[$i]));
        $local_ip = str_replace("STRING: ", "", $localAddrCol[$i]);
        $local_port = intval(str_replace("INTEGER: ", "", $localPortCol[$i]));
        $remote_ip = str_replace("STRING: ", "", $remoteAddrCol[$i]);
        $remote_port = intval(str_replace("INTEGER: ", "", $remotePortCol[$i]));

        $tcpTable[] = [
            "local_ip" => $local_ip,
            "local_port" => $local_port,
            "remote_ip" => $remote_ip === '0.0.0.0' ? '-' : $remote_ip,
            "remote_port" => $remote_port === 0 ? '-' : $remote_port,
            "state" => tcpStateName($state)
        ];
    }

    return $tcpTable;
}

// Get TCP Statistics (items 1-15)
function getTCPStats()
{
    global $agentIP, $communityRead;
    $names = [
        1 => "tcpRtoAlgorithm",
        2 => "tcpRtoMin",
        3 => "tcpRtoMax",
        4 => "tcpMaxConn",
        5 => "tcpActiveOpens",
        6 => "tcpPassiveOpens",
        7 => "tcpAttemptFails",
        8 => "tcpEstabResets",
        9 => "tcpCurrEstab",
        10 => "tcpInSegs",
        11 => "tcpOutSegs",
        12 => "tcpRetransSegs",
        13 => "tcpConnTable",
        14 => "tcpInErrs",
        15 => "tcpOutRsts"
    ];

    $stats = [];
    for ($i = 1; $i <= 15; $i++) {
        $oid = "1.3.6.1.2.1.6.$i";
        $value = @snmp2_get($agentIP, $communityRead, $oid);
        $stats[$names[$i]] = $value !== false ? str_replace(["STRING: ", '"'], "", $value) : "N/A";
    }
    return $stats;
}
?>