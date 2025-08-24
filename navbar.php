<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - منصة تعليم اللغة الإنجليزية المجانية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;700&display=swap');

        :root {
            --primary-color: #3f51b5; /* أزرق داكن جذاب */
            --secondary-color: #4CAF50; /* أخضر للانجاز والنجاح */
            --text-color-dark: #333;
            --text-color-light: #f8f9fa;
            --bg-light: #f4f7fa;
            --bg-dark: #2c3e50; /* لون غامق للمناطق الداكنة */
            --gradient-start: #3f51b5;
            --gradient-end: #673ab7; /* بنفسجي لمسة إضافية */
        }

        body {
            font-family: 'Cairo', sans-serif; /* خط عربي أنيق */
            background-color: var(--bg-light);
            direction: rtl;
            text-align: right;
            color: var(--text-color-dark);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: var(--text-color-dark);
        }
        /* لتطبيق خط Poppins على النصوص الإنجليزية */
        body:lang(en) {
            font-family: 'Poppins', sans-serif;
        }


        /* شريط التنقل (Navbar) */
        .navbar {
            background: var(--gradient-start); /* لون ثابت أو تدرج */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-family: 'Poppins', sans-serif; /* اسم Engly بالخط الإنجليزي */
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
            margin-inline-start: 15px; /* هامش لليمين في RTL */
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -5px;
            right: 0; /* يبدأ من اليمين في RTL */
            background-color: var(--secondary-color);
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
            left: 0; /* يتوسع لليسار في RTL */
        }
        .nav-link:hover {
            color: rgba(255,255,255,0.8) !important;
        }

        /* أزرار التسجيل والدخول في Navbar */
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

        /* قسم البطل (Hero Section) */
        .hero-section {
            background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
            color: var(--text-color-light);
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden; /* لإخفاء أي جزء زائد من الأشكال */
            border-bottom-left-radius: 80px; /* زاوية دائرية سفلية يسار */
            border-bottom-right-radius: 80px; /* زاوية دائرية سفلية يمين */
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            filter: blur(50px);
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -100px;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            filter: blur(50px);
        }
        .hero-section h1 {
            font-size: 4em;
            margin-bottom: 25px;
            color: var(--text-color-light);
        }
        .hero-section p {
            font-size: 1.4em;
            margin-bottom: 50px;
            max-width: 800px;
            margin-inline: auto; /* لمركزة الفقرة */
            line-height: 1.6;
        }
        .btn-hero-action {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            font-size: 1.4em;
            padding: 15px 45px;
            border-radius: 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-hero-action:hover {
            background-color: #388e3c;
            border-color: #388e3c;
            transform: translateY(-3px); /* تأثير ارتفاع طفيف */
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        /* قسم الميزات */
        .features-section {
            padding: 80px 0;
            background-color: var(--bg-light);
        }
        .features-section h2 {
            color: var(--primary-color);
            margin-bottom: 60px;
            position: relative;
            padding-bottom: 10px;
        }
        .features-section h2::after {
            content: '';
            position: absolute;
            right: 0; /* من اليمين في RTL */
            bottom: 0;
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        .feature-card {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            min-height: 280px; /* لتوحيد ارتفاع البطاقات */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .feature-card:hover {
            transform: translateY(-10px); /* تأثير رفع البطاقة */
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .feature-card .icon {
            font-size: 3.5em;
            color: var(--primary-color);
            margin-bottom: 20px;
            transition: color 0.3s ease;
        }
        .feature-card:hover .icon {
            color: var(--secondary-color);
        }
        .feature-card h3 {
            color: var(--text-color-dark);
            font-size: 1.6em;
            margin-bottom: 15px;
        }
        .feature-card p {
            color: #666;
            line-height: 1.7;
            font-size: 0.95em;
        }

        /* التذييل (Footer) */
        .footer {
            background-color: var(--bg-dark);
            color: var(--text-color-light);
            padding: 40px 0;
            text-align: center;
            margin-top: 60px;
            border-top-left-radius: 80px; /* زاوية دائرية علوية يسار */
            border-top-right-radius: 80px; /* زاوية دائرية علوية يمين */
        }
        .footer p {
            margin-bottom: 0;
            font-size: 0.9em;
            color: rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>

 <?php
// تأكد من بدء الجلسة في بداية كل صفحة
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <!-- شعار الموقع -->
        <a class="navbar-brand" href="index.php">Engly</a>
        
        <!-- زر التبديل للوضع الصغير (Mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- الروابط الرئيسية -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="courses.php">الكورسات</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="about.php">عنا</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="contact.php">اتصل بنا</a>
                </li>
            </ul>

            <!-- أزرار تسجيل الدخول/الخروج، تظهر حسب حالة الجلسة -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user_id'])): // إذا كان المستخدم مسجل الدخول ?>
                    <li class="nav-item d-flex align-items-center me-2">
                        <span class="nav-link text-white-50 ms-3">أهلاً، <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-navbar-outline me-2" href="dashboard.php">لوحة التحكم</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-navbar-fill" href="logout.php">تسجيل الخروج</a>
                    </li>
                <?php else: // إذا لم يكن المستخدم مسجل الدخول ?>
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
