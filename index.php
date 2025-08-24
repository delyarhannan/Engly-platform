<?php
session_start(); // ابدأ الجلسة هنا

// تضمين ملف الاتصال بقاعدة البيانات
include_once 'db_connection.php';

// ... باقي كود PHP إذا كان موجودًا
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - منصة تعليم اللغة الإنجليزية المجانية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @import url('https://fonts.googleapis.org/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;700&display=swap');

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
        
        /* تنسيق الزر الثاني لاختبار المستوى */
        /* الآن يشبه تنسيق الزر الأول تمامًا ولكن بلون مختلف */
        .btn-level-test {
            background-color: var(--bg-dark); /* اللون الأسود الغامق */
            border-color: var(--bg-dark);
            font-size: 1.4em; /* نفس حجم الخط */
            padding: 15px 45px; /* نفس المسافات الداخلية */
            border-radius: 30px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-level-test:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-3px);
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
        /* الكود المسؤول عن الخط الأخضر تحت العنوان */
        .features-section h2::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 150px; /* تم زيادة العرض لجعله أطول */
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

        /* حاوية الأزرار لتنسيق أفضل */
        .hero-buttons {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 25px; /* مسافة بين الزر والفقرة */
        }
        .hero-buttons .btn {
            width: auto;
            min-width: 280px;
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
<?php include 'navbar.php'; ?>

    <header class="hero-section">
        <div class="container">
            <h1>تعلم الإنجليزية مجانًا مع Engly</h1>
            <p>منصة Engly تقدم لك رحلة شاملة لتعلم اللغة الإنجليزية من الصفر حتى الاحتراف، بأسلوب تفاعلي وممتع، وكل ذلك مجانًا بالكامل.</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-hero-action btn-lg">ابدأ رحلتك التعليمية الآن!</a>
                <a href="level_test.php" class="btn btn-level-test btn-lg">اختبر مستواك الآن!</a>
            </div>
        </div>
    </header>

    <section class="features-section">
        <div class="container">
            <!-- تم تغيير الكلاس من text-center إلى text-right لمحاذاة العنوان لليمين -->
            <h2 class="text-right mb-5">لماذا تختار Engly؟</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-play-circle icon"></i>
                        <h3>دروس فيديو متجددة</h3>
                        <p>استمتع بدروس فيديو مختارة بعناية من أفضل المصادر، لتناسب جميع مستويات التعلم.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-pencil-alt icon"></i>
                        <h3>تمارين تفاعلية وممتعة</h3>
                        <p>عزز فهمك ومهاراتك مع تمارين متنوعة وتفاعلية أثناء كل درس.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-award icon"></i>
                        <h3>شهادات إنجاز معتمدة</h3>
                        <p>احصل على شهادة قابلة للتحميل عند إكمال كل مستوى، تقديراً لجهودك.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-search-dollar icon"></i> <h3>اختبار تحديد مستوى دقيق</h3>
                        <p>ابدأ رحلتك من المستوى المناسب لك تمامًا بناءً على اختبار تحديد مستوى شامل.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-comment-dots icon"></i>
                        <h3>تطوير جميع المهارات</h3>
                        <p>نركز على القراءة، الكتابة، الاستماع، والمحادثة لتعليم متكامل.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="feature-card">
                        <i class="fas fa-infinity icon"></i>
                        <h3>محتوى مجاني بالكامل</h3>
                        <p>كل الموارد والدورات متاحة مجانًا، بدون أي رسوم أو اشتراكات مخفية.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>© 2025 Engly. جميع الحقوق محفوظة.</p>
        </div>
    </footer>   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>