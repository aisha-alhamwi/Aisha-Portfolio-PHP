<?php
session_start();

$pageTitle = "عائشة الحموي | موقعي الشخصي";

/* قائمة المهارات */
$skills = [
    "HTML",
    "CSS",
    "PHP",
    "JavaScript",
    "Java",
    "(SQL)قواعد البيانات"
];

/* قائمة المشاريع */
$projects = [
    [
        "title" => "Language Detector",
        "description" => "تطبيق بلغة Java يستخدم خوارزمية Naive Bayes للتعرف على لغة النص.",
        "technology" => "Java - NLP"
    ],
    [
        "title" => "Encryption Algorithms",
        "description" => "مشروع تطبيقي للتعرف على مجموعة من مفاهيم وخوارزميات التشفير.",
        "technology" => "Java"
    ],
    [
        "title" => "Personal Portfolio",
        "description" => "موقع شخصي يعرض معلوماتي ومهاراتي باستخدام مبدأ التصميم المتجاوب.",
        "technology" => "PHP - HTML - CSS"
    ]
];

/* معالجة نموذج التواصل */

$name = "";
$email = "";
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $message === "") {

        $error = "يرجى تعبئة جميع الحقول.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "يرجى إدخال بريد إلكتروني صحيح.";

    } else {

        $_SESSION["success"] =
            "شكراً " . $name . "، تم التحقق من بياناتك بنجاح.";

        header("Location: index.php#contact");
        exit;
    }
}

/* دالة لحماية النصوص عند عرضها */
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

include "includes/header.php";

?>

<!-- القسم الرئيسي -->
<section class="hero section" id="home">
    <div class="container hero-content">

        <div class="hero-text">
            <span class="small-title">مرحباً بك في موقعي الشخصي</span>

            <h1>
                أنا <span>عائشة الحموي</span>
            </h1>

            <h2>طالبة هندسة برمجيات</h2>

            <p>
                مهتمة بتصميم وتطوير المواقع،
                وأسعى إلى تطوير مهاراتي في البرمجة
                وإنشاء تطبيقات ويب عملية ومميزة.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="btn primary-btn">
                    مشاهدة مشاريعي
                </a>

                <a href="#contact" class="btn secondary-btn">
                    تواصل معي
                </a>
            </div>
        </div>

        <div class="hero-card">
            <div class="avatar">A</div>
            <h3>عائشة الحموي</h3>
            <p>Software Engineering Student</p>
            <div class="decorative-circle"></div>
        </div>

    </div>
</section>

<!-- قسم من أنا -->
<section class="section about-section" id="about">
    <div class="container">

        <div class="section-heading">
            <span>تعرف عليّ</span>
            <h2>من أنا؟</h2>
        </div>

        <div class="about-card">
            <p>
                أنا عائشة الحموي، طالبة هندسة برمجيات،
                مهتمة بمجال البرمجة وتطوير المواقع.
                أعمل على اكتساب الخبرة العملية في لغات
                البرمجة المختلفة، وأسعى إلى تصميم مواقع
                تتميز بسهولة الاستخدام وجمال التصميم
                والتوافق مع مختلف الأجهزة.
            </p>
        </div>

    </div>
</section>

<!-- قسم المهارات -->
<section class="section skills-section" id="skills">
    <div class="container">

        <div class="section-heading">
            <span>ما الذي أتعلمه؟</span>
            <h2>مهاراتي التقنية</h2>
        </div>

        <div class="skills-grid">

            <?php foreach ($skills as $skill): ?>

                <div class="skill-card">
                    <span class="skill-dot"></span>
                    <h3><?php echo safe($skill); ?></h3>
                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<!-- قسم المشاريع -->
<section class="section projects-section" id="projects">
    <div class="container">

        <div class="section-heading">
            <span>أعمالي</span>
            <h2>مشاريعي</h2>
        </div>

        <div class="projects-grid">

            <?php foreach ($projects as $project): ?>

                <article class="project-card">

                    <div class="project-icon">&lt;/&gt;</div>

                    <h3>
                        <?php echo safe($project["title"]); ?>
                    </h3>

                    <p>
                        <?php echo safe($project["description"]); ?>
                    </p>

                    <span class="technology">
                        <?php echo safe($project["technology"]); ?>
                    </span>

                </article>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<!-- قسم التواصل -->
<section class="section contact-section" id="contact">
    <div class="container">

        <div class="section-heading">
            <span>يسعدني تواصلك</span>
            <h2>تواصل معي</h2>
        </div>

        <div class="contact-card">

            <p class="contact-intro">
                يمكنك تعبئة النموذج التالي لتجربة التواصل.
            </p>

            <?php if (isset($_SESSION["success"])): ?>

    <div class="message success">
        <?php echo safe($_SESSION["success"]); ?>
    </div>

    <?php unset($_SESSION["success"]); ?>

    <?php endif; ?>
            <form method="POST" action="#contact">

                <label for="name">الاسم</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="أدخل اسمك"
                    value="<?php echo safe($name); ?>"
                    required
                >

                <label for="email">البريد الإلكتروني</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@email.com"
                    value="<?php echo safe($email); ?>"
                    required
                >

                <label for="message">الرسالة</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="اكتب رسالتك هنا..."
                    required
                ><?php echo safe($message); ?></textarea>

                <button type="submit" class="btn primary-btn">
                    إرسال النموذج
                </button>

            </form>

            <p class="form-note">
                ملاحظة: النموذج الحالي يعرض نتيجة التحقق من البيانات،
                ولا يرسل رسالة بريد إلكتروني فعلية.
            </p>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>