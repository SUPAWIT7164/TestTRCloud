<?php
// กำหนดข้อมูล Array1 (Code และ Name)
$array1 = [
    ['Code' => '101', 'Name' => 'AAA'],
    ['Code' => '102', 'Name' => 'BBB'],
    ['Code' => '103', 'Name' => 'CCC']
];

// กำหนดข้อมูล Array2 (Code และ City)
$array2 = [
    ['Code' => '103', 'City' => 'Singapore'],
    ['Code' => '102', 'City' => 'Tokyo'],
    ['Code' => '101', 'City' => 'Bangkok']
];

// สร้าง lookup array จาก Array2 โดยใช้ Code เป็น key
$cityLookup = [];
foreach ($array2 as $item) {
    $cityLookup[$item['Code']] = $item['City'];
}

// สร้าง Output array โดยการ merge ข้อมูล
$output = [];
foreach ($array1 as $item) {
    $code = $item['Code'];
    $name = $item['Name'];
    $city = isset($cityLookup[$code]) ? $cityLookup[$code] : 'ไม่พบข้อมูล';
    
    $output[] = [
        'Code' => $code,
        'Name' => $name,
        'City' => $city
    ];
}
?>

<html>
<head></head>
<body>
    <b>Array1</b>
    <table border="1">
        <thead>
            <tr><th>Code</th><th>Name</th></tr>
        </thead>
        <tbody>
            <?php foreach ($array1 as $row): ?>
            <tr>
                <td><?php echo $row['Code']; ?></td>
                <td><?php echo $row['Name']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <b>Array2</b>
    <table border="1">
        <thead>
            <tr><th>Code</th><th>City</th></tr>
        </thead>
        <tbody>
            <?php foreach ($array2 as $row): ?>
            <tr>
                <td><?php echo $row['Code']; ?></td>
                <td><?php echo $row['City']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <hr>
    <br>
    <b>Output</b>
    <table border="1">
        <thead>
            <tr><th>Code</th><th>Name</th><th>City</th></tr>
        </thead>
        <tbody>
            <?php foreach ($output as $row): ?>
            <tr>
                <td><?php echo $row['Code']; ?></td>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['City']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
