<?php
/**
 * @param string $username اسم المستخدم
 * @param string $courseName اسم الكورس الذي تم إرساله من الواجهة الأمامية
 * @return string|false مسار الشهادة المنشأة أو false في حالة الفشل
 */
function generateImageCertificate($username, $courseName) {
    // ====================================================================
    // === الجزء الجديد: تحديد مسار قالب الشهادة بناءً على اسم الكورس ===
    // ====================================================================
    $templatePath = '';
    
    // استخدام عبارة switch لاختيار القالب المناسب
    switch ($courseName) {
        case 'كورس اللغة الإنجليزية للمبتدئين':
            $templatePath = 'certificates/certificate_1.jpg';
            break;
        case 'كورس اللغة الإنجليزية للمستوى المتوسط':
            $templatePath = 'certificates/certificate_2.jpg';
            break;
        case 'كورس اللغة الإنجليزية للمستوى المتقدم':
            $templatePath = 'certificates/certificate_3.jpg';
            break;
        default:
            // في حالة عدم العثور على اسم الكورس، نستخدم قالب افتراضي أو نرجع خطأ
            error_log("خطأ: اسم الكورس غير صالح: " . $courseName);
            return false;
    }

    // ==========================================================
    // === مسارات الملفات (تحقق من أن هذه المسارات صحيحة!) ===
    // ==========================================================
    // مسار ملف الخط
    // تأكد أن هذا المسار صحيح
    $fontPath = 'fonts/Cairo-VariableFont_slnt,wght.ttf'; 

    // التأكد من وجود ملفات القالب والخط المحددة
    if (!file_exists($templatePath)) {
        error_log("خطأ: لم يتم العثور على قالب الشهادة في المسار: " . $templatePath);
        return false;
    }
    if (!file_exists($fontPath)) {
        error_log("خطأ: لم يتم العثور على ملف الخط في المسار: " . $fontPath);
        return false;
    }

    // إنشاء صورة من القالب
    $image = imagecreatefromjpeg($templatePath);

    if (!$image) {
        error_log("فشل imagecreatefromjpeg في تحميل القالب: " . $templatePath);
        return false;
    }

    // تحديد الألوان
    $textColor = imagecolorallocate($image, 0, 0, 0); // لون أسود للنص

    // تحديد أبعاد الصورة
    $imageWidth = imagesx($image);
    $imageHeight = imagesy($image);

    // ==========================================================
    // === كتابة اسم المستخدم ===
    // ==========================================================
    $usernameFontSize = 48; // حجم الخط
    // حساب حجم النص للحصول على الإحداثيات الصحيحة
    $usernameTextBox = imagettfbbox($usernameFontSize, 0, $fontPath, $username);
    $usernameTextWidth = $usernameTextBox[2] - $usernameTextBox[0];
    $usernameX = ($imageWidth - $usernameTextWidth) / 2; // توسيط أفقي
    $usernameY = 505; // إحداثي عمودي
    
    imagettftext($image, $usernameFontSize, 0, $usernameX, $usernameY, $textColor, $fontPath, $username);

    // ==========================================================
    // === إضافة التاريخ والتوقيع (تم تعديل الإحداثيات) ===
    // ==========================================================
    // يمكنك تعديل هذه النصوص كما تشاء
    $date = date('Y-m-d'); // التاريخ الحالي
    

    $smallFontSize = 24; // حجم خط صغير للتاريخ والتوقيع
    
    // تم تعديل الهامش الأيمن لزيادته
    $rightMargin = 489; 
    
    // تم تعديل الهامش من الأسفل لتقليله
    $bottomMargin = 270;

    // كتابة التاريخ
    $dateBox = imagettfbbox($smallFontSize, 0, $fontPath, $date);
    $dateX = $imageWidth - $rightMargin - ($dateBox[2] - $dateBox[0]);
    $dateY = $imageHeight - $bottomMargin;
    imagettftext($image, $smallFontSize, 0, $dateX, $dateY, $textColor, $fontPath, $date);



    // ==========================================================
    // === حفظ الشهادة المنشأة ===
    // ==========================================================
    // إنشاء مجلد لحفظ الشهادات إذا لم يكن موجودًا
    $outputDir = 'certificates/';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    
    // إنشاء اسم فريد للملف
    $fileName = 'certificate_' . md5($username . $courseName . time()) . '.png';
    $outputPath = $outputDir . $fileName;

    // حفظ الصورة
    if (imagepng($image, $outputPath)) {
        imagedestroy($image); // تحرير الذاكرة
        return $outputPath; // إعادة مسار الملف
    } else {
        error_log("فشل imagepng في حفظ الصورة في المسار: " . $outputPath);
        imagedestroy($image);
        return false;
    }
}
?>  
