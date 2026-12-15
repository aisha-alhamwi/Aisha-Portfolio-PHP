<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="الموقع الشخصي لعائشة الحموي، طالبة هندسة برمجيات ومهتمة بتطوير المواقع.">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container nav-container">

        <a href="#home" class="logo">
            Aisha<span>.</span>
        </a>

        <button class="menu-toggle" id="menuToggle"
                aria-label="فتح القائمة"
                aria-expanded="false">
            ☰
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="#home">الرئيسية</a>
            <a href="#about">من أنا</a>
            <a href="#skills">مهاراتي</a>
            <a href="#projects">مشاريعي</a>
            <a href="#contact">تواصل معي</a>
        </nav>

    </div>
</header>

<main>