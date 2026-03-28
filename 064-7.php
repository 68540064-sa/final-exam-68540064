<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Formatter</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        h2 { color: #1a73e8; }
        input[type="time"] {
            padding: 10px;
            font-size: 1.2rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            margin-bottom: 1rem;
            width: 80%;
            outline: none;
        }
        input[type="time"]:focus { border-color: #1a73e8; }
        #result {
            margin-top: 1.5rem;
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            min-height: 1.5em;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>แปลงรูปแบบเวลา</h2>
    <input type="time" id="timeInput" step="1" onchange="formatTime()">
    
    <div id="result">กรุณาเลือกเวลา</div>
</div>

<script>
    function formatTime() {
        const timeVal = document.getElementById('timeInput').value;
        const resultDisplay = document.getElementById('result');

        if (timeVal) {
            // แยกข้อความด้วยเครื่องหมาย :
            const parts = timeVal.split(':');
            
            let hh = parts[0];
            let mm = parts[1];
            let ss = parts[2] || "00"; // กรณีบาง Browser ไม่คืนค่า ss มาให้

            // แสดงผลลัพธ์
            resultDisplay.innerText = `${parseInt(hh)} ชั่วโมง ${parseInt(mm)} นาที ${parseInt(ss)} วินาที`;
        } else {
            resultDisplay.innerText = "กรุณาเลือกเวลา";
        }
    }
</script>

</body>
</html>