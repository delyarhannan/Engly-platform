<?php
// تأكد من تضمين ملف التحقق من الصلاحيات أولاً
include_once 'auth_check.php';
// ثم تضمين ملف الاتصال بقاعدة البيانات
include_once 'db_connection.php';

$lesson_id = null;
$lesson_title = 'الدرس';
$video_url = '';
$lesson_content = '';
$error_message = '';
$user_id = $_SESSION['user_id'] ?? null;

// التحقق مما إذا تم تمرير lesson_id في الرابط
if (isset($_GET['lesson_id']) && is_numeric($_GET['lesson_id'])) {
    $lesson_id = (int)$_GET['lesson_id'];

    // جلب تفاصيل الدرس
    $stmt = $conn->prepare("SELECT l.lesson_title_ar, l.video_url, c.course_name_ar, l.course_id
                            FROM lessons l
                            JOIN courses c ON l.course_id = c.course_id
                            WHERE l.lesson_id = ?");
    $stmt->bind_param("i", $lesson_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $lesson = $result->fetch_assoc();
        $lesson_title = $lesson['lesson_title_ar'];
        $video_url = $lesson['video_url'];
        $course_name = $lesson['course_name_ar'];
        $course_id_from_db = $lesson['course_id'];
    } else {
        $error_message = "<div class='alert alert-danger text-center' role='alert'>الدرس المطلوب غير موجود.</div>";
    }
    $stmt->close();
} else {
    $error_message = "<div class='alert alert-danger text-center' role='alert'>لم يتم تحديد الدرس. الرجاء اختيار درس من <a href='courses.php' class='alert-link'>صفحة الكورسات</a>.</div>";
}

// دالة لتحويل رابط YouTube العادي إلى رابط تضمين (embed)
function getYoutubeEmbedUrl($url) {
    if (strpos($url, 'youtube.com/embed/') !== false || strpos($url, 'youtu.be/embed/') !== false) {
        return $url;
    }
    $pattern = '/(?:https?:\/\/)?(?:www\.)?(?:m\.)?(?:youtube\.com|youtu\.be)\/(?:watch\?v=|embed\/|v\/|)([\w-]{11})(?:\S+)?/';
    if (preg_match($pattern, $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0&enablejsapi=1'; // إضافة enablejsapi=1 لتفعيل JavaScript API
    }
    return '';
}

$embed_video_url = getYoutubeEmbedUrl($video_url);

// التحقق مما إذا كان الدرس قد تم إكماله بالفعل بواسطة هذا المستخدم
$is_lesson_completed = false;
if ($lesson_id && $user_id) {
    $stmt_check_completed = $conn->prepare("SELECT COUNT(*) FROM user_lesson_progress WHERE user_id = ? AND lesson_id = ?");
    $stmt_check_completed->bind_param("ii", $user_id, $lesson_id);
    $stmt_check_completed->execute();
    $stmt_check_completed->bind_result($count);
    $stmt_check_completed->fetch();
    $stmt_check_completed->close();
    if ($count > 0) {
        $is_lesson_completed = true;
    }
}
// أغلق الاتصال بقاعدة البيانات هنا بعد الانتهاء من جميع العمليات
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engly - <?php echo htmlspecialchars($lesson_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmRjRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
        
        .lesson-detail-section {
            padding: 50px 0;
        }
        .lesson-header {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 40px;
            text-align: center;
        }
        .lesson-header h1 {
            color: var(--primary-color);
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .lesson-header .course-link {
            color: #666;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .lesson-header .course-link:hover {
            color: var(--primary-color);
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            background-color: #000;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            margin-bottom: 40px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .lesson-content-box {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            line-height: 1.8;
            font-size: 1.1em;
            color: var(--text-color-dark);
        }
        .lesson-content-box h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 1.8em;
            position: relative;
            padding-bottom: 5px;
        }
        .lesson-content-box h3::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }
        .lesson-content-box p {
            margin-bottom: 1.5em;
        }
        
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
    <section class="lesson-detail-section container">
        <?php if ($error_message): ?>
            <?php echo $error_message; ?>
        <?php else: ?>
            <div class="lesson-header">
                <h1><?php echo htmlspecialchars($lesson_title); ?></h1>
                <a href="lessons.php?course_id=<?php echo htmlspecialchars($course_id_from_db); ?>" class="course-link">
                    <i class="fas fa-arrow-right me-2"></i> العودة إلى دروس كورس: <?php echo htmlspecialchars($course_name); ?>
                </a>
            </div>

            <?php if ($embed_video_url): ?>
                <!-- هنا سنستخدم iframe مع id لتحديد العنصر لاحقًا -->
                <div class="video-container">
                    <iframe id="youtube-player" src="<?php echo htmlspecialchars($embed_video_url); ?>" allowfullscreen></iframe>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center" role="alert">
                    عذراً، لا يوجد فيديو متاح لهذا الدرس حالياً.
                </div>
            <?php endif; ?>
            <!-- <div class="lesson-content-box mt-4"> -->
                <!-- <h3>محتوى الدرس</h3> -->
                <!--   //if (!empty($lesson_content)):   ?> -->
                    <!-- //php echo htmlspecialchars($lesson_content); ?> -->
                <!-- //php else: ?> -->
                    <!-- <p>لا يوجد محتوى نصي إضافي لهذا الدرس حالياً.</p> -->
                <!-- //php endif; ?> -->
            <!-- </div> -->

            <?php if (!$error_message): ?>
                <div class="d-grid gap-2 col-md-6 mx-auto mt-5">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($is_lesson_completed): ?>
                            <button type="button" class="btn btn-success btn-lg" disabled>
                                <i class="fas fa-check-circle me-2"></i> تم إكمال هذا الدرس
                            </button>
                        <?php else: ?>
                            <!-- زر الإكمال سيكون معطلًا بشكل افتراضي -->
                            <button type="button" class="btn btn-primary btn-lg" id="markCompleteBtn" disabled>
                                <i class="fas fa-check-circle me-2"></i> وضع علامة كدرس مكتمل
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                           <div class="alert alert-info text-center" role="alert">
                               <a href="login.php" class="alert-link">سجل الدخول</a> لإكمال هذا الدرس وتتبع تقدمك!
                           </div>
                    <?php endif; ?>
                </div>

                <script>
                    // تحميل YouTube Iframe Player API بشكل غير متزامن
                    var tag = document.createElement('script');
                    tag.src = "https://www.youtube.com/iframe_api";
                    var firstScriptTag = document.getElementsByTagName('script')[0];
                    firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

                    var player;
                    function onYouTubeIframeAPIReady() {
                        player = new YT.Player('youtube-player', {
                            events: {
                                'onStateChange': onPlayerStateChange
                            }
                        });
                    }

                    function onPlayerStateChange(event) {
                        const markCompleteBtn = document.getElementById('markCompleteBtn');
                        // الحالة 0 تعني أن الفيديو قد انتهى
                        if (event.data === YT.PlayerState.ENDED) {
                            if (markCompleteBtn) {
                                markCompleteBtn.disabled = false;
                            }
                        } else {
                            // إذا كان الفيديو يعمل أو متوقف أو أي حالة أخرى، يبقى الزر معطلًا
                            if (markCompleteBtn) {
                                markCompleteBtn.disabled = true;
                            }
                        }
                    }

                    document.addEventListener('DOMContentLoaded', function() {
                        const markCompleteBtn = document.getElementById('markCompleteBtn');

                        // إذا كان الدرس مكتملًا بالفعل، لا حاجة لتعطيل الزر
                        const isCompleted = <?php echo $is_lesson_completed ? 'true' : 'false'; ?>;
                        if (!isCompleted && markCompleteBtn) {
                             markCompleteBtn.disabled = true;
                        }

                        if (markCompleteBtn) {
                            markCompleteBtn.addEventListener('click', async function() {
                                const lessonId = <?php echo json_encode($lesson_id); ?>;

                                try {
                                    const formData = new FormData();
                                    formData.append('lesson_id', lessonId);

                                    const response = await fetch('includes/mark_lesson_complete.php', {
                                        method: 'POST',
                                        body: formData
                                    });

                                    if (response.ok) {
                                        const res = await response.json();
                                        if (res.status === 'success') {
                                            markCompleteBtn.classList.remove('btn-primary');
                                            markCompleteBtn.classList.add('btn-success');
                                            markCompleteBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i> تم إكمال هذا الدرس';
                                            markCompleteBtn.disabled = true;
                                        } else {
                                            alert('خطأ: ' + res.message);
                                        }
                                    } else {
                                        const errorText = await response.text();
                                        alert('حدث خطأ في الخادم: ' + response.status + ' ' + response.statusText);
                                        console.error('Server error:', errorText);
                                    }
                                } catch (e) {
                                    alert('حدث خطأ أثناء الاتصال بالخادم: ' + e.message);
                                    console.error('Fetch error:', e);
                                }
                            });
                        }
                    });
                </script>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <footer class="footer">
        <div class="container">
            <p>© 2025 Engly. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>