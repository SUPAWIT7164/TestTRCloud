<!DOCTYPE html>
<html>
<head>
    <title>Triangle Star Generator</title>
</head>
<body>
    <form action="" method="post">
        Number of Star: <input type="text" name="star"> <button>Go</button>
    </form>

    <br>

    <?php
    // ตรวจสอบว่ามีการส่งข้อมูลจากฟอร์มและมีค่าที่ไม่ว่างเปล่า
    if (isset($_POST['star']) && !empty($_POST['star']) && $_POST['star'] !== '') {
        // รับค่าจากฟอร์มและแปลงเป็นตัวเลข
        $number = (int)$_POST['star'];
        
        // ตรวจสอบว่าค่าที่ป้อนเป็นตัวเลขที่มากกว่า 0 หรือไม่
        if ($number > 0) {
            // ตรวจสอบว่าเป็นเลขคู่หรือเลขคี่
            if ($number % 2 == 0) {
                // เลขคู่: สร้างสามเหลี่ยมหัวตั้ง
                for ($i = 1; $i <= $number; $i++) {
                    // แสดงเครื่องหมาย * ตามจำนวนแถว
                    for ($j = 1; $j <= $i; $j++) {
                        echo "*";
                    }
                    echo "<br>";
                }
            } else {
                // เลขคี่: สร้างสามเหลี่ยมหัวกลับ
                for ($i = $number; $i >= 1; $i--) {
                    // แสดงเครื่องหมาย * ตามจำนวนแถว (ลดลงทีละแถว)
                    for ($j = 1; $j <= $i; $j++) {
                        echo "*";
                    }
                    echo "<br>";
                }
            }
        } else {
            echo "<p style='color: red;'>กรุณาป้อนจำนวนที่มากกว่า 0</p>";
        }
    }
    ?>

</body>
</html>
