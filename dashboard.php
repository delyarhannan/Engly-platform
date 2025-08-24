<?php
// تأكد من تضمين ملف التحقق من الصلاحيات أولاً
include_once 'auth_check.php';
// ثم تضمين ملف الاتصال بقاعدة البيانات
include_once 'db_connection.php';

// معلومات المستخدم متاحة الآن في $_SESSION (username, user_id, user_level)
$username = htmlspecialchars($_SESSION['username']);
$user_id = $_SESSION['user_id'];
$user_level = $_SESSION['user_level']; // لاستخدامها لاحقاً إذا أردت تخصيص المحتوى

// هنا يمكنك جلب بيانات خاصة بلوحة التحكم، مثلاً الكورسات التي سجل بها المستخدم
// حالياً، سنبقيها بسيطة ونعرض رسالة ترحيبية.
// في المستقبل: استعلام لجلب الكورسات المسجل بها المستخدم، أو تقدمه.

$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - لوحة تحكم <?php echo $username; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- تم تعديل رابط Font Awesome ليصبح صحيحاً -->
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
            background: linear-gradient(90deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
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
            margin-inline-end: 15px;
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
            margin-inline-end: 10px;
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
        .navbar-nav {
            list-style: none;
            padding-right: 0;
            margin-right: 0;
            display: flex;
            align-items: center;
        }
        .navbar-collapse {
            display: flex;
            justify-content: space-between;
        }
        @media (max-width: 991.98px) {
            .navbar-nav {
                flex-direction: column;
                align-items: flex-end;
            }
            .navbar-nav .nav-item {
                width: 100%;
                text-align: right;
                margin-inline-end: 0;
            }
            .navbar-nav .nav-link {
                padding: 10px 15px;
            }
            .navbar-collapse {
                flex-direction: column;
            }
        }
        
        /* Dashboard Specific Styles */
        .dashboard-section {
            padding: 50px 0;
            text-align: center;
        }
        .dashboard-section h2 {
            color: var(--primary-color);
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 10px;
            font-size: 2.5em;
        }
      

        /* ✨ تأكدنا من أن البطاقات في نفس الارتفاع و العرض ✨ */
        .row-equal-height > .col {
             /* هذا يجعل جميع الأعمدة (col) في الصف لها نفس الارتفاع */
            display: flex;
        }
        .dashboard-card {
            background-color: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            width: 100%; /* ✨ هذا يضمن أن البطاقة تملأ عرض عمودها بالكامل ✨ */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
        }
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .dashboard-card .card-icon {
            font-size: 3.5em;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        .dashboard-card h3 {
            font-size: 1.6em;
            color: var(--text-color-dark);
            margin-bottom: 15px;
            font-weight: 600;
        }
        .dashboard-card p {
            color: #666;
            font-size: 1em;
            /* منع النص من التجاوز بشكل لا نهائي */
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dashboard-card .btn-dashboard {
            margin-top: 15px;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-dashboard:hover {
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

    <?php include 'navbar.php'; ?>

    <section class="dashboard-section container">
        <h2 class="text-center">لوحة تحكم المستخدم</h2>
        <p class="lead text-center mb-5">أهلاً بك ، <?php echo $username; ?> ! هنا يمكنك إدارة ملفك الشخصي ومتابعة تقدمك.</p>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 row-equal-height">
            <div class="col">
                <div class="card dashboard-card">
                    <i class="fas fa-book-open card-icon"></i>
                    <h3>كورساتي</h3>
                    <p>استكشف جميع الكورسات المتاحة وابدأ رحلتك التعليمية.</p>
                    <a href="courses.php" class="btn btn-dashboard">تصفح الكورسات</a>
                </div>
            </div>
            <div class="col">
                <div class="card dashboard-card">
                    <i class="fas fa-user-circle card-icon"></i>
                    <h3>ملفي الشخصي</h3>
                    <p>تعديل معلومات حسابك، كلمة المرور، والمزيد.</p>
                    <a href="profile.php" class="btn btn-dashboard">تعديل الملف</a>
                </div>
            </div>
            <div class="col">
                <div class="card dashboard-card">
                    <i class="fas fa-clipboard-list card-icon"></i>
                    <h3>سجلي التعليمي</h3>
                    <p>راجع الدروس التي أكملتها وتابع تقدمك.</p>
                    <a href="learning_progress.php" class="btn btn-dashboard">عرض السجل</a>
                </div>
            </div>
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