<?php
// ملف klash_facebook_report.php - واجهة ضرب بلاغات فيسبوك
// هذا الملف يجب وضعه في نفس المسار مع klash_tool.php

// يجب استبدال هذا برابط الصورة المربع الذي تريده أن يظهر
$image_url = "https://github.com/zmhmdalhmaqy-wq/nndnndkpqqpkwjs.git";

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💥 بلاغات فيسبوك | KLASH</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a2a00 50%, #000000 100%); /* خلفية سوداء مع تدرج أخضر خفيف */
            color: #e0e0e0; /* لون نص فاتح للخلفية الداكنة */
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #1a1a1a; /* لون أغمق للمربع الداخلي */
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 1px solid #333; /* حدود خفيفة للمربع */
        }
        .header-image {
            width: 100px;
            height: 100px;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 15px;
            border: 2px solid #5cb85c; /* إطار أخضر للصورة */
        }
        h2 {
            color: #4CAF50; /* أخضر فاتح للعناوين */
            margin-bottom: 10px;
            font-size: 1.5em;
        }
        p {
            color: #cccccc; /* لون نص رمادي فاتح */
            margin-bottom: 20px;
            font-size: 0.9em;
        }
        label {
            display: block;
            text-align: right;
            margin-bottom: 5px;
            font-weight: bold;
            color: #d0d0d0; /* لون نص Labels */
            font-size: 0.9em;
        }
        input[type="text"], select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            background-color: #2b2b2b; /* خلفية حقول الإدخال */
            color: #e0e0e0; /* نص حقول الإدخال */
            border: 1px solid #dc3545; /* **حدود حمراء لحقول الإدخال** */
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
            text-align: right;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        .file-upload {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border: 1px dashed #dc3545; /* **حدود حمراء لرفع الملفات** */
            padding: 10px;
            border-radius: 6px;
            background-color: #2b2b2b; /* خلفية داخلية لرفع الملفات */
        }
        .file-upload-btn {
            background-color: #dc3545; /* أحمر لزر رفع الصورة */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .file-upload-btn:hover {
            background-color: #c82333; /* أحمر أغمق عند التحويم */
        }
        #file-name {
            color: #cccccc;
            font-size: 0.8em;
        }
        .submit-btn {
            background-color: #007bff; /* أزرق لزر الإرسال (يمكن تغييره إذا أردت) */
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .submit-btn:hover {
            background-color: #0056b3;
        }
        #status-message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            min-height: 30px;
            background-color: #333; /* خلفية رسالة الحالة */
            color: #e0e0e0;
        }
        .reload-btn {
            background-color: #28a745; /* أخضر لزر إعادة الإرسال */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            font-weight: bold;
            display: none; /* يتم إظهاره بعد الإرسال */
            transition: background-color 0.3s;
        }
        .reload-btn:hover {
            background-color: #218838;
        }
        .footer {
            margin-top: 30px;
            font-size: 0.75em;
            color: #8a8d91;
        }
    </style>
</head>
<body>

<div class="container">
    <img src="<?= $image_url ?>" alt="صورة البلاغ" class="header-image">
    
    <h2>مرحباً بك في موقع إرسال بلاغات فيسبوك</h2>
    <p>يرجاء اتباع الخطوات بشكل جيد حتا تتمكن من رفع البلاغ بشكل صحيح ومضمون 100%.</p>

    <form id="report-form">
        <label for="report-type">قائمة اختر البلاغ:</label>
        <select id="report-type" name="report_type" required>
            <option value="" disabled selected>-- اختر نوع البلاغ --</option>
            <option value="ميت">ميت</option>
            <option value="طفل_9_سنوات">طفل عمر ٩ سنوات</option>
            <option value="مزيف">مزيف</option>
            <option value="ازعاج">إزعاج</option>
            <option value="انتحال">انتحال شخصية</option>
            <option value="ارهاب">إرهاب</option>
            <option value="مخدرات">مخدرات</option>
            <option value="مواد_اباحيه">مواد إباحية</option>
        </select>

        <label for="victim-name">يرجاء إدخال اسم الضحية بدقة:</label>
        <input type="text" id="victim-name" name="victim_name" placeholder="فرغ اسم الضحية" required>

        <label for="cliche">يرجاء إدخال الكليشيه مع رابط الضحية على الصورة:</label>
        <textarea id="cliche" name="cliche" placeholder="فراغ أدخل الكليشيه" required></textarea>

        <label for="real-link">يرجاء إدخال رابط الحساب الحقيقي مع بعض المنشورات:</label>
        <input type="text" id="real-link" name="real_link" placeholder="فراغ أدخل الرابط" required>

        <label>يرجاء أن تقوم برفع صورة كإثبات أو دليل لشركة الفيسبوك:</label>
        <input type="file" id="proof-image" name="proof_image" accept="image/*" style="display: none;">
        <div class="file-upload">
            <span id="file-name">لم يتم اختيار صورة</span>
            <label for="proof-image" class="file-upload-btn">رفع صورة</label>
        </div>

        <button type="submit" class="submit-btn" id="send-report-btn">إرسال البلاغ</button>
    </form>

    <div id="status-message"></div>

    <button class="reload-btn" onclick="location.reload()">إعادة إرسال بلاغ آخر</button>
    
    <div class="footer">
        حقوق المطور كلاشنكوف 2025/2026
    </div>
</div>

<script>
    document.getElementById('proof-image').addEventListener('change', function() {
        const fileName = this.files.length > 0 ? this.files[0].name : 'لم يتم اختيار صورة';
        document.getElementById('file-name').textContent = fileName;
    });

    document.getElementById('report-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const statusDiv = document.getElementById('status-message');
        const submitBtn = document.getElementById('send-report-btn');
        const reloadBtn = document.querySelector('.reload-btn');

        // 1. عرض حالة جاري الإرسال
        statusDiv.innerHTML = 'جاري إرسال البلاغ..................';
        statusDiv.style.backgroundColor = '#333'; /* خلفية رمادية داكنة */
        statusDiv.style.color = '#fff'; /* نص أبيض */
        submitBtn.disabled = true;

        // محاكاة عملية الإرسال لمدة 10 ثواني
        setTimeout(() => {
            // 2. تحديث رسالة النجاح
            statusDiv.innerHTML = 'تم إرسال بلاغك بنجاح ✅';
            statusDiv.style.backgroundColor = '#28a745'; /* خلفية خضراء */
            statusDiv.style.color = '#fff'; /* نص أبيض */
            
            // 3. إخفاء زر الإرسال وإظهار زر إعادة الإرسال
            submitBtn.style.display = 'none';
            reloadBtn.style.display = 'block';

            // ملاحظة: في بيئة حقيقية، هنا يتم إرسال البيانات عبر AJAX إلى سيرفر PHP لمعالجتها فعليًا
            
        }, 10000); // 10 ثواني

    });
</script>

</body>
</html>
