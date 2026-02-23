<?php
spl_autoload_extensions(".php");
spl_autoload_register(function($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class). '.php';
    if (file_exists($file)) include($file);
});

use Database\MySQLWrapper;

$mysqli = new MySQLWrapper();

$createTableQuery = "
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    major VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

$mysqli->query("TRUNCATE TABLE students");

echo "Running CREATE TABLE...\n";

$ok = $mysqli->query($createTableQuery);
if (!$ok) {
    die("CREATE TABLE failed\n");
}

echo "Table created or already exists.\n";

$studentsData = [
    ['Alice', 20, 'Computer Science'],
    ['Bob', 22, 'Mathematics'],
    ['Charlie', 21, 'Physics'],
    ['David', 23, 'Chemistry'],
    ['Eve', 20, 'Biology'],
    ['Frank', 22, 'History'],
    ['Grace', 21, 'English Literature'],
    ['Hannah', 23, 'Art History'],
    ['Isaac', 20, 'Economics'],
    ['Jack', 24, 'Philosophy'],
];

foreach ($studentsData as $s) {
    $q = "INSERT INTO students (name, age, major) VALUES ('$s[0]', $s[1], '$s[2]')";
    $mysqli->query($q);
}

echo "Inserted data.\n";

$result = $mysqli->query("SELECT * FROM students");
while ($row = $result->fetch_assoc()) {
    print_r($row);
}


echo "=== 1. fetch_assoc() ===\n";

$selectQuery = "SELECT * FROM students";
$result = $mysqli->query($selectQuery);

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " is studying " . $row['major'] . "\n";
}

echo "=== 2. fetch_all(MYSQLI_ASSOC) ===\n";

$selectQuery = "SELECT * FROM students";
$result = $mysqli->query($selectQuery);

$allRows = $result->fetch_all(MYSQLI_ASSOC);

foreach ($allRows as $row) {
    echo $row['name'] . " (age " . $row['age'] . "), major: " . $row['major'] . "\n";
}

echo "=== 3. UPDATE majors ===\n";

$updates = [
    ['Alice', 'Physics'],
    ['Bob', 'Art History'],
    ['Charlie', 'Philosophy'],
    ['David', 'Economics'],
];

foreach ($updates as $update) {
    $name = $update[0];
    $newMajor = $update[1];
    $updateQuery = "UPDATE students SET major='$newMajor' WHERE name='$name'";
    $mysqli->query($updateQuery);
}

// 更新結果を確認
$selectQuery = "SELECT * FROM students";
$result = $mysqli->query($selectQuery);
while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " -> " . $row['major'] . "\n";
}


echo "=== 4. DELETE some students ===\n";

$studentsToDelete = ['Alice', 'Bob', 'Charlie'];

foreach ($studentsToDelete as $studentName) {
    $deleteQuery = "DELETE FROM students WHERE name='$studentName'";
    $mysqli->query($deleteQuery);
}

// 削除後の残りを確認
$selectQuery = "SELECT * FROM students";
$result = $mysqli->query($selectQuery);
while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . ", Name: " . $row['name'] .
         ", Age: " . $row['age'] . ", Major: " . $row['major'] . "\n";
}