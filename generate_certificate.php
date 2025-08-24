<?php
// تضمين ملفات التحقق من الجلسة والاتصال بقاعدة البيانات
include_once 'db_connection.php';
include_once 'auth_check.php';
include_once 'generate_image_certificate.php';

// التأكد من أن المستخدم مسجل الدخول فقط
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// جلب معرف المستخدم ومعرف الكورس من الرابط
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// التأكد من أن المستخدم يطلب شهادته الخاصة فقط
if ($user_id !== $_SESSION['user_id']) {
    $message = "غير مصرح لك بإنشاء شهادة لمستخدم آخر.";
    $message_type = "danger";
} else if ($user_id > 0 && $course_id > 0) {

    // ==========================================================
    // === خطوة 1: التحقق من اكتمال جميع دروس الكورس ===
    // ==========================================================
    $sql_check_completion = "
        SELECT
            COUNT(l.lesson_id) AS total_lessons,
            COUNT(ulp.lesson_id) AS completed_lessons
        FROM
            lessons l
        LEFT JOIN
            user_lesson_progress ulp ON l.lesson_id = ulp.lesson_id AND ulp.user_id = ?
        WHERE
            l.course_id = ?
    ";
    $stmt_check = $conn->prepare($sql_check_completion);
    $stmt_check->bind_param("ii", $user_id, $course_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $completion_row = $result_check->fetch_assoc();
    $stmt_check->close();

    $total_lessons = $completion_row['total_lessons'];
    $completed_lessons = $completion_row['completed_lessons'];

    if ($total_lessons > 0 && $completed_lessons === $total_lessons) {
        // ==========================================================
        // === خطوة 2: جلب اسم المستخدم واسم الكورس ===
        // ==========================================================
        $sql_get_info = "
            SELECT u.username, c.course_name_ar AS course_name
            FROM users u
            JOIN courses c ON c.course_id = ?
            WHERE u.user_id = ?
        ";
        $stmt_info = $conn->prepare($sql_get_info);
        $stmt_info->bind_param("ii", $course_id, $user_id);
        $stmt_info->execute();
        $result_info = $stmt_info->get_result();
        
        if ($result_info->num_rows > 0) {
            $row = $result_info->fetch_assoc();
            $username = $row['username'];
            $course_name = $row['course_name'];

            // ==========================================================
            // === خطوة 3: استدعاء دالة إنشاء الشهادة ===
            // ==========================================================
            $certificate_path = generateImageCertificate($username, $course_name);

            if ($certificate_path) {
                // ==========================================================
                // === خطوة 4: تحديث/إضافة مسار الشهادة في الجدول الجديد ===
                // ==========================================================
                $update_sql = "
                    INSERT INTO user_course_progress (user_id, course_id, certificate_path)
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE certificate_path = VALUES(certificate_path)
                ";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("iis", $user_id, $course_id, $certificate_path);
                
                if ($update_stmt->execute()) {
                    // الرسالة المحدثة
                    $message = "تم إصدار الشهادة بنجاح! يمكنك الآن معاينتها وتنزيلها.";
                    $message_type = "success";
                } else {
                    $message = "تم إنشاء الشهادة ولكن فشل تحديث قاعدة البيانات. يرجى مراجعة الخطأ: " . $update_stmt->error;
                    $message_type = "warning";
                }
                $update_stmt->close();
            } else {
                $message = "فشل في إنشاء الشهادة. يرجى التحقق من مسارات القالب والخط.";
                $message_type = "danger";
            }
        } else {
            $message = "خطأ: لم يتم العثور على بيانات المستخدم أو الكورس.";
            $message_type = "danger";
        }
        $stmt_info->close();

    } else {
        $message = "لا يمكنك إصدار شهادة لهذا الكورس. يجب إكمال جميع الدروس أولاً.";
        $message_type = "danger";
    }

} else {
    $message = "طلب غير صالح. يرجى التأكد من اختيار كورس صحيح.";
    $message_type = "danger";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - نتيجة الإصدار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap');
        body {
            background-color: #f4f7fa;
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            text-align: right;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 800px;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .btn-back {
            margin-top: 20px;
            background-color: #3f51b5;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            background-color: #303f9f;
        }
        .certificate-preview {
            max-width: 100%;
            height: auto;
            border: 2px solid #ddd;
            border-radius: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="alert alert-<?php echo $message_type; ?> text-center" role="alert">
            <h4 class="alert-heading">نتيجة العملية</h4>
            <hr>
            <p class="mb-0"><?php echo $message; ?></p>
        </div>
        
        <?php 
        if (isset($certificate_path) && $certificate_path && $message_type === 'success') { ?>
            <h5 class="mt-4">مبارك! نتمنى لك دوام التوفيق ومزيدًا من النجاح</h5>
            <img src="<?php echo htmlspecialchars($certificate_path); ?>" alt="Certificate" class="certificate-preview">
            <a href="<?php echo htmlspecialchars($certificate_path); ?>" class="btn btn-back mt-3" download>
                تنزيل الشهادة <i class="fas fa-download"></i>
            </a>
        <?php } ?>

        <a href="learning_progress.php" class="btn btn-back">
            العودة إلى سجلي التعليمي <i class="fas fa-arrow-left"></i>
        </a>
    </div>
</body>
</html>
