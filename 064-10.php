<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>FizzBuzz Test</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .box { border: 2px solid #333; padding: 20px; display: inline-block; border-radius: 10px; }
        input { padding: 10px; font-size: 18px; width: 200px; }
        button { padding: 10px 20px; font-size: 18px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 5px; }
        #display { margin-top: 20px; font-size: 40px; font-weight: bold; color: blue; }
    </style>
</head>
<body>

    <div class="box">
        <h2>โปรแกรม FizzBuzz (1-100)</h2>
        <input type="number" id="num" placeholder="ใส่เลข 1-100" min="1" max="100">
        <button onclick="check()">ตกลง</button>
        
        <div id="display">ผลลัพธ์จะแสดงตรงนี้</div>
    </div>

    <script>
        function check() {
            // 1. รับค่าจากช่อง input
            var x = document.getElementById("num").value;
            var output = document.getElementById("display");

            // 2. ตรวจสอบว่ามีค่าว่าง หรือ ไม่ใช่ 1-100 หรือไม่
            if (x === "" || x < 1 || x > 100) {
                alert("กรุณาใส่เลข 1 ถึง 100 เท่านั้น!");
                output.innerText = "กรอกเลขผิด";
                return;
            }

            // แปลงค่าเป็นตัวเลข
            var n = parseInt(x);

            // 3. เช็คเงื่อนไขตามลำดับ (a, b, c, d)
            if (n % 3 === 0 && n % 5 === 0) {
                // c. หารทั้ง 3 และ 5 ลงตัว
                output.innerText = "FizzBuzz";
            } 
            else if (n % 3 === 0) {
                // a. หาร 3 ลงตัว
                output.innerText = "Fizz";
            } 
            else if (n % 5 === 0) {
                // b. หาร 5 ลงตัว
                output.innerText = "Buzz";
            } 
            else {
                // d. ไม่ตรงเงื่อนไข แสดงเลขเดิม
                output.innerText = n;
            }
        }
    </script>

</body>
</html>