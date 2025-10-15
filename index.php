<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>php_check_syntax</h1>
    <h1><?php echo "hee hee"?></h1>

$file = fopen("data.csv", "r"); // open file for reading

if ($file) {
    echo "<ul>";
    while (($row = fgetcsv($file)) !== false) {
        // join CSV columns with commas
        echo "<li>" . implode(", ", $row) . "</li>";
    }
    echo "</ul>";
    fclose($file);
} else {
    echo "Failed to open file.";
}
?>
</body>
</html>