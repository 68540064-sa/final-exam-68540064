<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Changer</title>
    <style>
        /* สไตล์พื้นฐาน */
        body {
            font-family: 'Chakra Petch', sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            transition: background-color 0.5s ease; /* เพิ่มความสมูทตอนเปลี่ยนสี */
            background-color: #ffffff;
        }

        h1 {
            margin-bottom: 2rem;
            color: #333;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .button-group {
            display: flex;
            gap: 15px;
        }

        /* ตกแต่งปุ่ม */
        button {
            padding: 12px 25px;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            color: white;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        button:active {
            transform: scale(0.95);
        }

        /* สีเฉพาะของแต่ละปุ่ม */
        .btn-green  { background-color: #28a745; }
        .btn-orange { background-color: #fd7e14; }
        .btn-purple { background-color: #6f42c1; }
        .btn-clear  { background-color: #6c757d; }

        /* คลาสที่จะถูกเพิ่มเข้าไปใน body เมื่อกดปุ่ม */
        body.bg-green  { background-color: #d4edda; }
        body.bg-orange { background-color: #fff3cd; }
        body.bg-purple { background-color: #e2d9f3; }
        body.bg-clear  { background-color: #ffffff; }

    </style>
</head>
<body>

    <h1>เลือกเปลี่ยนสีพื้นหลัง</h1>

    <div class="button-group">
        <button class="btn-green" onclick="changeColor('bg-green')">เขียว</button>
        <button class="btn-orange" onclick="changeColor('bg-orange')">ส้ม</button>
        <button class="btn-purple" onclick="changeColor('bg-purple')">ม่วง</button>
        <button class="btn-clear" onclick="changeColor('bg-clear')">Clear</button>
    </div>

    <script>
        function changeColor(className) {
            // ลบ class พื้นหลังเดิมออกให้หมดก่อน
            document.body.className = '';
            
            // ใส่ class ใหม่ตามที่กดปุ่ม
            document.body.classList.add(className);
        }
    </script>

</body>
</html>