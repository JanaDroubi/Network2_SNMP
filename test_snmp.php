<?php
$agentIP = "127.0.0.1"; // Local SNMP agent
$communityRead = "public"; // SNMP read community
$communityWrite = "private"; // SNMP write community

// Test a common SNMP OID: sysDescr (system description)
$oid = "1.3.6.1.2.1.1.1.0"; // sysDescr

// Try to get the value
$value = @snmp2_get($agentIP, $communityRead, $oid);

if ($value === false) {
    echo "❌ Could not get SNMP response. Check agent IP, community, or SNMP service.";
} else {
    $value = str_replace(['STRING: ', '"'], '', $value);
    echo "✅ SNMP is working!\n";
    echo "sysDescr: $value";
}

// Optional: Test SNMP set (write)
//$newValue = "Test SNMP";
//$result = @snmp2_set($agentIP, $communityWrite, $oid, "s", $newValue);
//echo $result ? "✅ SNMP set worked" : "❌ SNMP set failed";
?>