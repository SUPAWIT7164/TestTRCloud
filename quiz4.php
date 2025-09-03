<!DOCTYPE html>
<html>
<head>
    <!-- โหลด jQuery library สำหรับการจัดการ AJAX และ DOM manipulation -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- โหลด Chart.js library สำหรับสร้างกราฟและแผนภูมิ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
    <style type="text/css">
        /* CSS สำหรับ Chart.js animation และ rendering */
        @-webkit-keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}
        @keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}
        .chartjs-render-monitor{-webkit-animation:chartjs-render-animation 0.001s;animation:chartjs-render-animation 0.001s;}
    </style>
</head>
<body>
    <!-- สร้างตารางเพื่อจัดวางกราฟ 2 อันข้างๆ กัน -->
    <table style="width:100%;">
        <tbody>
            <tr>
                <!-- คอลัมน์ซ้ายสำหรับกราฟแท่ง (Bar Chart) -->
                <td style="width:50%;">
                    <!-- Chart.js size monitor สำหรับ responsive design -->
                    <div class="chartjs-size-monitor" style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                        <div class="chartjs-size-monitor-expand" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                            <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div>
                        </div>
                        <div class="chartjs-size-monitor-shrink" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                            <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                        </div>
                    </div>
                    <!-- Canvas element สำหรับกราฟแท่ง -->
                    <canvas id="chart1" width="947" height="473" style="display: block; width: 947px; height: 473px;" class="chartjs-render-monitor"></canvas>
                </td>
                <!-- คอลัมน์ขวาสำหรับกราฟวงกลม (Pie Chart) -->
                <td>
                    <!-- Chart.js size monitor สำหรับ responsive design -->
                    <div class="chartjs-size-monitor" style="position: absolute; inset: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                        <div class="chartjs-size-monitor-expand" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                            <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0"></div>
                        </div>
                        <div class="chartjs-size-monitor-shrink" style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                            <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                        </div>
                    </div>
                    <!-- Canvas element สำหรับกราฟวงกลม -->
                    <canvas id="chart2" width="947" height="473" style="display: block; width: 947px; height: 473px;" class="chartjs-render-monitor"></canvas>
                </td>
            </tr>
        </tbody>
    </table>

    <script>
        // URL ของ API ที่จะดึงข้อมูลมาแสดงในกราฟ
        var url = "https://www.trcloud.co/test/api.php";
        
        // ใช้ jQuery AJAX เพื่อดึงข้อมูลจาก API
        $.ajax({
            url: url, // URL ของ API
            type: "post", // ใช้ POST method
            dataType: "json", // รับข้อมูลในรูปแบบ JSON
            success: function(res){ // ฟังก์ชันที่จะทำงานเมื่อดึงข้อมูลสำเร็จ

                // สร้างอาร์เรย์สำหรับเก็บ labels (ชื่อเมือง) และ data (จำนวนประชากร)
                var labels	= [];
                var data 	= [];

                // วนลูปผ่านข้อมูลที่ได้จาก API
                $.each(res,function(index,item){
                    labels.push(item.City); // เพิ่มชื่อเมืองลงในอาร์เรย์ labels
                    data.push(item.Population); // เพิ่มจำนวนประชากรลงในอาร์เรย์ data
                });

                // สร้างกราฟแท่ง (Bar Chart) - กราฟแรก
                var ctx = document.getElementById("chart1").getContext('2d'); // ดึง canvas context
                var myChart = new Chart(ctx, { // สร้าง Chart object
                    type: 'bar', // กำหนดประเภทเป็นกราฟแท่ง
                    data: {
                        labels: labels, // ใช้ชื่อเมืองเป็น labels
                        datasets: [{
                            label: 'Range by Country', // ชื่อของ dataset
                            data: data, // ใช้ข้อมูลจำนวนประชากร
                            backgroundColor: [ // สีพื้นหลังของแท่งกราฟ (โปร่งใส)
                                'rgba(255, 99, 132, 0.2)', //red
                                'rgba(54, 162, 235, 0.2)', //blue
                                'rgba(255, 206, 86, 0.2)', //yellow
                                'rgba(75, 192, 192, 0.2)', //green
                                'rgba(153, 102, 255, 0.2)', //purple
                                'rgba(255, 159, 64, 0.2)', //orange
                                'rgba(255, 99, 132, 0.2)', //red
                                'rgba(54, 162, 235, 0.2)', //blue
                                'rgba(255, 206, 86, 0.2)', //yellow
                                'rgba(75, 192, 192, 0.2)', //green
                                'rgba(153, 102, 255, 0.2)', //purple
                                'rgba(255, 159, 64, 0.2)'
                            ],
                            borderColor: [ // สีขอบของแท่งกราฟ (ทึบ)
                                'rgba(255,99,132,1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)',
                                'rgba(255,99,132,1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1 // ความหนาของขอบ
                        }]
                    },
                    options: {
                        scales: {
                            y: { // การตั้งค่าแกน Y
                                beginAtZero: true, // เริ่มต้นที่ 0
                                ticks: {
                                    callback: function(value) { // ฟังก์ชันสำหรับจัดรูปแบบตัวเลข
                                        return value.toLocaleString('en-US', {useGrouping: false});
                                    }
                                }
                            }
                        }
                    }
                });

                // สร้างกราฟวงกลม (Pie Chart) - กราฟที่สอง
                var ctx = document.getElementById("chart2").getContext('2d'); // ดึง canvas context
                var myChart = new Chart(ctx, { // สร้าง Chart object
                    type: 'pie', // กำหนดประเภทเป็นกราฟวงกลม
                    data: {
                        labels: labels, // ใช้ชื่อเมืองเป็น labels
                        datasets: [{
                            label: 'Range by Country', // ชื่อของ dataset
                            data: data, // ใช้ข้อมูลจำนวนประชากร
                            backgroundColor: [ // สีพื้นหลังของแต่ละส่วน (โปร่งใส)
                                'rgba(255, 99, 132, 0.2)', //red
                                'rgba(54, 162, 235, 0.2)', //blue
                                'rgba(255, 206, 86, 0.2)', //yellow
                                'rgba(75, 192, 192, 0.2)', //green
                                'rgba(153, 102, 255, 0.2)', //purple
                                'rgba(255, 159, 64, 0.2)', //orange
                                'rgba(255, 99, 132, 0.2)', //red
                                'rgba(54, 162, 235, 0.2)', //blue
                                'rgba(255, 206, 86, 0.2)', //yellow
                                'rgba(75, 192, 192, 0.2)', //green
                                'rgba(153, 102, 255, 0.2)', //purple
                                'rgba(255, 159, 64, 0.2)'
                            ],
                            borderColor: [ // สีขอบของแต่ละส่วน (ทึบ)
                                'rgba(255,99,132,1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)',
                                'rgba(255,99,132,1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1 // ความหนาของขอบ
                        }]
                    },
                    options: {
                        responsive: true, // ทำให้กราฟ responsive
                        maintainAspectRatio: false, // ไม่รักษาอัตราส่วนคงที่
                        plugins: {
                            tooltip: { // การตั้งค่า tooltip เมื่อ hover
                                callbacks: {
                                    label: function(context) { // ฟังก์ชันสำหรับแสดงข้อมูลใน tooltip
                                        return context.label + ': ' + context.parsed.toLocaleString('en-US', {useGrouping: false});
                                    }
                                }
                            },
                            datalabels: { // การตั้งค่าการแสดงข้อมูลบนกราฟ
                                formatter: function(value) { // ฟังก์ชันสำหรับจัดรูปแบบตัวเลข
                                    return value.toLocaleString('en-US', {useGrouping: false});
                                }
                            }
                        },
                        scales: {
                            y: { // การตั้งค่าแกน Y (สำหรับกราฟวงกลมจะไม่แสดง)
                                beginAtZero: true, // เริ่มต้นที่ 0
                                max: 1.0, // ค่าสูงสุด
                                ticks: {
                                    stepSize: 0.1, // ขั้นของตัวเลข
                                    callback: function(value) { // ฟังก์ชันสำหรับจัดรูปแบบตัวเลข
                                        return value.toLocaleString('en-US', {useGrouping: false});
                                    }
                                },
                                grid: {
                                    display: true // แสดงเส้นตาราง
                                }
                            },
                            x: { // การตั้งค่าแกน X (สำหรับกราฟวงกลมจะไม่แสดง)
                                display: false // ซ่อนแกน X
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
