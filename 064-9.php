<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เครื่องคิดเลขอย่างง่าย</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background-color: #f4f4f4; }
        .calc-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; font-size: 16px; }
        .btn-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        button { padding: 10px; cursor: pointer; font-size: 18px; border: none; border-radius: 5px; background: #007bff; color: white; }
        button:hover { background: #0056b3; }
        .btn-clear { background: #6c757d; grid-column: span 2; }
        #result { margin-top: 20px; padding: 15px; background: #eee; text-align: center; font-weight: bold; border-radius: 5px; }
    </style>
</head>
<body>

<div class="calc-box">
    <h3>เครื่องคิดเลข</h3>
    
    <input type="number" id="num1" placeholder="ตัวเลขที่ 1">
    <input type="number" id="num2" placeholder="ตัวเลขที่ 2">

    <div class="btn-grid">
        <button onclick="doCalc('+')">+</button>
        <button onclick="doCalc('-')">-</button>
        <button onclick="doCalc('*')">*</button>
        <button onclick="doCalc('/')">/</button>
        <button class="btn-clear" onclick="clearFields()">ล้างข้อมูล (Clear)</button>
    </div>

    <div id="result">ผลลัพธ์จะแสดงตรงนี้</div>
</div>

<script>
    function doCalc(op) {
        // 1. ดึงค่าจาก input
        const v1 = document.getElementById('num1').value;
        const v2 = document.getElementById('num2').value;
        const resDiv = document.getElementById('result');

        // 2. ตรวจสอบว่ากรอกข้อมูลครบไหม (Validation)
        if (v1 === "" || v2 === "") {
            alert("กรุณากรอกตัวเลขให้ครบทั้ง 2 ช่อง!");
            resDiv.innerText = "กรอกข้อมูลไม่ครบ";
            resDiv.style.color = "red";
            return;
        }

        // 3. แปลงเป็นตัวเลข
        const n1 = parseFloat(v1);
        const n2 = parseFloat(v2);
        let output = 0;

        // 4. คำนวณ
        if (op === '+') output = n1 + n2;
        if (op === '-') output = n1 - n2;
        if (op === '*') output = n1 * n2;
        if (op === '/') {
            if (n2 === 0) {
                alert("ห้ามหารด้วยศูนย์!");
                resDiv.innerText = "Error: หารด้วย 0";
                return;
            }
            output = n1 / n2;
        }

        // 5. แสดงผล
        resDiv.innerText = "คำตอบคือ: " + output;
        resDiv.style.color = "black";
    }

    function clearFields() {
        document.getElementById('num1').value = "";
        document.getElementById('num2').value = "";
        document.getElementById('result').innerText = "ผลลัพธ์จะแสดงตรงนี้";
        document.getElementById('result').style.color = "black";
    }
</script>

</body>
</html>