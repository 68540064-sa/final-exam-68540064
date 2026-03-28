<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Multiplication Table (5-18)</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f4f4f4; }
        .container { background: white; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { padding: 10px; font-size: 18px; width: 150px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; font-size: 18px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 5px; margin-left: 10px; }
        button:hover { background: #218838; }
        #output { margin-top: 20px; text-align: left; font-size: 20px; line-height: 1.6; display: inline-block; }
        .row { border-bottom: 1px solid #eee; padding: 5px 0; }
    </style>
</head>
<body>

    <div class="container">
        <h2>ตารางสูตรคูณ (คูณ 5 ถึง 18)</h2>
        <input type="number" id="myNumber" placeholder="ใส่ตัวเลขที่นี่">
        <button onclick="showTable()">สร้างตาราง</button>
        
        <br>
        <div id="output"></div>
    </div>

    <script>
        function showTable() {
            // 1. ดึงค่าจากช่อง Input
            var num = document.getElementById("myNumber").value;
            var display = document.getElementById("output");

            // 2. ตรวจสอบว่ากรอกตัวเลขหรือยัง
            if (num === "") {
                alert("กรุณาใส่ตัวเลขก่อนครับ");
                return;
            }

            // 3. เริ่มสร้างข้อความสูตรคูณ
            var resultHTML = "<strong>แม่สูตรคูณเลข " + num + "</strong><br><br>";

            // 4. วนลูปตั้งแต่ 5 ถึง 18 ตามโจทย์
            for (var i = 5; i <= 18; i++) {
                resultHTML += "<div class='row'>" + num + " x " + i + " = " + (num * i) + "</div>";
            }

            // 5. นำข้อมูลไปแสดงในหน้าเว็บ
            display.innerHTML = resultHTML;
        }
    </script>

</body>
</html>