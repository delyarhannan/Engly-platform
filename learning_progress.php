<?php
include_once 'auth_check.php';
include_once 'db_connection.php';

$user_id = $_SESSION['user_id'];
$username = htmlspecialchars($_SESSION['username']);
$user_progress_data = [];

// جلب معلومات الكورسات والدروس المكتملة لكل كورس
$stmt = $conn->prepare("
    SELECT
        c.course_id,
        c.course_name_ar,
        COUNT(l.lesson_id) AS total_lessons,
        COUNT(ulp.lesson_id) AS completed_lessons
    FROM
        courses c
    JOIN
        lessons l ON c.course_id = l.course_id
    LEFT JOIN
        user_lesson_progress ulp ON l.lesson_id = ulp.lesson_id AND ulp.user_id = ?
    GROUP BY
        c.course_id, c.course_name_ar
    ORDER BY
        c.course_id ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $user_progress_data[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - سجلي التعليمي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- تم تحديث رابط Font Awesome -->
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

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            direction: rtl;
            text-align: right;
            color: var(--text-color-dark);
            padding-top: 80px;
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
        .navbar {
            background: var(--gradient-start);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--text-color-light) !important;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover {
            color: rgba(255,255,255,0.8) !important;
        }
        .nav-link {
            color: var(--text-color-light) !important;
            font-weight: 400;
            margin-inline-start: 15px;
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -5px;
            right: 0;
            background-color: var(--secondary-color);
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }
        .nav-link:hover {
            color: rgba(255,255,255,0.8) !important;
        }
        .btn-navbar-outline {
            border: 1px solid var(--text-color-light);
            color: var(--text-color-light);
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
            margin-inline-start: 10px;
        }
        .btn-navbar-outline:hover {
            background-color: var(--text-color-light);
            color: var(--primary-color) !important;
        }
        .btn-navbar-fill {
            background-color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
            color: white;
            border-radius: 25px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }
        .btn-navbar-fill:hover {
            background-color: #388e3c;
            border-color: #388e3c;
        }

        /* Learning Progress Styles */
        .progress-section {
            padding: 50px 0;
        }
        .progress-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .progress-header h2 {
            color: var(--primary-color);
            font-size: 2.5em;
            margin-bottom: 10px;
            position: relative;
            padding-bottom: 10px;
            display: inline-block;
        }
        .course-progress-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .course-progress-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .course-progress-card h3 {
            color: var(--primary-color);
            font-size: 1.8em;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 5px;
        }
        .course-progress-card h3::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        .progress-bar-container {
            height: 25px;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .progress-bar-fill {
            height: 100%;
            background-color: var(--secondary-color);
            border-radius: 10px;
            text-align: center;
            color: white;
            font-weight: bold;
            transition: width 0.6s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .progress-text {
            font-size: 1.1em;
            color: var(--text-color-dark);
            margin-bottom: 20px;
        }
        .btn-view-course {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-view-course:hover {
            background-color: #303f9f;
            border-color: #303f9f;
        }

        .btn-get-certificate {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-get-certificate:hover {
            background-color: #388e3c;
            border-color: #388e3c;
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

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Engly</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav mb-2 mb-lg-0 me-auto">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">الكورسات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">عنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">اتصل بنا</a>
                    </li>
                </ul>

                <ul class="navbar-nav mb-2 mb-lg-0">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item d-flex align-items-center me-2">
                            <span class="nav-link text-white-50 ms-3">أهلاً، <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-navbar-outline me-2" href="dashboard.php">لوحة التحكم</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-navbar-fill" href="logout.php">تسجيل الخروج</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-navbar-outline me-2" href="login.php">تسجيل الدخول</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-navbar-fill" href="register.php">إنشاء حساب</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="progress-section container">
        <div class="progress-header">
            <h2>سجلي التعليمي</h2>
            <p class="lead">أهلاً بك <?php echo $username; ?>! هذا هو ملخص تقدمك في الكورسات </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php if (!empty($user_progress_data)): ?>
                <?php foreach ($user_progress_data as $course):
                    $progress_percentage = ($course['total_lessons'] > 0) ? round(($course['completed_lessons'] / $course['total_lessons']) * 100) : 0;
                ?>
                    <div class="col">
                        <div class="card course-progress-card">
                            <h3><?php echo htmlspecialchars($course['course_name_ar']); ?></h3>
                            <p class="progress-text">
                                أكملت <?php echo $course['completed_lessons']; ?> من أصل <?php echo $course['total_lessons']; ?> دروس.
                            </p>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: <?php echo $progress_percentage; ?>%;">
                                    <?php echo $progress_percentage; ?>%
                                </div>
                            </div>
                            
                            <?php if ($progress_percentage >= 100): ?>
                                <!-- السطر الذي تم تعديله -->
                                <a href="generate_certificate.php?user_id=<?php echo $user_id; ?>&course_id=<?php echo $course['course_id']; ?>" class="btn btn-get-certificate">
                                    احصل على شهادة <i class="fas fa-award"></i>
                                </a>
                            <?php else: ?>
                                <a href="lessons.php?course_id=<?php echo $course['course_id']; ?>" class="btn btn-view-course">
                                    متابعة الكورس <i class="fas fa-arrow-left"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="lead">لم تبدأ أي كورسات بعد. ابدأ رحلتك التعليمية من <a href="courses.php">صفحة الكورسات</a>!</p>
                    <a href="courses.php" class="btn btn-primary">تصفح الكورسات</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Engly. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
