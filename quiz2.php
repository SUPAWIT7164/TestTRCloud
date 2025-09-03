<!DOCTYPE html>
<html>
<head>
    <title>Ratio Calculator</title>
</head>
<body>
    <p>ผู้ใช้กรอกได้ 1 ช่อง</p>
    <form action="" method="post">
        <table border="1" style="width:20%;">
            <tbody>
                <tr>
                    <td style="text-align:center;"><b>100</b></td>
                    <td style="text-align:center;"><b>7</b></td>
                    <td style="text-align:center;"><b>107</b></td>
                    <td style="text-align:center;"><b>3</b></td>
                    <td style="text-align:center;"><b>104</b></td>
                </tr>
                <tr>
                    <td><input type="text" name="v100" value="<?php echo isset($_POST['v100']) ? htmlspecialchars($_POST['v100']) : ''; ?>"></td>
                    <td><input type="text" name="v7" value="<?php echo isset($_POST['v7']) ? htmlspecialchars($_POST['v7']) : ''; ?>"></td>
                    <td><input type="text" name="v107" value="<?php echo isset($_POST['v107']) ? htmlspecialchars($_POST['v107']) : ''; ?>"></td>
                    <td><input type="text" name="v3" value="<?php echo isset($_POST['v3']) ? htmlspecialchars($_POST['v3']) : ''; ?>"></td>
                    <td><input type="text" name="v104" value="<?php echo isset($_POST['v104']) ? htmlspecialchars($_POST['v104']) : ''; ?>"></td>
                </tr>
            </tbody>
        </table>
        <br>
        <button type="submit">GO</button>
        <a href="quiz2.php">Clear</a>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // รับค่าจากฟอร์ม
        $v100 = isset($_POST['v100']) ? trim($_POST['v100']) : '';
        $v7 = isset($_POST['v7']) ? trim($_POST['v7']) : '';
        $v107 = isset($_POST['v107']) ? trim($_POST['v107']) : '';
        $v3 = isset($_POST['v3']) ? trim($_POST['v3']) : '';
        $v104 = isset($_POST['v104']) ? trim($_POST['v104']) : '';

        // ตรวจสอบว่ามีการป้อนค่าอย่างน้อย 1 ช่อง
        $inputCount = 0;
        if (!empty($v100)) $inputCount++;
        if (!empty($v7)) $inputCount++;
        if (!empty($v107)) $inputCount++;
        if (!empty($v3)) $inputCount++;
        if (!empty($v104)) $inputCount++;

        if ($inputCount == 1) {
            // คำนวณอัตราส่วน
            $ratio = 0;
            $baseValue = 0;

            // หาค่าที่ป้อนและคำนวณอัตราส่วน
            if (!empty($v100)) {
                $baseValue = 100;
                $ratio = $v100 / $baseValue;
            } elseif (!empty($v7)) {
                $baseValue = 7;
                $ratio = $v7 / $baseValue;
            } elseif (!empty($v107)) {
                $baseValue = 107;
                $ratio = $v107 / $baseValue;
            } elseif (!empty($v3)) {
                $baseValue = 3;
                $ratio = $v3 / $baseValue;
            } elseif (!empty($v104)) {
                $baseValue = 104;
                $ratio = $v104 / $baseValue;
            }

            // คำนวณค่าอื่นๆ โดยไม่ปัดเศษ (เหมือนเว็บหลัก)
            $calculated_v100 = 100 * $ratio;
            $calculated_v7 = 7 * $ratio;
            $calculated_v107 = 107 * $ratio;
            $calculated_v3 = 3 * $ratio;
            $calculated_v104 = 104 * $ratio;

            // แสดงผลลัพธ์ในช่องเดิม
            echo "<script>";
            echo "document.getElementsByName('v100')[0].value = '" . $calculated_v100 . "';";
            echo "document.getElementsByName('v7')[0].value = '" . $calculated_v7 . "';";
            echo "document.getElementsByName('v107')[0].value = '" . $calculated_v107 . "';";
            echo "document.getElementsByName('v3')[0].value = '" . $calculated_v3 . "';";
            echo "document.getElementsByName('v104')[0].value = '" . $calculated_v104 . "';";
            echo "</script>";
        } elseif ($inputCount > 1) {
            echo "<p style='color: red;'>กรุณาป้อนตัวเลขในช่องเดียวเท่านั้น</p>";
        } else {
            echo "<p style='color: orange;'>กรุณาป้อนตัวเลขในช่องใดช่องหนึ่ง</p>";
        }
    }
    ?>
</body>
</html>
