<?php
// تأكد من تضمين ملف التحقق من الصلاحيات أولاً
include_once 'auth_check.php';
// ثم تضمين ملف الاتصال بقاعدة البيانات
include_once 'db_connection.php';

$course_id = null;
$course_name = '';
$lessons = [];
$error_message = '';

// التحقق مما إذا تم تمرير course_id في الرابط
if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
    $course_id = (int)$_GET['course_id'];

    // جلب اسم الكورس
    $stmt = $conn->prepare("SELECT course_name_ar FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $course_result = $stmt->get_result();

    if ($course_result->num_rows > 0) {
        $course_row = $course_result->fetch_assoc();
        $course_name = $course_row['course_name_ar'];

        // جلب الدروس لهذا الكورس
        $stmt_lessons = $conn->prepare("SELECT lesson_id, lesson_title_ar, video_url, lesson_order FROM lessons WHERE course_id = ? ORDER BY lesson_order ASC");
        $stmt_lessons->bind_param("i", $course_id);
        $stmt_lessons->execute();
        $lessons_result = $stmt_lessons->get_result();

        if ($lessons_result->num_rows > 0) {
            while($row = $lessons_result->fetch_assoc()) {
                $lessons[] = $row;
            }
        } else {
            $error_message = "<div class='alert alert-info text-center' role='alert'>لا توجد دروس متاحة لهذا الكورس حالياً.</div>";
        }
    } else {
        $error_message = "<div class='alert alert-danger text-center' role='alert'>الكورس المطلوب غير موجود.</div>";
    }
    $stmt->close();
    if (isset($stmt_lessons)) {
        $stmt_lessons->close();
    }
} else {
    $error_message = "<div class='alert alert-danger text-center' role='alert'>لم يتم تحديد الكورس. الرجاء اختيار كورس من <a href='courses.php' class='alert-link'>صفحة الكورسات</a>.</div>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - دروس <?php echo htmlspecialchars($course_name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;700&display=swap');

        :root {
            --primary-color: #3f51b5;
            --secondary-color: #4CAF50;
            --text-color-dark: #333;
            --text-color-light: #f8f9fa;
            --bg-light: #f4f7fa;
            --bg-dark: #2c3e50;
            --gradient-start: #3f51b5;
            --gradient-end: #673ab7;
        }

        /* إضافة Flexbox على body لضمان بقاء الفوتر في الأسفل */
        html, body {
            height: 100%;
        }
        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            direction: rtl;
            text-align: right;
            color: var(--text-color-dark);
            display: flex;
            flex-direction: column;
            padding-top: 80px; /* لتجنب تداخل النافبار الثابت */
        }

        /* هذا العنصر يغطي المساحة المتبقية ويدفع الفوتر للأسفل */
        .content-wrap {
            flex-grow: 1;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--text-color-dark);
        }
        body:lang(en) {
            font-family: 'Poppins', sans-serif;
        }
        
        /* Navbar styles */
        @media (max-width: 991.98px) {
            .navbar-nav {
                flex-direction: column;
                align-items: flex-end;
            }
            .navbar-nav .nav-item {
                width: 100%;
                text-align: right;
                margin-inline-start: 0;
            }
            .navbar-nav .nav-link {
                padding: 10px 15px;
            }
        }
        
        /* Lessons Section Styles */
        .lessons-section {
            padding: 50px 0;
        }
        .lessons-section h2 {
            color: var(--primary-color);
            margin-bottom: 50px;
            position: relative;
            padding-bottom: 10px;
        }
        /* .lessons-section h2::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        } */

        .lesson-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .lesson-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .lesson-card .card-body {
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .lesson-card .lesson-icon {
            font-size: 2em;
            color: var(--secondary-color);
            margin-inline-end: 20px; /* هامش لليسار في RTL */
        }
        .lesson-card .lesson-title {
            font-size: 1.4em;
            color: var(--text-color-dark);
            font-weight: 600;
            flex-grow: 1;
        }
        .lesson-card .btn-go-lesson {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-go-lesson:hover {
            background-color: #303f9f;
            border-color: #303f9f;
        }

        /* Footer styles */
        .footer {
            background-color: var(--bg-dark);
            color: var(--text-color-light);
            padding: 40px 0;
            text-align: center;
            margin-top: 60px;
            border-top-left-radius: 80px;
            border-top-right-radius: 80px;
        }
        .footer p {
            margin-bottom: 0;
            font-size: 0.9em;
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>
    <div class="content-wrap">
        <?php include 'navbar.php'; ?>
        <section class="lessons-section container">
            <?php if ($error_message): ?>
                <?php echo $error_message; ?>
                <div class="text-center mt-4">
                    <a href="courses.php" class="btn btn-primary">العودة إلى الكورسات</a>
                </div>
            <?php else: ?>
                <h2 class="text-center">دروس كورس: <?php echo htmlspecialchars($course_name); ?></h2>
                <div class="row row-cols-1 g-3">
                    <?php if (!empty($lessons)): ?>
                        <?php foreach ($lessons as $lesson): ?>
                            <div class="col">
                                <div class="card lesson-card">
                                    <div class="card-body">
                                        <i class="fas fa-play-circle lesson-icon"></i>
                                        <span class="lesson-title"><?php echo htmlspecialchars($lesson['lesson_order'] . '. ' . $lesson['lesson_title_ar']); ?></span>
                                        <a href="lesson_detail.php?lesson_id=<?php echo $lesson['lesson_id']; ?>" class="btn btn-go-lesson">ابدأ الدرس <i class="fas fa-arrow-left"></i></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-5">
                            <p class="lead">لا توجد دروس متاحة لهذا الكورس حالياً.</p>
                            <a href="courses.php" class="btn btn-primary">العودة إلى الكورسات</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Engly. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>