<?php
session_start();

// ตั้งรหัสผ่านสำหรับผู้ดูแลระบบตรงนี้
$ADMIN_PASSWORD = 'admin1234';

// โฟลเดอร์เก็บรูปภาพที่อัปโหลดจากหลังบ้าน
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ไฟล์เก็บข้อมูล JSON
$dataFile = 'data.json';
$defaultData = [
    'director' => [
        'name' => 'นายวิโรจน์ ทองเรือง',
        'position' => 'ผู้อำนวยการวิทยาลัยเทคนิคนางรอง',
        'quote' => 'วิทยาลัยเทคนิคนางรอง มุ่งมั่นจัดการศึกษาวิชาชีพให้มีคุณภาพและมาตรฐาน ตอบสนองความต้องการของตลาดแรงงานและการพัฒนาประเทศ ควบคู่กับการปลูกฝังคุณธรรม จริยธรรม และทักษะด้านเทคโนโลยีดิจิทัล เพื่อสร้างบัณฑิตนักปฏิบัติที่พร้อมทำงานอย่างมืออาชีพ',
        'image' => 'วิโรจน์.png'
    ],
    'news' => [
        [
            'id' => 1,
            'category' => 'รับสมัครนักเรียน',
            'badge' => 'bg-white text-nrmint-dark',
            'dept' => 'ประกาศงานทะเบียน วิทยาลัยเทคนิคนางรอง',
            'title' => 'เปิดรับสมัครนักเรียน นักศึกษา รอบโควตาและรอบทั่วไป',
            'detail' => 'สามารถยื่นใบสมัครด้วยตนเองได้ที่งานทะเบียน หรือสมัครผ่านระบบออนไลน์ของสำนักงานคณะกรรมการการอาชีวศึกษา',
            'image' => 'สมัคร.png',
            'link' => 'https://nrtech.ac.th/'
        ],
        [
            'id' => 2,
            'category' => 'กิจกรรมวิชาการ',
            'badge' => 'bg-nrmint text-white',
            'dept' => 'ฝ่ายวิชาการ วิทยาลัยเทคนิคนางรอง',
            'title' => 'ตัวแทนนักเรียนนักศึกษาเข้าร่วมแข่งขันทักษะวิชาชีพระดับจังหวัด',
            'detail' => 'ส่งเสริมศักยภาพผู้เรียนด้านนวัตกรรม เทคโนโลยีดิจิทัล และทักษะงานช่างสู่ความเป็นเลิศทางวิชาชีพ',
            'image' => 'แข่ง.jpg',
            'link' => 'https://nrtech.ac.th/'
        ],
        [
            'id' => 3,
            'category' => 'ความร่วมมือทวิภาคี',
            'badge' => 'bg-nrmint-soft text-nrmint-dark',
            'dept' => 'งานอาชีวศึกษาระบบทวิภาคี',
            'title' => 'ขยายเครือข่ายการฝึกอาชีพและสร้างรายได้ระหว่างเรียน',
            'detail' => 'เปิดโอกาสให้นักศึกษาระดับ ปวช. และ ปวส. เข้าฝึกประสบการณ์วิชาชีพจริงในสถานประกอบการชั้นนำทั่วประเทศ',
            'image' => 'ฝึก.jpg',
            'link' => 'https://nrtech.ac.th/'
        ]
    ]
];

if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode($defaultData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}
$siteData = json_decode(file_get_contents($dataFile), true);

