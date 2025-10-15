<?php
$file = fopen("data.csv", "r");

echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>CSV Table</title>';
echo '<style>
  body{font-family:Arial,sans-serif;background:#f5f6f8;padding:32px}
  h1{text-align:center;margin-bottom:20px}
  table{border-collapse:collapse;margin:0 auto;background:#fff;box-shadow:0 2px 10px rgba(0,0,0,.08)}
  th,td{padding:10px 14px;border:1px solid #ddd;text-align:left}
  th{background:#0d6efd;color:#fff}
  tr:nth-child(even){background:#f9fbff}
</style></head><body>';

echo '<h1>CSV Data Table</h1>';
echo '<table>';
echo '<tr><th>Id</th><th>Name</th><th>Group</th><th>Email</th></tr>';

if ($file !== false) {
    // If your CSV's first row is headers, uncomment the next line:
    // fgetcsv($file);

    while (($row = fgetcsv($file)) !== false) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row[0] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($row[1] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($row[2] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($row[3] ?? '') . '</td>';
        echo '</tr>';
    }
    fclose($file);
} else {
    echo '<tr><td colspan="4">Unable to open data.csv</td></tr>';
}

echo '</table>';
echo '</body></html>';
