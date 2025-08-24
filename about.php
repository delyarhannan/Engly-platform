<?php
session_start();
// تحديد اسم المستخدم إذا كان مسجل الدخول
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - عنا</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            margin-inline-start: 15px; /* RTL equivalent of margin-left */
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -5px;
            right: 0; /* Align from right for RTL */
            background-color: var(--secondary-color);
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover::after {
            width: 100%;
            left: 0; /* Expand to left for RTL */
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
            margin-inline-start: 10px; /* RTL equivalent of margin-left */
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

        /* About Section Styles */
        .about-section {
            padding: 60px 0;
            text-align: right;
        }
        .about-section h2 {
            color: var(--primary-color);
            font-size: 2.8em;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
            display: inline-block;
        }
        .about-section h2::after {
            content: '';
            position: absolute;
            right: 0;
            left: 0;
            margin: auto;
            bottom: 0;
            width: 100px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        .about-section p {
            font-size: 1.15em;
            line-height: 1.8;
            margin-bottom: 20px;
            color: var(--text-color-dark);
        }
        .about-image {
            max-width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-top: 30px;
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

    <section class="about-section container">
        <div class="row">
            <div class="col-12">
                <h2>من نحن</h2>
                <p>
                    مرحبًا بك في Engly، بوابتك لتعلم اللغة الإنجليزية بفعالية ومتعة! نحن نؤمن بأن تعلم لغة جديدة يجب أن يكون تجربة ممتعة ومتاحة للجميع. هدفنا هو تقديم محتوى تعليمي عالي الجودة ومصمم بعناية ليناسب جميع المستويات، من المبتدئين إلى المستويات المتقدمة.
                </p>
                <p>
                    في Engly، ستجد مجموعة واسعة من الكورسات المتخصصة في قواعد اللغة، المفردات، الاستماع، المحادثة، وحتى التحضير للاختبارات الدولية. دروسنا مصممة لتكون تفاعلية ومبتكرة، مع التركيز على التطبيق العملي للمهارات اللغوية.
                </p>
                <p>
                فريقنا من المعلمين وخبراء اللغة ملتزمون بتقديم أفضل تجربة تعليمية لك. نحن نحدث محتوانا باستمرار لضمان مواكبته لأحدث الأساليب التعليمية واحتياجات المتعلمين. انضم إلينا اليوم وابدأ رحلتك نحو إتقان اللغة الإنجليزية!
                </p>
                <br><br>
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