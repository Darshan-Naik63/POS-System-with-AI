<?php
// Check PHP session configuration
echo "<h2>PHP Session Configuration</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";

$settings = [
    'session.save_handler',
    'session.save_path',
    'session.use_cookies',
    'session.use_only_cookies',
    'session.cookie_lifetime',
    'session.cookie_path',
    'session.cookie_domain',
    'session.cookie_secure',
    'session.cookie_httponly',
    'session.gc_maxlifetime',
    'session.gc_probability',
    'session.gc_divisor'
];

foreach ($settings as $setting) {
    $value = ini_get($setting);
    echo "<tr><td>$setting</td><td>" . ($value === false ? 'Not set' : htmlspecialchars($value)) . "</td></tr>";
}

echo "</table>";

// Check if session save path is writable
$save_path = session_save_path();
if (empty($save_path)) {
    $save_path = sys_get_temp_dir();
}

echo "<h3>Session Save Path Check</h3>";
echo "<p><strong>Path:</strong> $save_path</p>";

if (is_dir($save_path)) {
    echo "<p style='color:green;'>✓ Directory exists</p>";
    if (is_writable($save_path)) {
        echo "<p style='color:green;'>✓ Directory is writable</p>";
    } else {
        echo "<p style='color:red;'>✗ Directory is NOT writable - This is the problem!</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Directory does NOT exist - This is the problem!</p>";
}

// List session files
echo "<h3>Session Files in Directory</h3>";
if (is_dir($save_path)) {
    $files = glob($save_path . '/sess_*');
    if ($files) {
        echo "<p>Found " . count($files) . " session file(s):</p>";
        echo "<ul>";
        foreach (array_slice($files, 0, 10) as $file) {
            echo "<li>" . basename($file) . " - " . date("Y-m-d H:i:s", filemtime($file)) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange;'>No session files found</p>";
    }
} else {
    echo "<p style='color:red;'>Cannot list files - directory doesn't exist</p>";
}
?>