$alertMsg = '';
$alertType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        if (($_POST['password'] ?? '') === $ADMIN_PASSWORD) {
            $_SESSION['is_admin'] = true;
            $alertMsg = 'เข้าสู่ระบบผู้ดูแลสำเร็จ';
        } else {
            $alertMsg = 'รหัสผ่านไม่ถูกต้อง กรุณาลองใหม่อีกครั้ง';
            $alertType = 'error';
        }
    }

    if ($action === 'logout') {
        unset($_SESSION['is_admin']);
        $alertMsg = 'ออกจากระบบเรียบร้อยแล้ว';
    }

    if ($action === 'update_director' && !empty($_SESSION['is_admin'])) {
        $siteData['director']['name'] = trim($_POST['dir_name']);
        $siteData['director']['position'] = trim($_POST['dir_position']);
        $siteData['director']['quote'] = trim($_POST['dir_quote']);

        if (!empty($_FILES['dir_image']['name']) && $_FILES['dir_image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['dir_image']['name'], PATHINFO_EXTENSION);
            $newName = 'director_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['dir_image']['tmp_name'], $uploadDir . $newName)) {
                $siteData['director']['image'] = $uploadDir . $newName;
            }
        }
        file_put_contents($dataFile, json_encode($siteData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $alertMsg = 'บันทึกข้อมูลผู้อำนวยการเรียบร้อยแล้ว';
    }

    if ($action === 'add_news' && !empty($_SESSION['is_admin'])) {
        $badgeMap = [
            'white' => 'bg-white text-nrmint-dark',
            'mint' => 'bg-nrmint text-white',
            'pale' => 'bg-nrmint-soft text-nrmint-dark'
        ];
        $imagePath = 'สมัคร.png';
        if (!empty($_FILES['news_image']['name']) && $_FILES['news_image']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['news_image']['name'], PATHINFO_EXTENSION);
            $newName = 'news_' . time() . '_' . rand(100, 999) . '.' . $ext;
            if (move_uploaded_file($_FILES['news_image']['tmp_name'], $uploadDir . $newName)) {
                $imagePath = $uploadDir . $newName;
            }
        }

        array_unshift($siteData['news'], [
            'id' => time(),
            'category' => trim($_POST['category']),
            'badge' => $badgeMap[$_POST['badge_color']] ?? 'bg-white text-nrmint-dark',
            'dept' => trim($_POST['dept']),
            'title' => trim($_POST['title']),
            'detail' => trim($_POST['detail']),
            'image' => $imagePath,
            'link' => trim($_POST['link']) ?: 'https://nrtech.ac.th/'
        ]);

        file_put_contents($dataFile, json_encode($siteData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $alertMsg = 'เพิ่มข่าวประชาสัมพันธ์ใหม่เรียบร้อยแล้ว';
    }

    if ($action === 'delete_news' && !empty($_SESSION['is_admin'])) {
        $deleteId = (int)($_POST['news_id'] ?? 0);
        $siteData['news'] = array_values(array_filter($siteData['news'], fn($item) => (int)$item['id'] !== $deleteId));
        file_put_contents($dataFile, json_encode($siteData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $alertMsg = 'ลบข่าวประชาสัมพันธ์เรียบร้อยแล้ว';
    }
}

$isAdmin = !empty($_SESSION['is_admin']);
?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>วิทยาลัยเทคนิคนางรอง | Nangrong Technical College</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Prompt', 'sans-serif'] },
                    colors: {
                        nrmint: {
                            DEFAULT: '#10B981',
                            hover: '#059669',
                            dark: '#065F46',
                            soft: '#D1FAE5',
                            pale: '#ECFDF5'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #FFFFFF; }
        .hero-pattern {
            background-color: #ECFDF5;
            background-image: radial-gradient(circle at 85% 20%, rgba(167, 243, 208, 0.75) 0%, rgba(236, 253, 245, 0.98) 68%);
        }
    </style>
</head>
<body class="text-slate-800 antialiased overflow-x-hidden">

    <!-- แถบแจ้งเตือนการทำงานหลังบ้าน -->
    <?php if ($alertMsg): ?>
    <div id="toast-alert" class="fixed top-20 right-4 z-[100] px-5 py-3 rounded-xl shadow-xl text-sm font-medium flex items-center gap-2.5 <?= $alertType === 'error' ? 'bg-red-600 text-white' : 'bg-emerald-600 text-white' ?>">
        <i class="fa-solid <?= $alertType === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?>"></i>
        <span><?= htmlspecialchars($alertMsg) ?></span>
    </div>
    <script>setTimeout(() => document.getElementById('toast-alert')?.remove(), 4000);</script>
    <?php endif; ?>

    <!-- แถบสถานะเมื่อผู้ดูแลระบบล็อกอินอยู่ -->
    <?php if ($isAdmin): ?>
    <div class="bg-nrmint-soft text-nrmint-dark border-b border-emerald-200 text-xs font-semibold py-2 px-4 sticky top-0 z-[60] shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
            <span><i class="fa-solid fa-user-shield mr-1.5"></i>โหมดผู้ดูแลระบบ (Admin Mode) เปิดใช้งานอยู่</span>
            <div class="flex items-center gap-3">
                <button type="button" onclick="openAdminModal()" class="bg-nrmint text-white px-3 py-1 rounded-lg hover:bg-nrmint-hover transition">
                    <i class="fa-solid fa-sliders mr-1"></i>จัดการข้อมูลเว็บไซต์
                </button>
                <form method="POST" class="inline">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 transition">
                        ออกจากระบบ
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Top Bar -->
    <div class="bg-nrmint-soft text-nrmint-dark text-xs py-2 border-b border-emerald-200">
        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center space-x-4">
                <span><i class="fa-solid fa-building-columns text-nrmint-hover mr-1.5"></i>สังกัดสำนักงานคณะกรรมการการอาชีวศึกษา (สอศ.)</span>
                <span class="hidden md:inline"><i class="fa-solid fa-phone text-nrmint-hover mr-1.5"></i>044-631556</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="https://nrtech.ac.th/" target="_blank" rel="noopener noreferrer" class="hover:text-nrmint-hover transition">
                    <i class="fa-solid fa-globe mr-1"></i>เว็บไซต์หลัก nrtech.ac.th
                </a>
                <a href="#contact" class="hover:text-nrmint-hover transition">
                    <i class="fa-solid fa-location-dot mr-1"></i>แผนที่วิทยาลัย
                </a>
            </div>
        </div>
    </div>

    <!-- Header & Navigation -->
    <header class="bg-white shadow-sm sticky <?= $isAdmin ? 'top-9' : 'top-0' ?> z-50 border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="#" class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full bg-white border-2 border-nrmint shadow-sm shrink-0 overflow-hidden flex items-center justify-center">
                   <img src="GO.jfif" alt="โลโก้วิทยาลัยเทคนิคนางรอง" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg md:text-xl font-bold text-nrmint-dark leading-tight">วิทยาลัยเทคนิคนางรอง</h1>
                    <p class="text-xs text-slate-500 font-medium">Nangrong Technical College • จ.บุรีรัมย์</p>
                </div>
            </a>

            <!-- Desktop Menu (เพิ่มคลาส desktop-nav-link และ border-b-2 ให้เส้นใต้เลื่อนตาม) -->
            <nav class="hidden lg:flex items-center space-x-5 text-sm font-medium text-slate-700">
                <a href="#" class="desktop-nav-link text-nrmint-hover font-semibold border-b-2 border-nrmint pb-1 transition">หน้าแรก</a>
                <a href="#executive" class="desktop-nav-link hover:text-nrmint-hover border-b-2 border-transparent pb-1 transition">ผู้บริหาร</a>
                <a href="#departments" class="desktop-nav-link hover:text-nrmint-hover border-b-2 border-transparent pb-1 transition">แผนกวิชา</a>
                <a href="#systems" class="desktop-nav-link hover:text-nrmint-hover border-b-2 border-transparent pb-1 transition">ระบบสารสนเทศ</a>
                <a href="#news" class="desktop-nav-link hover:text-nrmint-hover border-b-2 border-transparent pb-1 transition">ข่าวประชาสัมพันธ์</a>
                <a href="#contact" class="bg-nrmint text-white px-4 py-2 rounded-xl hover:bg-nrmint-hover transition shadow-sm">
                    ติดต่อวิทยาลัย
                </a>
                <button type="button" onclick="<?= $isAdmin ? "openAdminModal()" : "openLoginModal()" ?>" class="bg-nrmint-pale border border-emerald-300 hover:bg-nrmint-soft text-nrmint-dark font-semibold px-4 py-2 rounded-xl transition shadow-sm flex items-center">
                    <i class="fa-solid fa-user-shield mr-1.5"></i><?= $isAdmin ? 'จัดการหลังบ้าน' : 'ผู้ดูแลระบบ' ?>
                </button>
            </nav>

            <!-- Mobile Buttons -->
            <div class="flex items-center gap-2 lg:hidden">
                <button type="button" onclick="<?= $isAdmin ? "openAdminModal()" : "openLoginModal()" ?>" class="bg-nrmint-pale border border-emerald-300 text-nrmint-dark text-xs font-bold px-3 py-2 rounded-xl shadow-sm">
                    <i class="fa-solid fa-user-shield mr-1"></i>แอดมิน
                </button>
                <button id="mobile-menu-btn" aria-label="เปิดเมนูนำทาง" class="text-nrmint-dark p-2.5 rounded-xl hover:bg-nrmint-pale focus:outline-none">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-emerald-100 px-4 pt-2 pb-4 space-y-2 shadow-lg">
            <a href="#" class="mobile-nav-link block py-2.5 px-3 rounded-xl bg-nrmint-pale text-nrmint-dark font-semibold">หน้าแรก</a>
            <a href="#executive" class="mobile-nav-link block py-2.5 px-3 rounded-xl hover:bg-nrmint-pale/60 text-slate-700">ผู้บริหารสถานศึกษา</a>
            <a href="#departments" class="mobile-nav-link block py-2.5 px-3 rounded-xl hover:bg-nrmint-pale/60 text-slate-700">แผนกวิชาที่เปิดสอน</a>
            <a href="#systems" class="mobile-nav-link block py-2.5 px-3 rounded-xl hover:bg-nrmint-pale/60 text-slate-700">ระบบสารสนเทศ (RMS / ศธ.02)</a>
            <a href="#news" class="mobile-nav-link block py-2.5 px-3 rounded-xl hover:bg-nrmint-pale/60 text-slate-700">ข่าวประชาสัมพันธ์</a>
            <a href="#contact" class="mobile-nav-link block py-2.5 px-3 rounded-xl bg-nrmint text-white text-center font-medium mt-2">ติดต่อวิทยาลัย</a>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="hero-pattern text-nrmint-dark py-14 md:py-20 relative overflow-hidden border-b border-emerald-100">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-12 gap-8 items-center relative z-10">
            <div class="md:col-span-7 space-y-5">
                <span class="inline-block bg-white/90 backdrop-blur-sm border border-emerald-200 text-nrmint-dark text-xs md:text-sm font-medium px-3.5 py-1.5 rounded-full shadow-sm">
                    <i class="fa-solid fa-award text-nrmint mr-1.5"></i>สถานศึกษาอาชีวศึกษาคุณภาพ ประจำจังหวัดบุรีรัมย์
                </span>
                <h2 class="text-3xl md:text-5xl font-bold leading-tight text-nrmint-dark">
                    มุ่งผลิตและพัฒนากำลังคน <br>
                    <span class="text-nrmint-hover">สายวิชาชีพสู่มาตรฐานสากล</span>
                </h2>
                <p class="text-slate-600 text-sm md:text-base max-w-xl leading-relaxed">
                    เปิดสอนระดับประกาศนียบัตรวิชาชีพ (ปวช.) และระดับประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.) ครอบคลุมประเภทวิชาอุตสาหกรรม พาณิชยกรรม เทคโนโลยีสารสนเทศ และคหกรรม
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="#departments" class="bg-nrmint hover:bg-nrmint-hover text-white font-semibold px-6 py-3 rounded-xl shadow-md transition flex items-center">
                        <i class="fa-solid fa-graduation-cap mr-2"></i>ดูสาขาวิชาที่เปิดสอน
                    </a>
                    <a href="#systems" class="bg-white hover:bg-nrmint-pale border border-emerald-300 text-nrmint-dark font-medium px-6 py-3 rounded-xl transition flex items-center shadow-sm">
                        <i class="fa-solid fa-desktop text-nrmint-hover mr-2"></i>ระบบบริการนักศึกษา
                    </a>
                </div>
            </div>

            <div class="md:col-span-5">
                <div class="bg-white text-slate-800 rounded-2xl p-6 shadow-xl border border-emerald-100 border-t-4 border-t-nrmint">
                    <div class="flex items-center justify-between border-b border-emerald-100 pb-4 mb-4">
                        <div>
                            <p class="text-xs text-slate-500 font-medium">ปรัชญาวิทยาลัยเทคนิคนางรอง</p>
                            <h3 class="text-lg font-bold text-nrmint-dark">"ทักษะดี มีวินัย ใฝ่คุณธรรม นำสังคม"</h3>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-nrmint-pale text-nrmint-hover flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                    </div>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-nrmint mt-1"></i>
                            <span>จัดการเรียนการสอนระบบทวิภาคี ร่วมกับสถานประกอบการชั้นนำ</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-nrmint mt-1"></i>
                            <span>ศูนย์บ่มเพาะผู้ประกอบการอาชีวศึกษา และศูนย์ทดสอบมาตรฐานฝีมือแรงงาน</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-nrmint mt-1"></i>
                            <span>พร้อมก้าวสู่ยุคดิจิทัลด้วยหลักสูตรเทคโนโลยีธุรกิจดิจิทัลและนวัตกรรม</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access Systems Grid -->
    <section id="systems" class="max-w-7xl mx-auto px-4 -mt-8 relative z-20">
        <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base md:text-lg font-bold text-nrmint-dark flex items-center">
                    <i class="fa-solid fa-grip text-nrmint mr-2"></i>ระบบสารสนเทศและบริการออนไลน์ (Quick Access)
                </h3>
                <span class="text-xs text-slate-400 hidden sm:inline">คลิกเพื่อเข้าสู่ระบบงาน</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <a href="https://my.nrtech.ac.th/mis/" target="_blank" rel="noopener noreferrer" class="group p-4 rounded-xl border border-emerald-100 hover:border-nrmint hover:bg-nrmint-pale/60 transition text-center">
                    <div class="w-11 h-11 mx-auto mb-2.5 rounded-xl bg-nrmint text-white flex items-center justify-center group-hover:scale-110 transition">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <p class="font-semibold text-sm text-nrmint-dark">ระบบเช็คชื่อ My NRT</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">บริหารจัดการสถานศึกษา</p>
                </a>

                <a href="http://std2018.vec.go.th/" target="_blank" rel="noopener noreferrer" class="group p-4 rounded-xl border border-emerald-100 hover:border-nrmint hover:bg-nrmint-pale/60 transition text-center">
                    <div class="w-11 h-11 mx-auto mb-2.5 rounded-xl bg-emerald-600 text-white flex items-center justify-center group-hover:scale-110 transition">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <p class="font-semibold text-sm text-nrmint-dark">ระบบ ศธ.02</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">ตรวจสอบผลการเรียน</p>
                </a>

                <a href="https://admission.vec.go.th/" target="_blank" rel="noopener noreferrer" class="group p-4 rounded-xl border border-emerald-100 hover:border-nrmint hover:bg-nrmint-pale/60 transition text-center">
                    <div class="w-11 h-11 mx-auto mb-2.5 rounded-xl bg-teal-500 text-white flex items-center justify-center group-hover:scale-110 transition">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <p class="font-semibold text-sm text-nrmint-dark">สมัครเรียนออนไลน์</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">โควตาและรอบทั่วไป</p>
                </a>

                <a href="#departments" class="group p-4 rounded-xl border border-emerald-100 hover:border-nrmint hover:bg-nrmint-pale/60 transition text-center">
                    <div class="w-11 h-11 mx-auto mb-2.5 rounded-xl bg-nrmint-soft text-nrmint-dark flex items-center justify-center group-hover:scale-110 transition">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <p class="font-semibold text-sm text-nrmint-dark">งานทวิภาคี</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">ฝึกอาชีพสถานประกอบการ</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Executive Section -->
    <section id="executive" class="max-w-7xl mx-auto px-4 py-14">
        <div class="bg-white rounded-2xl shadow-sm border border-emerald-100 overflow-hidden relative">
            <?php if ($isAdmin): ?>
            <button type="button" onclick="openAdminModal('director')" class="absolute top-4 right-4 z-10 bg-white hover:bg-nrmint-pale text-nrmint-dark border border-emerald-200 text-xs font-bold px-3.5 py-2 rounded-xl shadow">
                <i class="fa-solid fa-pen-to-square mr-1"></i>แก้ไขข้อมูลผู้บริหาร
            </button>
            <?php endif; ?>

            <div class="grid md:grid-cols-12 items-center">
                <div class="md:col-span-4 bg-gradient-to-b from-nrmint-pale to-nrmint-soft border-b md:border-b-0 md:border-r border-emerald-200 p-8 text-center text-nrmint-dark flex flex-col items-center justify-center h-full">
                    <div class="w-44 h-52 rounded-2xl bg-white border-2 border-white ring-2 ring-emerald-200 flex flex-col items-center justify-center mb-4 overflow-hidden shadow-lg relative">
                        <img src="<?= htmlspecialchars($siteData['director']['image']) ?>" 
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                             alt="<?= htmlspecialchars($siteData['director']['name']) ?>" 
                             class="w-full h-full object-cover">
                        <div class="hidden flex-col items-center justify-center p-4">
                            <i class="fa-solid fa-user-tie text-6xl text-emerald-300 mb-2"></i>
                            <span>พื้นที่รูปภาพผู้บริหาร</span>
                        </div>
                    </div>
                    <span class="bg-nrmint text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-sm">
                        <?= htmlspecialchars($siteData['director']['position']) ?>
                    </span>
                </div>

                <div class="md:col-span-8 p-6 md:p-10 space-y-4">
                    <div class="inline-flex items-center text-xs font-semibold uppercase tracking-wider text-nrmint-hover bg-nrmint-pale px-3 py-1 rounded-lg">
                        ทำเนียบผู้บริหารวิทยาลัยเทคนิคนางรอง
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold text-nrmint-dark"><?= htmlspecialchars($siteData['director']['name']) ?></h2>
                    <p class="text-sm font-medium text-slate-500"><?= htmlspecialchars($siteData['director']['position']) ?></p>
                    <blockquote class="border-l-4 border-nrmint pl-4 py-3 text-slate-600 italic text-sm md:text-base leading-relaxed bg-nrmint-pale/60 rounded-r-xl">
                        "<?= nl2br(htmlspecialchars($siteData['director']['quote'])) ?>"
                    </blockquote>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-3 border-t border-emerald-100 text-sm">
                        <div>
                            <span class="text-slate-400 text-xs block">สังกัด</span>
                            <span class="font-semibold text-nrmint-dark">อาชีวศึกษาจังหวัดบุรีรัมย์</span>
                        </div>
                        <div>
                            <span class="text-slate-400 text-xs block">ระดับที่เปิดสอน</span>
                            <span class="font-semibold text-nrmint-dark">ปวช. / ปวส. / ระยะสั้น</span>
                        </div>
                        <div>
                            <span class="text-slate-400 text-xs block">ที่ตั้ง</span>
                            <span class="font-semibold text-nrmint-dark">อ.นางรอง จ.บุรีรัมย์</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Section -->
    <section id="departments" class="bg-nrmint-pale/50 py-14 border-y border-emerald-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <span class="text-nrmint-hover font-semibold text-sm">หลักสูตรการเรียนการสอน</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-nrmint-dark mt-1">แผนกวิชาที่เปิดสอน</h2>
                </div>
                <div class="flex flex-wrap gap-2" id="dept-filters">
                    <button type="button" data-filter="all" class="filter-btn bg-nrmint text-white px-4 py-2 rounded-full text-xs md:text-sm font-medium transition shadow-sm">
                        ทั้งหมด (11)
                    </button>
                    <button type="button" data-filter="industry" class="filter-btn bg-white border border-emerald-200 text-slate-700 hover:bg-nrmint-pale px-4 py-2 rounded-full text-xs md:text-sm font-medium transition">
                        ช่างอุตสาหกรรม (6)
                    </button>
                    <button type="button" data-filter="business" class="filter-btn bg-white border border-emerald-200 text-slate-700 hover:bg-nrmint-pale px-4 py-2 rounded-full text-xs md:text-sm font-medium transition">
                        พาณิชยกรรมและดิจิทัล (3)
                    </button>
                    <button type="button" data-filter="home" class="filter-btn bg-white border border-emerald-200 text-slate-700 hover:bg-nrmint-pale px-4 py-2 rounded-full text-xs md:text-sm font-medium transition">
                        คหกรรมและสามัญ (2)
                    </button>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5" id="dept-grid">
                <a href="https://www.facebook.com/Mechanicnangrong?locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-car"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างยนต์</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (เทคนิคเครื่องกล)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=100069740687720&locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-gears"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างกลโรงงาน</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (เทคนิคการผลิต)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=100069740687720&locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-fire-flame-curved"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างเชื่อมโลหะ</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (เทคนิคโลหะ)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=100066555535131&locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-bolt"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างไฟฟ้ากำลัง</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (ไฟฟ้า)</p>
                </a>
                <a href="https://sites.google.com/view/electronics-department-nrtech?pli=1&authuser=0" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-microchip"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างอิเล็กทรอนิกส์</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (อิเล็กทรอนิกส์)</p>
                </a>
                <a href="https://www.facebook.com/ph.nk.wicha.yotha.wth.thekhnikh.nangrxng?locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="industry">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-trowel-bricks"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาช่างโยธา</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (โยธา/ก่อสร้าง)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=100051225525842&locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="business">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-calculator"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาการบัญชี</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (การบัญชี)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=61562833351492&locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="business">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-chart-line"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาการตลาด</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (การตลาดสมัยใหม่)</p>
                </a>
                <a href="https://www.facebook.com/profile.php?id=61576007542343&locale=th_TH" target="_blank" class="dept-card border-2 border-nrmint/50 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-nrmint-pale/60 block" data-category="business">
                    <div class="w-10 h-10 rounded-xl bg-nrmint text-white flex items-center justify-center mb-3"><i class="fa-solid fa-laptop-code"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาคอมพิวเตอร์</h3>
                    <p class="text-xs text-slate-600 mt-1">เปิดสอนระดับ ปวช. และ ปวส.</p>
                </a>
                <a href="https://www.facebook.com/hotel.nrt?locale=th_TH" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="home">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-utensils"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาการโรงแรม</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส. (คหกรรมศาสตร์)</p>
                </a>
                <a href="https://sites.google.com/view/relationship-department-nrtech" target="_blank" class="dept-card border border-emerald-100 rounded-xl p-5 hover:shadow-md hover:border-nrmint transition bg-white block" data-category="home">
                    <div class="w-10 h-10 rounded-xl bg-nrmint-soft text-nrmint-hover flex items-center justify-center mb-3"><i class="fa-solid fa-book-open"></i></div>
                    <h3 class="font-bold text-nrmint-dark text-base">แผนกวิชาสามัญสัมพันธ์</h3>
                    <p class="text-xs text-slate-500 mt-1">เปิดสอนระดับ ปวช. และ ปวส.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="max-w-7xl mx-auto px-4 py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-nrmint-hover font-semibold text-sm">อัปเดตข่าวสารและกิจกรรม</span>
                <h2 class="text-2xl md:text-3xl font-bold text-nrmint-dark mt-1">ข่าวประชาสัมพันธ์วิทยาลัย</h2>
            </div>
            <?php if ($isAdmin): ?>
            <button type="button" onclick="openAdminModal('news')" class="bg-nrmint hover:bg-nrmint-hover text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow">
                <i class="fa-solid fa-plus mr-1.5"></i>เพิ่มข่าวประชาสัมพันธ์
            </button>
            <?php endif; ?>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($siteData['news'] as $item): ?>
            <article class="bg-white rounded-2xl border border-emerald-100 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col relative">
                <?php if ($isAdmin): ?>
                <form method="POST" onsubmit="return confirm('ต้องการลบข่าวนี้ใช่หรือไม่?');" class="absolute top-3 right-3 z-10">
                    <input type="hidden" name="action" value="delete_news">
                    <input type="hidden" name="news_id" value="<?= (int)$item['id'] ?>">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white w-8 h-8 rounded-full shadow flex items-center justify-center text-xs" title="ลบข่าวนี้">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
                <?php endif; ?>

                <div class="h-48 relative overflow-hidden bg-nrmint-soft">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    <span class="<?= htmlspecialchars($item['badge']) ?> text-xs font-bold px-3 py-1 rounded-full absolute top-4 left-4 shadow">
                        <?= htmlspecialchars($item['category']) ?>
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-slate-400 mb-2"><i class="fa-regular fa-calendar mr-1"></i><?= htmlspecialchars($item['dept']) ?></p>
                        <h3 class="font-bold text-slate-800 text-base mb-2"><?= htmlspecialchars($item['title']) ?></h3>
                        <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($item['detail']) ?></p>
                    </div>
                    <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" class="text-nrmint-hover font-semibold text-xs mt-4 inline-flex items-center hover:text-nrmint-dark">
                        อ่านรายละเอียดเพิ่มเติม <i class="fa-solid fa-chevron-right ml-1 text-[10px]"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gradient-to-b from-nrmint-pale to-nrmint-soft text-nrmint-dark pt-12 pb-6 border-t border-emerald-200">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8 pb-8 border-b border-emerald-200">
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-white border-2 border-nrmint shrink-0 overflow-hidden flex items-center justify-center">
                        <img src="GO.jfif" alt="โลโก้วิทยาลัยเทคนิคนางรอง" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-nrmint-dark">วิทยาลัยเทคนิคนางรอง</h3>
                        <p class="text-xs text-nrmint-hover font-medium">Nangrong Technical College</p>
                    </div>
                </div>
                <p class="text-xs text-emerald-900/80 leading-relaxed">
                    สถานศึกษาสังกัดสำนักงานคณะกรรมการการอาชีวศึกษา กระทรวงศึกษาธิการ มุ่งพัฒนาผู้เรียนให้มีทักษะวิชาชีพคู่คุณธรรม
                </p>
            </div>

            <div class="space-y-2.5 text-xs text-emerald-900/80">
                <h4 class="font-bold text-sm text-nrmint-dark mb-3">ข้อมูลการติดต่อ</h4>
                <p><i class="fa-solid fa-location-dot text-nrmint-hover w-5"></i>เลขที่ 363 ถนนโชคชัย-เดชอุดม ต.นางรอง อ.นางรอง จ.บุรีรัมย์ 31110</p>
                <p><i class="fa-solid fa-phone text-nrmint-hover w-5"></i>โทรศัพท์: 044-631556</p>
                <p><i class="fa-solid fa-globe text-nrmint-hover w-5"></i>เว็บไซต์: www.nrtech.ac.th</p>
            </div>

            <div class="space-y-2 text-xs text-emerald-900/80">
                <h4 class="font-bold text-sm text-nrmint-dark mb-3">หน่วยงานที่เกี่ยวข้อง</h4>
                <ul class="space-y-2">
                    <li><a href="https://www.vec.go.th/" target="_blank" rel="noopener noreferrer" class="hover:text-nrmint-hover transition">• สำนักงานคณะกรรมการการอาชีวศึกษา (สอศ.)</a></li>
                    <li><a href="https://www.moe.go.th/" target="_blank" rel="noopener noreferrer" class="hover:text-nrmint-hover transition">• กระทรวงศึกษาธิการ</a></li>
                    <li><a href="https://rms.nrtech.ac.th/" target="_blank" rel="noopener noreferrer" class="hover:text-nrmint-hover transition">• ระบบบริหารจัดการสถานศึกษา (RMS)</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-nrmint-dark/80 gap-2">
            <p>© 2026 วิทยาลัยเทคนิคนางรอง (Nangrong Technical College). สงวนลิขสิทธิ์.</p>
            <div class="flex items-center gap-4">
                <span>พัฒนาเพื่อการศึกษา แผนกวิชาเทคโนโลยีธุรกิจดิจิทัล</span>
                <button type="button" onclick="<?= $isAdmin ? "openAdminModal()" : "openLoginModal()" ?>" class="text-nrmint-hover hover:text-nrmint-dark underline">
                    <i class="fa-solid fa-lock mr-1"></i><?= $isAdmin ? 'จัดการระบบหลังบ้าน' : 'สำหรับผู้ดูแลระบบ' ?>
                </button>
            </div>
        </div>
    </footer>

    <!-- Modal 1: เข้าสู่ระบบผู้ดูแล -->
    <div id="login-modal" class="hidden fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-[80] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-nrmint-dark"><i class="fa-solid fa-user-lock text-nrmint mr-2"></i>เข้าสู่ระบบหลังบ้าน</h3>
                <button type="button" onclick="closeModals()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="login">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">รหัสผ่านผู้ดูแลระบบ</label>
                    <input type="password" name="password" required placeholder="กรอกรหัสผ่าน" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-nrmint focus:outline-none text-sm">
                </div>
                <button type="submit" class="w-full bg-nrmint hover:bg-nrmint-hover text-white font-semibold py-2.5 rounded-xl transition">
                    เข้าสู่ระบบ
                </button>
            </form>
        </div>
    </div>

    <!-- Modal 2: แผงควบคุมหลังบ้าน -->
    <?php if ($isAdmin): ?>
    <div id="admin-modal" class="hidden fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-[80] flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl my-8">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4 mb-5">
                <h3 class="text-lg font-bold text-nrmint-dark"><i class="fa-solid fa-sliders text-nrmint mr-2"></i>ระบบจัดการข้อมูลเว็บไซต์</h3>
                <button type="button" onclick="closeModals()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>

            <div class="flex gap-2 mb-5 border-b border-slate-100 pb-3">
                <button type="button" id="tab-btn-news" onclick="switchAdminTab('news')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-nrmint text-white">
                    <i class="fa-solid fa-newspaper mr-1"></i>เพิ่มข่าวประชาสัมพันธ์
                </button>
                <button type="button" id="tab-btn-director" onclick="switchAdminTab('director')" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700">
                    <i class="fa-solid fa-user-tie mr-1"></i>แก้ไขข้อมูลผู้อำนวยการ
                </button>
            </div>

            <form id="tab-panel-news" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="add_news">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">ป้ายหมวดหมู่ข่าว</label>
                        <input type="text" name="category" required placeholder="เช่น รับสมัครนักเรียน / กิจกรรม" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">สีป้ายกำกับ</label>
                        <select name="badge_color" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                            <option value="white">สีขาว (เด่น)</option>
                            <option value="mint">สีเขียวมิ้นท์ (ทั่วไป)</option>
                            <option value="pale">สีเขียวมิ้นท์อ่อน (ความร่วมมือ/ทวิภาคี)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">หน่วยงานที่ประกาศ</label>
                    <input type="text" name="dept" required placeholder="เช่น งานประชาสัมพันธ์ วิทยาลัยเทคนิคนางรอง" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">หัวข้อข่าว</label>
                    <input type="text" name="title" required placeholder="กรอกหัวข้อข่าวประชาสัมพันธ์" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">รายละเอียดโดยย่อ</label>
                    <textarea name="detail" rows="3" required placeholder="รายละเอียดเนื้อหาข่าว..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">รูปภาพประกอบข่าว</label>
                        <input type="file" name="news_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-nrmint-pale file:text-nrmint-dark file:font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">ลิงก์อ่านเพิ่มเติม (ถ้ามี)</label>
                        <input type="url" name="link" value="https://nrtech.ac.th/" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">ยกเลิก</button>
                    <button type="submit" class="bg-nrmint hover:bg-nrmint-hover text-white text-sm font-semibold px-6 py-2 rounded-xl">บันทึกและเผยแพร่ข่าว</button>
                </div>
            </form>

            <form id="tab-panel-director" method="POST" enctype="multipart/form-data" class="hidden space-y-4">
                <input type="hidden" name="action" value="update_director">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">ชื่อ-นามสกุล ผู้อำนวยการ</label>
                        <input type="text" name="dir_name" required value="<?= htmlspecialchars($siteData['director']['name']) ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">ตำแหน่ง</label>
                        <input type="text" name="dir_position" required value="<?= htmlspecialchars($siteData['director']['position']) ?>" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">สารจากผู้อำนวยการ</label>
                    <textarea name="dir_quote" rows="4" required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm"><?= htmlspecialchars($siteData['director']['quote']) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">อัปโหลดรูปภาพใหม่ (เว้นว่างไว้หากใช้รูปเดิม)</label>
                    <input type="file" name="dir_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-nrmint-pale file:text-nrmint-dark file:font-semibold">
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeModals()" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">ยกเลิก</button>
                    <button type="submit" class="bg-nrmint hover:bg-nrmint-hover text-white text-sm font-semibold px-6 py-2 rounded-xl">บันทึกข้อมูลผู้บริหาร</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        function openLoginModal() {
            document.getElementById('login-modal')?.classList.remove('hidden');
        }
        function openAdminModal(tab = 'news') {
            document.getElementById('admin-modal')?.classList.remove('hidden');
            switchAdminTab(tab);
        }
        function closeModals() {
            document.getElementById('login-modal')?.classList.add('hidden');
            document.getElementById('admin-modal')?.classList.add('hidden');
        }
        function switchAdminTab(tab) {
            const newsPanel = document.getElementById('tab-panel-news');
            const dirPanel = document.getElementById('tab-panel-director');
            const newsBtn = document.getElementById('tab-btn-news');
            const dirBtn = document.getElementById('tab-btn-director');
            if (!newsPanel || !dirPanel) return;

            if (tab === 'director') {
                newsPanel.classList.add('hidden');
                dirPanel.classList.remove('hidden');
                dirBtn.className = 'px-4 py-2 rounded-xl text-xs font-semibold bg-nrmint text-white';
                newsBtn.className = 'px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700';
            } else {
                dirPanel.classList.add('hidden');
                newsPanel.classList.remove('hidden');
                newsBtn.className = 'px-4 py-2 rounded-xl text-xs font-semibold bg-nrmint text-white';
                dirBtn.className = 'px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // 1. จัดการเส้นใต้เมนู Desktop เวลาคลิก
            const desktopLinks = document.querySelectorAll('.desktop-nav-link');
            desktopLinks.forEach(link => {
                link.addEventListener('click', function() {
                    desktopLinks.forEach(item => {
                        item.classList.remove('text-nrmint-hover', 'font-semibold', 'border-nrmint');
                        item.classList.add('border-transparent');
                    });
                    this.classList.remove('border-transparent');
                    this.classList.add('text-nrmint-hover', 'font-semibold', 'border-nrmint');
                });
            });

            // 2. จัดการเมนูมือถือ และย้ายแถบสีมิ้นท์เวลาคลิก
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileLinks = document.querySelectorAll('.mobile-nav-link');

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
                mobileLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (!this.classList.contains('bg-nrmint')) {
                            mobileLinks.forEach(item => {
                                if (!item.classList.contains('bg-nrmint')) {
                                    item.classList.remove('bg-nrmint-pale', 'text-nrmint-dark', 'font-semibold');
                                    item.classList.add('text-slate-700');
                                }
                            });
                            this.classList.remove('text-slate-700');
                            this.classList.add('bg-nrmint-pale', 'text-nrmint-dark', 'font-semibold');
                        }
                        mobileMenu.classList.add('hidden');
                    });
                });
            }

            // 3. จัดการตัวกรองแผนกวิชา
            const filterButtons = document.querySelectorAll('.filter-btn');
            const deptCards = document.querySelectorAll('.dept-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const category = button.getAttribute('data-filter');
                    filterButtons.forEach(btn => {
                        btn.classList.remove('bg-nrmint', 'text-white', 'shadow-sm');
                        btn.classList.add('bg-white', 'border', 'border-emerald-200', 'text-slate-700', 'hover:bg-nrmint-pale');
                    });
                    button.classList.remove('bg-white', 'border', 'border-emerald-200', 'text-slate-700', 'hover:bg-nrmint-pale');
                    button.classList.add('bg-nrmint', 'text-white', 'shadow-sm');

                    deptCards.forEach(card => {
                        if (category === 'all' || card.getAttribute('data-category') === category) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>