<?php
// Enable error reporting for debugging
error_reporting(0);
include 'database_connection.php';

// ==========================================
// API / DATA FETCHING HANDLER
// ==========================================

// Handle State Updates & Retrieval (For Viewer Sync)
if (isset($_REQUEST['action']) && ($_REQUEST['action'] === 'update_state' || $_REQUEST['action'] === 'get_state')) {
    header('Content-Type: application/json');
    
    // Sanitize ID to prevent directory traversal
    $gameId = isset($_REQUEST['id']) ? preg_replace('/[^a-zA-Z0-9]/', '', $_REQUEST['id']) : 'default';
    if(empty($gameId)) $gameId = 'default';
    
    // --- STORAGE CONFIGURATION ---
    $storageDir = 'sessions_store'; // Folder to store session files
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0755, true); // Create directory if not exists
    }
    
    $stateFile = "{$storageDir}/state_{$gameId}.json"; // Path within the folder

    if ($_REQUEST['action'] === 'update_state') {
        // --- AUTOMATIC CLEANUP LOGIC ---
        // Delete files older than 48 hours
        if (rand(1, 20) === 1) {
            $files = glob("{$storageDir}/state_*.json");
            $now = time();
            $retentionPeriod = 48 * 60 * 60; // 48 hours in seconds
            
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file)) {
                        if ($now - filemtime($file) >= $retentionPeriod) {
                            @unlink($file); // Delete old file
                        }
                    }
                }
            }
        }

        $data = $_POST['data'] ?? '';
        file_put_contents($stateFile, $data);
        echo json_encode(["status" => "success", "id" => $gameId]);
    } elseif ($_REQUEST['action'] === 'get_state') {
        if (file_exists($stateFile)) {
            echo file_get_contents($stateFile);
        } else {
            echo json_encode(["question" => "انتظار البث...", "answer" => "", "showAnswer" => false]);
        }
    }
    exit;
}

// Handle Question Fetching
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    if (!$connect && !$conn) {
        $connect = mysqli_connect('localhost', 'u968371147_KnzAlma3rifa', 'Old@316349', 'u968371147_KnzAlma3rifa');
    }

    if (!$connect) {
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }

    $searchkey = $_POST['searchkey'] ?? '';
    $rawTable = $_POST['tablename'] ?? '';

    // Allowed tables whitelist (From your correct code)
    $allowed_tables = [
        'AllQeations', 'alphabetQuiz', 'As2ilatHurof', 'BahrQ', 'bahrswar',
        'gool', 'KalmaMochtaraka', 'MilionOne', 'MinHarfin', 'moojam', 'Moradfat',
        'Motlazemat', 'wordsGoolBsLaTgool', 'QuikQuations', 'test',
        // Virtual mapped tables
        'bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'
    ];

    if (!in_array($rawTable, $allowed_tables)) {
        echo json_encode(["error" => "Invalid table request"]);
        exit;
    }

    // --- Table Mapping & Logic (Corrected based on fetch.php/a.php) ---
    $realTable = $rawTable;
    $finalKey = $searchkey;

    // 1. Map Virtual BahrQ tables
    if (in_array($rawTable, ['bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'])) {
        $realTable = 'BahrQ';
        // Map the key for BahrQ
        if ($rawTable === 'bahrbar') $finalKey = 'بحر بر';
        elseif ($rawTable === 'bahrharb') $finalKey = 'بحر حرب';
        elseif ($rawTable === 'bahrsahar') $finalKey = 'بحر سحر';
        elseif ($rawTable === 'imtidad') $finalKey = 'امتداد';
    }
    // 2. KalmaMochtaraka logic
    elseif ($rawTable === 'KalmaMochtaraka') {
        $finalKey = 'الكلمة المشتركة';
    }
    // 3. MinHarfin Logic
    elseif ($rawTable === 'MinHarfin') {
        // If it is NOT a single letter (e.g. 'majal'), use 'majal' as key
        // Note: mb_strlen check handles if user sent a specific letter
        if (mb_strlen($searchkey, 'UTF-8') !== 1) {
            $finalKey = 'majal';
        }
    }

    // --- QUERY CONSTRUCTION ---
    // We strictly follow this pattern:
    $query = "SELECT * FROM `$realTable` WHERE letter = '$finalKey' ORDER BY RAND() LIMIT 1";
    
    $result = mysqli_query($connect, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "No data found", "query" => $query, "key_used" => $finalKey, "table_used" => $realTable]);
    }
    exit;
}

// ==========================================
// INITIALIZATION
// ==========================================
$mode = $_GET['mode'] ?? 'dashboard';
$url = $_GET['url'] ?? '';

// Pre-fetch for Million
$million_rows = [];
if ($mode === 'million') {
    if (!$connect)
        $connect = mysqli_connect('localhost', 'u968371147_KnzAlma3rifa', 'Old@316349', 'u968371147_KnzAlma3rifa');
    $sql = "select * from MilionOne ORDER BY RAND() LIMIT 50";
    $result = mysqli_query($connect, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $million_rows[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>جواهر لوفليجو المعرفية</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- QR Code Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <style>
        :root {
            --glass-bg: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
            --neon-purple: #a855f7;
            --neon-blue: #3b82f6;
            --dark-navy: #020617; 
            --accent-green: #10b981;
        }
        body { 
            font-family: 'Cairo', 'Tajawal', sans-serif; 
            background-color: #020617;
            background-image: 
                radial-gradient(circle at 50% 0%, #1e1b4b 0%, transparent 40%),
                radial-gradient(circle at 0% 50%, #312e81 0%, transparent 25%);
            color: #f3f4f6;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Grid Background Pattern */
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
        }
        
        /* Glassmorphism Utilities */
        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 24px -1px rgba(0, 0, 0, 0.2);
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.7), rgba(15, 23, 42, 0.8));
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            transform: translateY(-4px);
            border-color: rgba(168, 85, 247, 0.4);
            box-shadow: 0 10px 30px -5px rgba(168, 85, 247, 0.15);
        }
        
        .iframe-container { height: 100vh; width: 100vw; position: fixed; top: 0; left: 0; z-index: 50; background: white; border: none; }
        
        .nav-home-btn {
            position: fixed; top: 20px; right: 20px; z-index: 9999;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            color: white; padding: 10px 20px; border-radius: 16px;
            cursor: pointer; box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            font-weight: bold; font-size: 14px;
            display: flex; align-items: center; gap: 8px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .nav-home-btn:hover { transform: translateY(-2px); border-color: var(--neon-purple); color: var(--neon-purple); }

        /* Custom Inputs */
        .gaming-input {
            background: rgba(15, 23, 42, 0.6);
            border: 2px solid rgba(59, 130, 246, 0.2);
            transition: all 0.3s ease;
        }
        .gaming-input:focus {
            border-color: var(--neon-purple);
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
            background: rgba(15, 23, 42, 0.9);
        }

        /* Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.1); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeInUp 0.5s ease-out forwards; }
        
        @keyframes popIn {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-pop { animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }

        @keyframes pulse-glow {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        .pulse-bg { animation: pulse-glow 3s infinite; }

        .game-header { background-color: #84cc16; border-bottom: 6px solid #1e1b4b; }
        .card-border { border: 5px solid #1e1b4b; box-shadow: 8px 8px 0px 0px rgba(30, 27, 75, 0.2); }
    </style>
<link rel="stylesheet" href="/new_design.css">
</head>
<body class="min-h-screen relative">

<!-- Background Grid -->
<div class="fixed inset-0 z-0 bg-grid-pattern pointer-events-none"></div>

<!-- Animated Background Elements -->
<div class="animated-bg-element bg-element-1"></div>
<div class="animated-bg-element bg-element-2"></div>

<?php if ($mode !== 'dashboard' && $mode !== 'streamer_game'): ?>
        <div onclick="window.location.href='index.php'" class="nav-home-btn group">
            <span class="material-symbols-outlined text-[20px] group-hover:text-purple-400">home</span> الرئيسية
        </div>
<?php endif; ?>

<?php
// Data definitions for categories (Used in Setup and Game)
// UPDATED based on user request to fix input types for correct DB fetching
$games_def = [
    'AllQeations' => ['icon' => 'quiz', 'label' => 'جميع الأسئلة', 'input' => 'category'],
    'alphabetQuiz' => ['icon' => 'sort_by_alpha', 'label' => 'الأبجدية', 'input' => 'letter'],
    'QuikQuations' => ['icon' => 'bolt', 'label' => 'أسئلة سريعة', 'input' => 'letter'],
    'bahrharb' => ['icon' => 'swords', 'label' => 'بحر حرب', 'input' => 'none'],
    'KalmaMochtaraka' => ['icon' => 'link', 'label' => 'الكلمة المشتركة', 'input' => 'none'],
    'MinHarfin' => ['icon' => 'short_text', 'label' => 'من حرفين', 'input' => 'none'], // Fixed: fetches directly (majal)
    'bahrbar' => ['icon' => 'waves', 'label' => 'بحر بر', 'input' => 'none'],
    'bahrsahar' => ['icon' => 'auto_awesome', 'label' => 'بحر سحر', 'input' => 'none'],
    'imtidad' => ['icon' => 'multiple_stop', 'label' => 'امتداد', 'input' => 'none'],
    'Moradfat' => ['icon' => 'menu_book', 'label' => 'مرادفات', 'input' => 'letter'], // Fixed: requires letter
    'Motlazemat' => ['icon' => 'join', 'label' => 'متلازمات', 'input' => 'letter'], // Fixed: requires letter
    'As2ilatHurof' => ['icon' => 'abc', 'label' => 'أسئلة حروف', 'input' => 'letter'],
    'moojam' => ['icon' => 'library_books', 'label' => 'معجم', 'input' => 'letter'], // Fixed: requires letter
];
$arabicChars = ['أ','ب','ت','ث','ج','ح','خ','د','ذ','ر','ز','س','ش','ص','ض','ط','ظ','ع','غ','ف','ق','ك','ل','م','ن','ه','و','ي'];
$categories = ['اختراعات واكتشافات', 'أساطير', 'إسلاميات', 'أصوات', 'إعلام وصحافة', 'أكمل الآية', 'الأوسكار', 'ألغاز', 'ألقاب الحكام', 'ألقاب الشعراء', 'ألقاب وكنى', 'أمثال', 'أوائل وأواخر', 'تاريخ', 'ترجمة', 'تقنية', 'ثنائيات', 'جغرافيا', 'جوائز نوبل', 'جوائز', 'ديانات', 'رياضة', 'سياسة', 'طب', 'عواصم', 'فلسفة واجتماع', 'فلك', 'فنون', 'فوبيا', 'قادة ومعارك', 'قرآن', 'كتب ومؤلفون', 'لغات وعملات', 'لغة وأدب', 'مشاهير', 'مصطلحات واختصارات', 'معالم وآثار', 'معلومات عامة', 'من القائل', 'نبات وحيوان', 'وفيات الأعلام'];

// ==========================================
// MODE: DASHBOARD (MAIN MENU)
// ==========================================
if ($mode === 'dashboard'):
    $solo_games = [
        ['title' => 'مليون سؤال', 'mode' => 'million', 'desc' => 'اختبر ثقافتك العامة', 'bg' => 'from-amber-500/20 to-orange-600/20', 'icon' => 'school', 'color' => 'text-amber-400'],
        ['title' => 'الأبجدية', 'mode' => 'q', 'table' => 'alphabetQuiz', 'desc' => 'أسئلة حسب الحروف', 'bg' => 'from-blue-500/20 to-cyan-500/20', 'icon' => 'sort_by_alpha', 'color' => 'text-cyan-400'],
        ['title' => 'أسئلة سريعة', 'mode' => 'q', 'table' => 'QuikQuations', 'desc' => 'تحدي السرعة', 'bg' => 'from-emerald-500/20 to-teal-600/20', 'icon' => 'bolt', 'color' => 'text-emerald-400'],
        ['title' => 'صح أم خطأ', 'mode' => 'true_false', 'desc' => 'معلومات سريعة', 'bg' => 'from-red-600/20 to-red-800/20', 'icon' => 'check_circle', 'color' => 'text-red-400'],
        ['title' => 'بحر حرب', 'mode' => 'q', 'table' => 'bahrharb', 'desc' => 'تحدي استراتيجي', 'bg' => 'from-red-500/20 to-rose-600/20', 'icon' => 'swords', 'color' => 'text-rose-400'],
        ['title' => 'الكلمة المشتركة', 'mode' => 'q', 'table' => 'KalmaMochtaraka', 'desc' => 'اوجد الرابط', 'bg' => 'from-pink-500/20 to-rose-500/20', 'icon' => 'link', 'color' => 'text-pink-400'],
        ['title' => 'من حرفين', 'mode' => 'q', 'table' => 'MinHarfin', 'desc' => 'لغوية بسيطة', 'bg' => 'from-violet-600/20 to-indigo-600/20', 'icon' => 'short_text', 'color' => 'text-indigo-400'],
        ['title' => 'بحر بر', 'mode' => 'q', 'table' => 'bahrbar', 'desc' => 'تنوع معرفي', 'bg' => 'from-sky-500/20 to-blue-600/20', 'icon' => 'waves', 'color' => 'text-sky-400'],
        ['title' => 'بحر سحر', 'mode' => 'q', 'table' => 'bahrsahar', 'desc' => 'ألغاز شيقة', 'bg' => 'from-purple-500/20 to-violet-600/20', 'icon' => 'auto_awesome', 'color' => 'text-purple-400'],
        ['title' => 'امتداد', 'mode' => 'q', 'table' => 'imtidad', 'desc' => 'تواصل الأفكار', 'bg' => 'from-yellow-500/20 to-amber-500/20', 'icon' => 'multiple_stop', 'color' => 'text-yellow-400'],
        ['title' => 'مرادفات', 'mode' => 'q', 'table' => 'Moradfat', 'desc' => 'قوة اللغة', 'bg' => 'from-red-500/20 to-orange-500/20', 'icon' => 'menu_book', 'color' => 'text-orange-400'],
        ['title' => 'متلازمات', 'mode' => 'q', 'table' => 'Motlazemat', 'desc' => 'ثنائيات شهيرة', 'bg' => 'from-blue-500/20 to-indigo-500/20', 'icon' => 'join', 'color' => 'text-blue-400'],
        ['title' => 'أسئلة حروف', 'mode' => 'q', 'table' => 'As2ilatHurof', 'desc' => 'تحدي الحروف', 'bg' => 'from-indigo-600/20 to-purple-700/20', 'icon' => 'abc', 'color' => 'text-indigo-400'],
        ['title' => 'معجم', 'mode' => 'q', 'table' => 'moojam', 'desc' => 'كنز المفردات', 'bg' => 'from-gray-600/20 to-gray-800/20', 'icon' => 'library_books', 'color' => 'text-gray-400'],
        ['title' => 'جميع الأسئلة', 'mode' => 'q', 'table' => 'AllQeations', 'desc' => 'بنك المعلومات', 'bg' => 'from-fuchsia-700/20 to-purple-800/20', 'icon' => 'quiz', 'color' => 'text-fuchsia-400'],
    ];

    $tools = [
        ['title' => 'موسوعة', 'mode' => 'iframe', 'url' => 'Wiki/', 'icon' => 'import_contacts'],
        ['title' => 'الباحث الذهبي', 'mode' => 'iframe', 'url' => 'Wiki/WikiSearch.php', 'icon' => 'search'],
        ['title' => 'قل-بس لا-تقول', 'mode' => 'iframe', 'url' => 'gol/', 'icon' => 'record_voice_over'],
        ['title' => 'بحر صور', 'mode' => 'iframe', 'url' => 'BahrSwar/', 'icon' => 'image'],
        ['title' => 'التحدي', 'mode' => 'iframe', 'url' => 'T7/index.php', 'icon' => 'target'],
        ['title' => 'كلمة وصورة', 'mode' => 'iframe', 'url' => 'klma-w-sora/index.html', 'icon' => 'photo_camera'],
        ['title' => 'كرة القدم', 'mode' => 'iframe', 'url' => 'koora/index.html', 'icon' => 'sports_soccer'],
    ];
    ?>
    
    <!-- Hero Section -->
    <section class="relative pt-12 pb-12 md:pt-20 text-center z-10 px-4">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[100px] pulse-bg pointer-events-none"></div>
        
        <h1 class="relative text-5xl md:text-7xl font-black text-white mb-4 tracking-tight">
            جواهر <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">المعرفة</span>
        </h1>
        <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-12 font-light">
            المنصة الأولى لصناعة المسابقات التفاعلية والبث المباشر. ارفع مستوى التحدي مع ألعاب ثقافية احترافية.
        </p>
    </section>

    <!-- Main Content Area -->
    <div class="container mx-auto px-4 max-w-7xl pb-24 relative z-10">
        
        <!-- Featured Card: Streamer Mode -->
        <div class="mb-16 animate-fade-up">
            <a href="?mode=streamer_setup" class="block group relative">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 rounded-3xl blur opacity-30 group-hover:opacity-60 transition duration-500"></div>
                <div class="relative bg-gray-900/80 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-12 overflow-hidden hover:border-purple-500/50 transition duration-300">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-right flex-1">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-500/30 text-purple-300 text-sm font-bold mb-4">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                                </span>
                                مخصص للبثوث المباشرة
                            </div>
                            <h2 class="text-3xl md:text-4xl font-bold text-white mb-3">مسابقة البث المباشر</h2>
                            <p class="text-gray-400 text-lg mb-6">أنشئ غرفة تحكم متكاملة، أدر الفرق، واعرض الأسئلة بشاشة احترافية لجمهورك.</p>
                            <span class="inline-block bg-white text-gray-900 px-8 py-3 rounded-xl font-bold hover:bg-purple-50 transition shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                                بدء الإعداد الآن
                            </span>
                        </div>
                        <div class="md:w-1/3 flex justify-center">
                            <span class="material-symbols-outlined text-9xl text-gray-700/50 group-hover:text-purple-500/80 transition duration-500 transform group-hover:scale-110 rotate-12">podcasts</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Section: Solo Games -->
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-8 px-2">
                <span class="material-symbols-outlined text-3xl text-pink-500">sports_esports</span>
                <h3 class="text-2xl font-bold text-white">الألعاب الفردية</h3>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($solo_games as $index => $item):
                    $link = "?mode=" . $item['mode'];
                    if (isset($item['table'])) $link .= "&table=" . $item['table'];
                    ?>
                    <a href="<?php echo $link; ?>" class="glass-card rounded-2xl p-5 flex flex-col items-center text-center group relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br <?php echo $item['bg']; ?> opacity-0 group-hover:opacity-100 transition duration-500"></div>
                        <div class="relative z-10">
                            <div class="w-14 h-14 rounded-full bg-gray-800/50 flex items-center justify-center mb-3 mx-auto border border-white/5 group-hover:border-white/20 transition">
                                <span class="material-symbols-outlined text-3xl <?php echo $item['color']; ?>"><?php echo $item['icon']; ?></span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-100 mb-1"><?php echo $item['title']; ?></h4>
                            <p class="text-xs text-gray-500 group-hover:text-gray-300 transition"><?php echo $item['desc']; ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section: Tools -->
        <div>
            <div class="flex items-center gap-3 mb-8 px-2">
                <span class="material-symbols-outlined text-3xl text-blue-500">widgets</span>
                <h3 class="text-2xl font-bold text-white">أدوات إضافية</h3>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($tools as $item): 
                    $link = "?mode=" . $item['mode'] . "&url=" . urlencode($item['url']);
                ?>
                    <a href="<?php echo $link; ?>" class="bg-gray-800/40 hover:bg-gray-800/80 border border-white/5 hover:border-blue-500/30 rounded-xl p-4 flex items-center gap-3 transition group">
                        <span class="material-symbols-outlined text-gray-400 group-hover:text-blue-400"><?php echo $item['icon']; ?></span>
                        <span class="font-semibold text-gray-300 group-hover:text-white text-sm"><?php echo $item['title']; ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

<?php 
// ==========================================
// MODE: STREAMER SETUP (COMMAND CENTER)
// ==========================================
elseif ($mode === 'streamer_setup'): 
?>
    <!-- ... (No changes to setup section) ... -->
    <div class="min-h-screen flex items-center justify-center p-4 py-20 relative z-10">
        <!-- Background Decor -->
        <div class="absolute top-20 left-10 w-64 h-64 bg-purple-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl"></div>

        <div class="glass-panel rounded-[40px] p-8 md:p-12 max-w-4xl w-full animate-fade-up border border-white/10 relative overflow-hidden">
            <!-- Top Bar -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-purple-500 via-blue-500 to-purple-500"></div>

            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-800/80 mb-6 border border-white/10 shadow-[0_0_30px_rgba(168,85,247,0.2)]">
                    <span class="material-symbols-outlined text-5xl text-purple-400">settings_input_antenna</span>
                </div>
                <h2 class="text-4xl font-black text-white tracking-tight">إعداد غرفة التحكم</h2>
                <p class="text-gray-400 mt-2">قم بتجهيز الفرق وقواعد اللعبة قبل الانطلاق</p>
            </div>
            
            <div class="grid md:grid-cols-12 gap-10">
                <!-- Section 1: Teams Input -->
                <div class="md:col-span-7 space-y-6">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-gray-300 font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-purple-400">groups</span>
                            الفرق المتنافسة
                        </label>
                        <span class="text-xs bg-gray-800 px-2 py-1 rounded text-gray-500">الحد الأدنى 1</span>
                    </div>

                    <div id="teamsList" class="space-y-4 max-h-[300px] overflow-y-auto custom-scrollbar p-1">
                        <div class="relative group animate-pop">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 material-symbols-outlined">badge</span>
                            <input type="text" placeholder="اسم الفريق الأول" class="gaming-input w-full py-4 pr-12 pl-4 rounded-xl text-white outline-none font-semibold placeholder-gray-600">
                        </div>
                        <div class="relative group animate-pop">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 material-symbols-outlined">badge</span>
                            <input type="text" placeholder="اسم الفريق الثاني" class="gaming-input w-full py-4 pr-12 pl-4 rounded-xl text-white outline-none font-semibold placeholder-gray-600">
                        </div>
                    </div>
                    
                    <button onclick="addTeamField()" class="w-full py-3 border-2 border-dashed border-gray-700 hover:border-purple-500/50 rounded-xl text-gray-400 hover:text-purple-300 font-bold transition flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">add</span> إضافة فريق جديد
                    </button>
                </div>

                <!-- Section 2: Game Rules -->
                <div class="md:col-span-5 space-y-8 bg-gray-900/40 p-6 rounded-2xl border border-white/5">
                     <!-- Question Count -->
                     <div>
                        <div class="flex justify-between text-sm font-bold mb-4">
                            <span class="text-gray-300 flex items-center gap-2"><span class="material-symbols-outlined text-blue-400 text-sm">grid_view</span> عدد الأسئلة</span>
                            <span id="qCountDisplay" class="text-blue-400 bg-blue-400/10 px-2 rounded">20</span>
                        </div>
                        <input type="range" id="qCountInput" min="4" max="50" value="20" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-blue-500" oninput="document.getElementById('qCountDisplay').innerText = this.value">
                        <div class="flex justify-between text-[10px] text-gray-600 mt-1"><span>4</span><span>50</span></div>
                    </div>

                    <!-- Timer Default -->
                    <div>
                        <div class="flex justify-between text-sm font-bold mb-4">
                            <span class="text-gray-300 flex items-center gap-2"><span class="material-symbols-outlined text-red-400 text-sm">timer</span> وقت الإجابة</span>
                            <span id="timerDisplay" class="text-red-400 bg-red-400/10 px-2 rounded">15 ثانية</span>
                        </div>
                        <input type="range" id="timerInput" min="5" max="60" step="5" value="15" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-red-500" oninput="document.getElementById('timerDisplay').innerText = this.value + ' ثانية'">
                         <div class="flex justify-between text-[10px] text-gray-600 mt-1"><span>5</span><span>60</span></div>
                    </div>

                    <!-- Game Mode (Turn vs Fast) -->
                    <div>
                        <label class="block text-gray-300 text-sm font-bold mb-3">نظام الأدوار</label>
                        <div class="grid grid-cols-2 gap-3">
                             <label class="cursor-pointer relative">
                                <input type="radio" name="gameStyle" value="fastest" checked class="peer hidden">
                                <div class="py-3 px-2 rounded-xl border border-gray-600 text-center text-xs font-bold text-gray-400 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-500 transition hover:bg-gray-800">
                                    الأسرع إجابة
                                </div>
                            </label>
                            <label class="cursor-pointer relative">
                                <input type="radio" name="gameStyle" value="turn" class="peer hidden">
                                <div class="py-3 px-2 rounded-xl border border-gray-600 text-center text-xs font-bold text-gray-400 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-500 transition hover:bg-gray-800">
                                    نظام الأدوار
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Selection Mode (Manual vs Pre-made) -->
                    <div>
                        <label class="block text-gray-300 text-sm font-bold mb-3">نظام اختيار الأسئلة</label>
                        <div class="grid grid-cols-2 gap-3">
                             <label class="cursor-pointer relative" onclick="toggleGridConfig(false)">
                                <input type="radio" name="selectionMode" value="manual" checked class="peer hidden">
                                <div class="py-3 px-2 rounded-xl border border-gray-600 text-center text-xs font-bold text-gray-400 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-500 transition hover:bg-gray-800">
                                    اختيار مباشر (يدوي)
                                </div>
                            </label>
                            <label class="cursor-pointer relative" onclick="toggleGridConfig(true)">
                                <input type="radio" name="selectionMode" value="premade" class="peer hidden">
                                <div class="py-3 px-2 rounded-xl border border-gray-600 text-center text-xs font-bold text-gray-400 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-500 transition hover:bg-gray-800">
                                    تجهيز المجالات مسبقاً
                                </div>
                            </label>
                        </div>
                        
                        <!-- Grid Config Button -->
                        <div id="gridConfigBtnArea" class="hidden mt-3">
                            <button onclick="openBulkSetupModal()" class="w-full py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold rounded-xl transition flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">checklist</span> اختر مجالات المسابقة
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col-reverse md:flex-row gap-4 mt-12 pt-8 border-t border-gray-700/50">
                <button onclick="window.location.href='?mode=dashboard'" class="md:w-1/3 py-4 rounded-xl text-gray-400 font-bold hover:text-white hover:bg-gray-800 transition">
                    إلغاء والعودة
                </button>
                <button onclick="startStreamGame()" class="md:w-2/3 py-4 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 text-white text-lg font-bold hover:shadow-[0_0_30px_rgba(147,51,234,0.4)] hover:scale-[1.02] transition transform flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined">rocket_launch</span>
                    إطلاق المسابقة
                </button>
            </div>
        </div>
    </div>
    
    <!-- Bulk Setup Modal (New) -->
    <div id="bulkSetupModal" class="hidden fixed inset-0 z-[100] bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-3xl p-6 w-full max-w-5xl h-[85vh] flex flex-col relative">
             <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-500">playlist_add</span> تحديد مجالات المسابقة
                </h3>
                <button onclick="$('#bulkSetupModal').addClass('hidden')" class="bg-gray-800 hover:bg-red-500 text-white p-2 rounded-full transition"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <p class="text-gray-400 mb-4 text-sm">اضغط على المجالات التي تريد إضافتها. سيتم توزيع هذه المجالات عشوائياً على أرقام الأسئلة.</p>

            <div class="flex flex-1 gap-6 overflow-hidden">
                <!-- Left: Available Categories -->
                <div class="w-1/2 flex flex-col gap-3">
                     <h4 class="text-white font-bold mb-2">القائمة الرئيسية</h4>
                     <div class="flex-1 overflow-y-auto custom-scrollbar bg-gray-800/50 rounded-2xl p-3 border border-gray-700 space-y-2">
                        <?php foreach ($games_def as $key => $data): ?>
                            <div class="p-3 rounded-xl bg-gray-700 hover:bg-gray-600 flex justify-between items-center cursor-pointer group" onclick="prepareBulkSub('<?php echo $key; ?>', '<?php echo $data['label']; ?>', '<?php echo $data['input']; ?>')">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-emerald-400"><?php echo $data['icon']; ?></span>
                                    <span class="font-bold text-gray-200"><?php echo $data['label']; ?></span>
                                </div>
                                <span class="material-symbols-outlined text-gray-500 group-hover:text-white">chevron_left</span>
                            </div>
                        <?php endforeach; ?>
                     </div>
                </div>

                <!-- Right: Sub Selection & Pool -->
                <div class="w-1/2 flex flex-col gap-3">
                    <!-- Sub Selection Area -->
                    <div id="bulkSubArea" class="hidden bg-gray-800/80 p-3 rounded-xl border border-gray-600">
                        <div class="flex justify-between items-center mb-2">
                             <h4 id="bulkSubTitle" class="text-emerald-400 font-bold">...</h4>
                             <button onclick="addToBulkPool(currentBulkKey, currentBulkLabel, 'random')" class="px-3 py-1 bg-purple-600 hover:bg-purple-500 rounded-lg text-xs font-bold text-white">إضافة عشوائي</button>
                        </div>
                        <div id="bulkSubOptions" class="grid grid-cols-3 gap-2 max-h-[150px] overflow-y-auto custom-scrollbar">
                            <!-- Injected JS -->
                        </div>
                    </div>

                    <h4 class="text-white font-bold mt-2 flex justify-between">
                        <span>المجالات المختارة</span>
                        <span id="poolCountBadge" class="bg-blue-600 text-white px-2 rounded-full text-xs flex items-center">0</span>
                    </h4>
                    <div id="bulkPoolList" class="flex-1 overflow-y-auto custom-scrollbar bg-gray-800/30 rounded-2xl p-3 border border-gray-700 space-y-2">
                        <div class="text-gray-500 text-center py-10 text-sm">لم يتم اختيار أي مجال بعد</div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 pt-4 border-t border-gray-700 flex justify-end">
                <button onclick="$('#bulkSetupModal').addClass('hidden')" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl">حفظ وإغلاق</button>
            </div>
        </div>
    </div>
    
    <script>
        // Setup State
        let setupGridMapping = {};
        let bulkPool = [];
        let currentBulkKey = '';
        let currentBulkLabel = '';

        // Data from PHP
        const arabicCharsJS = <?php echo json_encode($arabicChars); ?>;
        const categoriesJS = <?php echo json_encode($categories); ?>;

        function toggleGridConfig(show) {
            const btn = document.getElementById('gridConfigBtnArea');
            if(show) btn.classList.remove('hidden');
            else btn.classList.add('hidden');
        }
        function addTeamField() {
            const count = document.querySelectorAll('.gaming-input').length + 1;
            const div = document.createElement('div');
            div.className = 'relative group animate-pop';
            div.innerHTML = `<span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 material-symbols-outlined">badge</span><input type="text" placeholder="اسم الفريق ${count}" class="gaming-input w-full py-4 pr-12 pl-4 rounded-xl text-white outline-none font-semibold placeholder-gray-600">`;
            document.getElementById('teamsList').appendChild(div);
            document.getElementById('teamsList').scrollTop = document.getElementById('teamsList').scrollHeight;
        }
        
        // --- BULK SELECTION LOGIC ---
        function openBulkSetupModal() { 
            $('#bulkSetupModal').removeClass('hidden'); 
            renderBulkPool(); 
        }

        function prepareBulkSub(key, label, inputType) {
            currentBulkKey = key;
            currentBulkLabel = label;
            $('#bulkSubTitle').text(label);
            $('#bulkSubArea').removeClass('hidden');
            
            const container = $('#bulkSubOptions');
            container.empty();

            if (inputType === 'none') {
                // Direct Add
                addToBulkPool(key, label, 'random');
                $('#bulkSubArea').addClass('hidden'); // Hide since added immediately
            } else if (inputType === 'letter') {
                arabicCharsJS.forEach(char => {
                    container.append(`<button onclick="addToBulkPool('${key}', '${label}', '${char}')" class="bg-gray-700 hover:bg-emerald-600 text-white p-2 rounded text-sm font-bold transition">${char}</button>`);
                });
            } else if (inputType === 'category') {
                categoriesJS.forEach(cat => {
                     container.append(`<button onclick="addToBulkPool('${key}', '${label}', '${cat}')" class="bg-gray-700 hover:bg-emerald-600 text-white p-2 rounded text-[10px] font-bold transition truncate">${cat}</button>`);
                });
            }
        }

        function addToBulkPool(key, label, subKey) {
            bulkPool.push({ key, label, subKey });
            renderBulkPool();
            
            // Visual feedback
            const btn = $(event.target);
            btn.addClass('bg-green-500 scale-95').removeClass('bg-gray-700');
            setTimeout(() => btn.removeClass('bg-green-500 scale-95').addClass('bg-gray-700'), 200);
        }

        function removeFromBulkPool(index) {
            bulkPool.splice(index, 1);
            renderBulkPool();
        }

        function renderBulkPool() {
            $('#poolCountBadge').text(bulkPool.length);
            const container = $('#bulkPoolList');
            container.empty();
            
            if (bulkPool.length === 0) {
                container.html('<div class="text-gray-500 text-center py-10 text-sm">لم يتم اختيار أي مجال بعد</div>');
                return;
            }

            bulkPool.forEach((item, index) => {
                let display = item.label;
                if (item.subKey && item.subKey !== 'random') display += ` (${item.subKey})`;
                
                container.append(`
                    <div class="flex justify-between items-center bg-gray-700/50 p-3 rounded-xl border border-gray-600 animate-pop">
                        <span class="text-sm font-bold text-gray-200">${display}</span>
                        <button onclick="removeFromBulkPool(${index})" class="text-red-400 hover:text-red-300"><span class="material-symbols-outlined text-lg">delete</span></button>
                    </div>
                `);
            });
        }

        function startStreamGame() {
            const inputs = document.querySelectorAll('.gaming-input');
            let teams = [];
            inputs.forEach(inp => { if(inp.value.trim()) teams.push({name: inp.value.trim(), score: 0}); });
            if(teams.length < 1) return alert('الرجاء إضافة فريق واحد على الأقل');
            
            const gameStyle = document.querySelector('input[name="gameStyle"]:checked').value;
            const selectionMode = document.querySelector('input[name="selectionMode"]:checked').value;
            const qCount = parseInt(document.getElementById('qCountInput').value);
            const timerDefault = parseInt(document.getElementById('timerInput').value);
            const gameId = Math.random().toString(36).substring(2, 9);
            
            let finalGridMapping = {};
            
            // Generate Grid from Bulk Pool if Premade Mode
            if (selectionMode === 'premade') {
                if (bulkPool.length === 0) return alert('الرجاء اختيار مجالات المسابقة أولاً!');
                
                // Shuffle Pool
                let shuffledPool = [...bulkPool].sort(() => Math.random() - 0.5);
                
                for (let i = 1; i <= qCount; i++) {
                    // Cycle through pool if smaller than qCount
                    const item = shuffledPool[(i - 1) % shuffledPool.length];
                    finalGridMapping[i] = item;
                }
            } else {
                finalGridMapping = {}; // Empty for manual mode
            }

            const config = { gameId: gameId, teams: teams, viewMode: 'dual', gameStyle: gameStyle, selectionMode: selectionMode, gridMapping: finalGridMapping, qCount: qCount, timerDefault: timerDefault, currentTurnIndex: 0, rouletteDone: false, gridState: {} };
            localStorage.setItem('streamer_config', JSON.stringify(config));
            window.location.href = '?mode=streamer_game';
        }
    </script>

<?php 
// ==========================================
// MODE: STREAMER GAME BOARD
// ==========================================
elseif ($mode === 'streamer_game'): 
?>
    <!-- Same structure as before, just updating the fetching script logic -->
    <div class="h-screen flex flex-col overflow-hidden bg-gray-100 text-gray-900 relative">
        <!-- Privacy Curtain -->
        <div id="privacyCurtain" class="hidden fixed inset-0 z-[100] bg-black flex flex-col items-center justify-center text-white">
            <span class="material-symbols-outlined text-9xl text-gray-600 mb-6">visibility_off</span>
            <h1 class="text-5xl font-bold mb-4">البث محجوب مؤقتاً</h1>
            <p class="text-xl text-gray-400 mb-8">يتم عرض معلومات سرية (رابط المشاهدة)</p>
            <button onclick="togglePrivacyCurtain()" class="bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 px-12 rounded-full text-xl transition shadow-lg">استئناف البث</button>
        </div>

        <!-- Roulette Overlay -->
        <div id="rouletteOverlay" class="fixed inset-0 z-[60] bg-black/90 backdrop-blur-xl flex flex-col items-center justify-center hidden">
            <h2 class="text-4xl font-bold text-white mb-8 animate-fade-up">من سيبدأ؟</h2>
            <div id="rouletteBox" class="w-80 h-40 bg-white/5 border border-white/20 rounded-2xl overflow-hidden relative flex items-center justify-center shadow-2xl shadow-purple-900/50">
                <div id="rouletteSpinner" class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400 p-4 text-center">???</div>
            </div>
            <button onclick="spinRoulette()" id="spinBtn" class="mt-12 px-12 py-4 bg-gradient-to-r from-purple-600 to-blue-600 rounded-full text-2xl font-bold text-white shadow-lg hover:scale-105 transition">تدوير الروليت</button>
            <button onclick="closeRoulette()" id="startBtn" class="hidden mt-12 px-12 py-4 bg-green-600 hover:bg-green-500 rounded-full text-2xl font-bold text-white shadow-lg hover:scale-105 transition animate-bounce">بدء المسابقة</button>
        </div>

        <!-- Scoring Modal -->
        <div id="scoringModal" class="fixed inset-0 z-[58] bg-black/80 flex items-center justify-center hidden backdrop-blur-sm">
             <div class="bg-white p-8 rounded-[30px] max-w-md w-full text-center border-4 border-[#1e1b4b] shadow-2xl animate-pop">
                 <h3 class="text-2xl font-black text-[#1e1b4b] mb-6">من أجاب بشكل صحيح؟</h3>
                 <div id="scoringTeamsList" class="grid grid-cols-2 gap-3 mb-6"></div>
                 <button onclick="noWinner()" class="w-full py-3 rounded-xl bg-red-100 text-red-600 font-bold hover:bg-red-200 transition">لا أحد / إجابة خاطئة</button>
             </div>
        </div>

        <!-- Header -->
        <header class="game-header p-2 flex justify-between items-center shadow-lg relative z-20 rounded-b-[20px] mx-2 mt-2">
            <div class="flex items-center gap-2">
                <button onclick="if(confirm('خروج؟')) window.location.href='?mode=streamer_setup'" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-1.5 px-4 rounded-full flex items-center gap-1 border-b-4 border-orange-700 active:border-b-0 active:translate-y-1 transition text-sm"><span class="material-symbols-outlined text-sm">logout</span> <span class="hidden md:inline">الخروج</span></button>
                <button onclick="finishTurn(false)" class="bg-[#ef4444] hover:bg-red-600 text-white font-bold py-1.5 px-4 rounded-full flex items-center gap-1 border-b-4 border-red-800 active:border-b-0 active:translate-y-1 transition text-sm"><span class="material-symbols-outlined text-sm">close</span> <span class="hidden md:inline">إنهاء</span></button>
                <button onclick="showGrid()" class="bg-white hover:bg-gray-100 text-[#1e1b4b] font-bold py-1.5 px-4 rounded-full flex items-center gap-1 border-b-4 border-gray-300 active:border-b-0 active:translate-y-1 transition text-sm"><span class="material-symbols-outlined text-sm">grid_view</span> <span class="hidden md:inline">اللوحة</span></button>
            </div>
             <div class="hidden md:block" id="manualCatBtnDesktop">
                 <button onclick="toggleCategoryModal()" class="bg-white/20 hover:bg-white/30 text-[#1e1b4b] font-bold py-2 px-6 rounded-full transition flex items-center gap-2 border border-[#1e1b4b]/20"><span class="material-symbols-outlined">category</span> <span id="currentCatLabelDisplay">تغيير الفئة</span></button>
            </div>
            <div class="hidden md:block hidden" id="premadeIndicator"><span class="bg-purple-900/10 text-purple-900 font-bold py-2 px-4 rounded-full border border-purple-900/20">نظام المجالات المجهزة</span></div>
            <div class="flex items-center gap-2" id="manualCatBtnMobile"><button onclick="toggleCategoryModal()" class="md:hidden bg-white/20 p-2 rounded-full text-[#1e1b4b] hover:bg-white/40 transition border border-[#1e1b4b]/20"><span class="material-symbols-outlined">category</span></button></div>
        </header>

        <!-- Main Layout -->
        <div class="flex flex-col lg:flex-row flex-1 overflow-hidden relative p-4 gap-4">
            <main class="flex-1 flex flex-col relative h-full">
                <div id="gridContainer" class="absolute inset-0 z-10 flex flex-col overflow-y-auto custom-scrollbar bg-white rounded-3xl border-4 border-[#1e1b4b] p-6 shadow-xl"><div id="questionsGrid" class="grid grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3 pt-4"></div></div>
                <div id="gameMainView" class="hidden absolute inset-0 z-20 flex items-center justify-center p-2 lg:p-8">
                    <div class="w-full max-w-2xl bg-white card-border rounded-[40px] relative flex flex-col min-h-[400px] lg:min-h-[500px]">
                        <div class="absolute -top-6 left-0 right-0 flex justify-center items-center gap-4 px-8 z-30">
                            <div class="bg-[#ef4444] text-white rounded-2xl flex items-center h-12 px-2 border-[3px] border-[#1e1b4b] shadow-lg gap-2 min-w-[140px] justify-between transition-colors duration-300" id="timerBox">
                                <button onclick="resetTimer()" class="p-1 hover:bg-white/20 rounded-full"><span class="material-symbols-outlined text-lg">refresh</span></button>
                                <span id="mainTimerDisplay" class="font-mono text-2xl font-bold">00:00</span>
                                <button onclick="toggleTimer()" class="p-1 hover:bg-white/20 rounded-full"><span class="material-symbols-outlined text-lg">pause</span></button>
                            </div>
                            <div class="flex-1"></div>
                            <div class="bg-[#1e1b4b] text-white rounded-2xl flex items-center justify-center h-12 px-6 border-[3px] border-[#1e1b4b] shadow-lg min-w-[120px]"><span id="qPointsDisplay" class="font-bold text-xl">10 نقطة</span></div>
                        </div>
                        <div class="flex-1 flex flex-col items-center justify-center p-8 text-center mt-6 mb-6">
                            <h2 id="mainQText" class="text-3xl md:text-5xl font-black text-[#1e1b4b] leading-tight animate-pop">جاري تحميل السؤال...</h2>
                            <div id="mainAText" class="hidden mt-6 text-2xl md:text-4xl font-bold text-green-600 bg-green-50 px-6 py-3 rounded-xl border border-green-200">الإجابة هنا</div>
                        </div>
                        <div class="absolute -bottom-6 left-0 right-0 flex justify-between px-4 md:px-12 z-30 gap-4">
                             <div id="qContextBadge" class="bg-[#1e1b4b] text-white text-lg font-bold py-3 px-6 rounded-2xl border-[3px] border-[#1e1b4b] shadow-lg flex-1 md:flex-none flex items-center justify-center gap-2"><span class="material-symbols-outlined text-yellow-400">info</span><span id="contextText">...</span></div>
                             <button onclick="revealQ()" class="bg-[#84cc16] text-white text-lg font-bold py-3 px-8 rounded-2xl border-[3px] border-[#1e1b4b] shadow-lg hover:translate-y-1 transition flex-1 md:flex-none">الإجابة</button>
                        </div>
                    </div>
                </div>
            </main>
            <aside class="h-48 lg:h-full w-full lg:w-80 flex flex-col gap-4 shrink-0">
                <div class="hidden lg:flex justify-end items-center gap-2"><span class="text-sm font-bold text-gray-500">الدور:</span><div id="turnBadge" class="bg-[#1e1b4b] text-white px-3 py-1 rounded text-xs font-mono">---</div></div>
                <div id="teamsContainer" class="flex-1 flex flex-row lg:flex-col gap-3 overflow-x-auto lg:overflow-y-auto custom-scrollbar p-1"></div>
                 <div class="mt-auto pt-1 pb-1"><button onclick="openViewerModal()" class="w-full bg-[#1e1b4b] text-white py-3 rounded-xl font-bold hover:bg-gray-800 transition flex items-center justify-center gap-2 shadow-lg border-t border-gray-700"><span class="material-symbols-outlined text-yellow-400">link</span> رابط المشاهدة</button></div>
            </aside>
        </div>
    </div>
    
    <!-- Modals (Viewer, Cat, SubCat) -->
    <div id="viewerLinkModal" class="hidden fixed inset-0 z-[70] bg-black/80 backdrop-blur-md flex items-center justify-center p-4">
        <div class="bg-gray-900 border border-gray-700 rounded-3xl p-8 max-w-lg w-full text-center relative shadow-2xl animate-pop">
            <button onclick="$('#viewerLinkModal').addClass('hidden')" class="absolute top-4 left-4 text-gray-400 hover:text-white transition"><span class="material-symbols-outlined text-3xl">close</span></button>
            <span class="material-symbols-outlined text-6xl text-red-500 mb-4 bg-red-500/10 p-4 rounded-full">lock</span>
            <h2 class="text-3xl font-black text-white mb-2">رابط سري للغاية!</h2>
            <p class="text-red-400 font-bold mb-6 text-lg border-b border-gray-700 pb-4">⚠️ هذا الرابط يعرض الإجابة الصحيحة.<br>لا تفتحه أمام الجمهور أو في البث المباشر.</p>
            <div class="space-y-4">
                <p class="text-gray-300 text-sm">انسخ الرابط وافتحه في هاتف آخر أو متصفح مخفي:</p>
                <div class="flex gap-2"><input type="text" id="viewerUrlInput" readonly class="flex-1 bg-black/50 border border-gray-600 text-gray-300 text-sm rounded-lg p-3 outline-none" value="..."><button onclick="copyLink()" id="copyBtn" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-4 rounded-lg transition flex items-center gap-1"><span class="material-symbols-outlined text-sm">content_copy</span> نسخ</button></div>
                <div class="pt-4 border-t border-gray-700 mt-4"><button onclick="togglePrivacyCurtain()" class="w-full mb-3 py-3 rounded-xl bg-gray-800 hover:bg-black text-white font-bold flex items-center justify-center gap-2 border border-gray-600"><span class="material-symbols-outlined">visibility_off</span> حجب البث (الشاشة السوداء)</button><button id="showQrBtn" onclick="showQRCode()" class="w-full py-3 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold flex items-center justify-center gap-2 shadow-lg"><span class="material-symbols-outlined">qr_code_2</span> إظهار QR Code</button><div id="qrCodeContainer" class="hidden flex-col items-center justify-center mt-4 bg-white p-4 rounded-xl mx-auto w-fit"><div id="qrcode"></div><p class="text-black text-xs font-bold mt-2">امسح الكود بجوالك</p></div></div>
            </div>
        </div>
    </div>
    <div id="categoryModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 w-full max-w-lg animate-pop border-4 border-[#1e1b4b]">
            <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-2"><h3 class="text-xl font-black text-[#1e1b4b]">اختر نوع المسابقة</h3><button onclick="toggleCategoryModal()" class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200"><span class="material-symbols-outlined">close</span></button></div>
            <div class="grid grid-cols-2 gap-3 max-h-[60vh] overflow-y-auto custom-scrollbar p-1">
                <?php foreach ($games_def as $key => $data): ?>
                    <button onclick="selectCategory('<?php echo $key; ?>', '<?php echo $data['label']; ?>', '<?php echo $data['input']; ?>', this)" class="cat-btn-modal p-4 rounded-xl bg-gray-50 text-[#1e1b4b] font-bold hover:bg-[#84cc16] hover:text-white border-2 border-transparent hover:border-[#1e1b4b] transition text-center flex flex-col items-center gap-2 shadow-sm group"><span class="material-symbols-outlined text-3xl group-hover:scale-110 transition"><?php echo $data['icon']; ?></span><?php echo $data['label']; ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div id="subCategoryModal" class="hidden fixed inset-0 z-[52] bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 w-full max-w-lg animate-pop border-4 border-[#1e1b4b]">
            <div class="flex justify-between items-center mb-4"><h3 class="text-xl font-black text-[#1e1b4b]">اختر الحرف / التصنيف</h3><button onclick="$('#subCategoryModal').addClass('hidden')" class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200"><span class="material-symbols-outlined">close</span></button></div>
            <button onclick="confirmSubCategory('random')" class="w-full mb-4 p-3 rounded-xl bg-purple-600 text-white font-bold hover:bg-purple-700 transition shadow-lg flex items-center justify-center gap-2"><span class="material-symbols-outlined">shuffle</span> عشوائي / متنوع</button>
            <div id="subModalLetters" class="grid grid-cols-6 gap-2"><?php foreach ($arabicChars as $char): ?><button onclick="confirmSubCategory('<?php echo $char; ?>')" class="aspect-square rounded-lg bg-gray-100 hover:bg-[#84cc16] hover:text-white font-bold border border-gray-200 transition"><?php echo $char; ?></button><?php endforeach; ?></div>
            <div id="subModalCategories" class="grid grid-cols-2 gap-2 hidden"><?php foreach ($categories as $cat): ?><button style=" background-color: rgb(0 1 2); " onclick="confirmSubCategory('<?php echo $cat; ?>')" class="p-3 rounded-lg bg-gray-100 hover:bg-[#84cc16] hover:text-white font-bold border border-gray-200 transition"><?php echo $cat; ?></button><?php endforeach; ?></div>
        </div>
    </div>

    <script>
        let config = JSON.parse(localStorage.getItem('streamer_config') || '{}');
        let currentCatKey = '', currentCatLabel = '', currentSubKey = '', activeQIndex = -1, timerInterval = null, timeLeft = 0, isTimerPaused = false, viewerUrl = '';
        
        $(document).ready(function() {
            if(!config.teams) { window.location.href = '?mode=streamer_setup'; return; }
            if(config.selectionMode === 'premade') { $('#manualCatBtnDesktop').addClass('hidden'); $('#manualCatBtnMobile').addClass('hidden'); $('#premadeIndicator').removeClass('hidden'); }
            renderTeams(); renderGridButtons();
            if(!config.rouletteDone) { $('#rouletteOverlay').removeClass('hidden').css('display', 'flex'); } 
            else { $('#turnBadge').text(config.teams[config.currentTurnIndex]?.name || '---'); }
            const firstKey = Object.keys(<?php echo json_encode($games_def); ?>)[0];
            const firstLabel = <?php echo json_encode(array_values($games_def)[0]['label']); ?>;
            currentCatKey = firstKey; currentCatLabel = firstLabel; $('#currentCatLabelDisplay').text(currentCatLabel);
            const baseURL = window.location.href.substring(0, window.location.href.lastIndexOf('/'));
            viewerUrl = `${baseURL}/viewer.php?id=${config.gameId || 'default'}`;
        });
        
        // ... (Previous Helper Functions: View, Privacy, Roulette, Category UI) ...
        function openViewerModal() { $('#viewerLinkModal').removeClass('hidden'); $('#viewerUrlInput').val(viewerUrl); $('#qrCodeContainer').addClass('hidden').removeClass('flex'); $('#showQrBtn').removeClass('hidden'); $('#qrcode').empty(); }
        function togglePrivacyCurtain() { $('#privacyCurtain').toggleClass('hidden'); }
        function showQRCode() { $('#showQrBtn').addClass('hidden'); $('#qrCodeContainer').removeClass('hidden').addClass('flex'); new QRCode(document.getElementById("qrcode"), { text: viewerUrl, width: 128, height: 128 }); }
        function copyLink() { const input = document.getElementById('viewerUrlInput'); input.select(); input.setSelectionRange(0, 99999); navigator.clipboard.writeText(input.value); const btn = $('#copyBtn'); const originalHtml = btn.html(); btn.html('<span class="material-symbols-outlined text-sm">check</span> تم النسخ').removeClass('bg-blue-600').addClass('bg-green-600'); setTimeout(() => { btn.html(originalHtml).removeClass('bg-green-600').addClass('bg-blue-600'); }, 2000); }
        function spinRoulette() { $('#spinBtn').addClass('hidden'); const teams = config.teams; let iterations = 0; const spinner = $('#rouletteSpinner'); const interval = setInterval(() => { const randomTeam = teams[Math.floor(Math.random() * teams.length)]; spinner.text(randomTeam.name); iterations++; if(iterations > 20) { clearInterval(interval); const winnerIndex = Math.floor(Math.random() * teams.length); config.currentTurnIndex = winnerIndex; config.rouletteDone = true; saveConfig(); spinner.text(teams[winnerIndex].name).addClass('text-[#84cc16] scale-125 transition'); $('#startBtn').removeClass('hidden'); } }, 100); }
        function closeRoulette() { $('#rouletteOverlay').hide().addClass('hidden'); renderTeams(); $('#turnBadge').text(config.teams[config.currentTurnIndex]?.name); $('#gameMainView').addClass('hidden'); $('#gridContainer').removeClass('hidden'); renderGridButtons(); }
        function toggleCategoryModal() { $('#categoryModal').toggleClass('hidden'); }
        function selectCategory(key, label, inputType, btn) { currentCatKey = key; currentCatLabel = label; $('.cat-btn-modal').removeClass('bg-[#84cc16] text-white border-[#1e1b4b]').addClass('bg-gray-50 text-[#1e1b4b]'); $(btn).removeClass('bg-gray-50 text-[#1e1b4b]').addClass('bg-[#84cc16] text-white border-[#1e1b4b]'); if(inputType === 'letter' || inputType === 'category') { $('#categoryModal').addClass('hidden'); $('#subCategoryModal').removeClass('hidden'); if(inputType === 'category') { $('#subModalLetters').addClass('hidden'); $('#subModalCategories').removeClass('hidden').addClass('grid'); } else { $('#subModalCategories').addClass('hidden').removeClass('grid'); $('#subModalLetters').removeClass('hidden'); } } else { confirmSubCategory(''); } }
        function confirmSubCategory(subKey) { currentSubKey = subKey; $('#categoryModal').addClass('hidden'); $('#subCategoryModal').addClass('hidden'); let display = currentCatLabel; if(currentSubKey && currentSubKey !== 'random') display += ` (${currentSubKey})`; $('#currentCatLabelDisplay').text(display); }
        function showGrid() { $('#gameMainView').addClass('hidden'); $('#gridContainer').removeClass('hidden'); clearInterval(timerInterval); }
        function renderGridButtons() { const grid = $('#questionsGrid'); grid.empty(); const isPremade = config.selectionMode === 'premade'; const gridMap = config.gridMapping || {}; for(let i = 1; i <= config.qCount; i++) { const isDone = config.gridState[i] === true; let bgClass = isDone ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#1e1b4b] text-white hover:bg-purple-700 cursor-pointer shadow-md hover:-translate-y-1'; let content = `<div class="text-xl font-bold">${i}</div>`; if(isPremade) { let label = "عام"; let sub = ""; if(gridMap[i]) { label = gridMap[i].label; if(gridMap[i].subKey && gridMap[i].subKey !== 'random') sub = gridMap[i].subKey; } bgClass += " flex-col p-2"; content = `<div class="absolute top-1 left-2 text-xs font-bold opacity-50">${i}</div><div class="text-sm font-bold text-center leading-tight mt-1 truncate w-full">${label}</div>${sub ? `<div class="text-xs bg-white/20 px-2 py-0.5 rounded mt-1 truncate w-full text-center">${sub}</div>` : ''}`; } grid.append(`<div onclick="openQuestion(${i})" class="${bgClass} relative aspect-square rounded-2xl flex items-center justify-center transition duration-200 border-2 border-transparent">${content}</div>`); } }
        function renderTeams() { const container = $('#teamsContainer'); container.empty(); config.teams.forEach((team, index) => { const isTurn = config.gameStyle === 'turn' && index === config.currentTurnIndex; const borderClass = isTurn ? 'border-yellow-400 ring-2 ring-yellow-400' : 'border-[#1e1b4b]'; const bgHeader = isTurn ? 'bg-yellow-100 text-[#1e1b4b]' : 'bg-[#e5e7eb] text-[#1e1b4b]'; container.append(`<div class="bg-white rounded-[20px] border-[3px] ${borderClass} p-3 shadow-md flex flex-col gap-2 min-w-[160px] lg:w-full lg:min-h-[140px] relative transition-all duration-300"><div class="${bgHeader} rounded-t-xl py-2 px-3 text-center font-bold truncate border-b border-gray-300 h-10 flex items-center justify-center">${team.name}</div><div class="flex-1 flex items-center justify-center"><span class="text-3xl font-black text-[#1e1b4b]">${team.score}</span></div><div class="flex justify-between items-center px-1"><button onclick="adjustScore(${index}, 10)" class="w-8 h-8 rounded-full bg-[#22c55e] text-white flex items-center justify-center hover:scale-110 transition shadow"><span class="material-symbols-outlined text-sm">add</span></button><div class="w-2"></div><button onclick="adjustScore(${index}, -10)" class="w-8 h-8 rounded-full bg-[#ef4444] text-white flex items-center justify-center hover:scale-110 transition shadow"><span class="material-symbols-outlined text-sm">remove</span></button></div>${isTurn ? '<div class="absolute -top-3 -right-3 bg-yellow-400 text-[#1e1b4b] rounded-full p-1 shadow-lg z-10"><span class="material-symbols-outlined">play_arrow</span></div>' : ''}</div>`); }); }
        function adjustScore(index, amount) { config.teams[index].score += amount; renderTeams(); saveConfig(); }
        function resetTimer() { clearInterval(timerInterval); timeLeft = config.timerDefault; isTimerPaused = false; updateTimerDisplay(); $('#timerBox').removeClass('bg-red-600 animate-pulse').addClass('bg-[#ef4444]'); timerInterval = setInterval(() => { if(!isTimerPaused) { timeLeft--; updateTimerDisplay(); if(timeLeft <= 0) { clearInterval(timerInterval); timerFinished(); } } }, 1000); }
        function toggleTimer() { isTimerPaused = !isTimerPaused; }
        function updateTimerDisplay() { const m = Math.floor(timeLeft / 60).toString().padStart(2,'0'); const s = (timeLeft % 60).toString().padStart(2,'0'); $('#mainTimerDisplay').text(`${m}:${s}`); if(timeLeft <= 5 && timeLeft > 0) $('#timerBox').addClass('bg-red-600 animate-pulse'); }
        function timerFinished() { revealQ(); $('#scoringModal').removeClass('hidden'); const list = $('#scoringTeamsList'); list.empty(); config.teams.forEach((team, idx) => { const isTurn = (config.gameStyle === 'turn' && idx === config.currentTurnIndex); const border = isTurn ? 'border-yellow-400 bg-yellow-50' : 'border-gray-200 bg-gray-50'; list.append(`<button onclick="awardPoint(${idx})" class="p-4 rounded-xl border-2 ${border} hover:bg-[#84cc16] hover:text-white hover:border-[#84cc16] transition flex flex-col items-center justify-center gap-1 group"><span class="font-bold text-lg">${team.name}</span>${isTurn ? '<span class="text-xs text-yellow-600 font-bold group-hover:text-yellow-200">الدور عليه</span>' : ''}</button>`); }); }
        function revealQ() { $('#mainAText').removeClass('hidden').addClass('animate-fade-up'); syncState($('#mainQText').text(), $('#mainAText').text(), true); }
        function awardPoint(idx) { config.teams[idx].score += 10; finishTurn(true); }
        function noWinner() { finishTurn(false); }
        function finishTurn(answeredCorrectly) { $('#scoringModal').addClass('hidden'); if(activeQIndex > -1) { config.gridState[activeQIndex] = true; if(config.gameStyle === 'turn') { config.currentTurnIndex = (config.currentTurnIndex + 1) % config.teams.length; $('#turnBadge').text(config.teams[config.currentTurnIndex]?.name); } } saveConfig(); renderTeams(); renderGridButtons(); showGrid(); }
        function saveConfig() { localStorage.setItem('streamer_config', JSON.stringify(config)); }
        function syncState(q, a, show) { $.ajax({ url: "index.php", type: "POST", data: { action: 'update_state', id: config.gameId, data: JSON.stringify({ question: q, answer: a, showAnswer: show }) } }); }

        // --- UPDATED OPEN QUESTION LOGIC ---
        function openQuestion(index) {
            if(config.gridState[index]) return; 
            
            if(config.selectionMode === 'premade') {
                const mapped = (config.gridMapping && config.gridMapping[index]) ? config.gridMapping[index] : null;
                if(mapped) {
                    currentCatKey = mapped.key;
                    currentCatLabel = mapped.label;
                    currentSubKey = mapped.subKey || 'random';
                } else {
                    currentCatKey = 'AllQeations'; currentCatLabel = 'عام'; currentSubKey = 'random';
                }
            } else {
                if(!currentCatKey) { toggleCategoryModal(); return; }
            }
            
            activeQIndex = index;
            $('#gridContainer').addClass('hidden');
            $('#gameMainView').removeClass('hidden');
            $('#mainQText').html('<div class="animate-spin w-10 h-10 border-4 border-[#1e1b4b] border-t-transparent rounded-full"></div>');
            $('#mainAText').addClass('hidden').text('');
            
            let badgeText = currentCatLabel;
            if(currentSubKey && currentSubKey !== 'random') badgeText += ` (${currentSubKey})`;
            $('#contextText').text(badgeText); 

            $('#timerBox').removeClass('bg-red-600').addClass('bg-[#ef4444]');
            
            // --- FIXED API KEY MAPPING (Consistent with your old correct code) ---
            let apiTable = currentCatKey;
            let apiKey = '';

            // Map subKey if present
            if (currentSubKey && currentSubKey !== 'random') {
                apiKey = currentSubKey;
            } else {
                // Logic based on your provided 'a.php' which defaults things to 'majal' or 'random'
                if(currentCatKey == 'MinHarfin') apiKey = 'majal';
                else if(currentCatKey == 'KalmaMochtaraka') apiKey = 'الكلمة المشتركة';
                // For BahrQ or AllQeations, if random is selected, we usually want random pick.
                // But your code suggests passing specific keys.
                // If it is 'random', we might send empty or 'random'
                else apiKey = 'random'; 
            }

            // Correction for BahrQ tables (Virtual tables handling)
            // If the key selected was 'bahrbar' (from the category list), we send that as table.
            // The PHP script now handles the mapping to 'BahrQ' and sets the arabic key correctly.
            
            $.ajax({
                url: "index.php",
                type: "POST",
                data: { searchkey: apiKey, tablename: apiTable },
                success: function(response) {
                    if(response.error) {
                         $('#mainQText').text("خطأ: " + response.error);
                         console.error(response);
                         return;
                    }
                    // Handle various legacy field names
                    const qText = response.questions || response.Question || response['السؤال'] || response.bahrklma || response.one || "سؤال";
                    const aText = response.answers || response.Answer || response['الإجابة'] || response.harbklma || response.two || "جواب";
                    
                    $('#mainQText').text(qText);
                    $('#mainAText').text(aText);
                    
                    resetTimer();
                    syncState(qText, aText, false);
                }
            });
        }
    </script>

<?php 
// ==========================================
// OTHER MODES
// ==========================================
elseif ($mode === 'million' || $mode === 'q' || $mode === 'true_false' || $mode === 'iframe'):
    // (Existing logic preserved below...)
?>
    <!-- Wrapper for compatibility with dark body -->
    <div class="bg-white min-h-screen text-gray-800">
        <?php if ($mode === 'iframe'): ?>
            <iframe src="<?php echo htmlspecialchars($url); ?>" class="iframe-container"></iframe>
        <?php elseif ($mode === 'q'): 
             // Re-implement Q logic briefly for context
             $table = $_GET['table'] ?? '';
             $uiType = 'letters';
             $apiKey = '';
             $apiTable = $table;
             if (in_array($table, ['bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'])) { $uiType = 'button'; $apiTable = $table; }
             else if ($table == 'MinHarfin') { $uiType = 'button'; $apiTable = 'MinHarfin'; $apiKey = 'majal'; }
             else if ($table == 'KalmaMochtaraka') { $uiType = 'button'; $apiTable = 'KalmaMochtaraka'; $apiKey = 'الكلمة المشتركة'; }
             else if ($table == 'AllQeations') { $uiType = 'categories'; $apiTable = 'AllQeations'; }
        ?>
            <style>
                .letter-btn { transition: 0.2s; }
                .letter-btn:hover { transform: scale(1.1); background: #3b82f6; color: white; }
                .letter-btn.selected { background: #1e3a8a; color: white; }
            </style>
            <div class="container mx-auto p-4 max-w-2xl text-center pt-20">
                <h1 class="text-3xl font-bold mb-6 text-gray-800">المسابقة</h1>
                <?php if ($uiType === 'letters'): ?>
                    <div class="grid grid-cols-6 gap-2 bg-gray-100 p-4 rounded-xl mb-6">
                        <?php foreach ($arabicChars as $char) echo "<div class='letter-btn bg-white p-2 rounded shadow cursor-pointer font-bold' onclick=\"getQ('$char')\">$char</div>"; ?>
                    </div>
                <?php elseif ($uiType === 'button'): ?>
                    <button onclick="getQ('<?php echo $apiKey; ?>')" class="bg-blue-600 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-blue-700 transition mb-6">سؤال جديد</button>
                <?php elseif ($uiType === 'categories'): ?>
                     <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-60 overflow-y-auto p-2 bg-gray-50 rounded-xl mb-6 custom-scrollbar">
                        <?php foreach ($categories as $c) echo "<div onclick=\"getQ('$c')\" class='bg-white p-2 rounded shadow cursor-pointer text-sm font-bold hover:bg-blue-50'>$c</div>"; ?>
                     </div>
                <?php endif; ?>

                <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 min-h-[200px] flex flex-col justify-center">
                    <div id="q-txt" class="text-2xl font-bold mb-4 text-gray-800">...</div>
                    <div id="a-txt" class="text-2xl font-bold text-green-600 hidden bg-green-50 p-3 rounded-lg"></div>
                </div>
            </div>
            <script>
                function getQ(k) {
                    $('.letter-btn').removeClass('selected');
                    if('<?php echo $uiType?>'==='letters') $('.letter-btn').filter((i,e)=>$(e).text()===k).addClass('selected');
                    $('#q-txt').text('Loading...'); $('#a-txt').hide();
                    $.ajax({
                        url: "index.php", type: "POST", data: { searchkey: k, tablename: '<?php echo $apiTable; ?>' },
                        success: function(d) {
                            if(d.error) $('#q-txt').text('No Data');
                            else {
                                $('#q-txt').text(d.questions || d.Question || d['السؤال'] || d.bahrklma || d.one);
                                $('#a-txt').text(d.answers || d.Answer || d['الإجابة'] || d.harbklma || d.two);
                                setTimeout(()=>$('#a-txt').slideDown(), 1000);
                            }
                        }
                    });
                }
            </script>
        <?php elseif ($mode === 'million'): ?>
             <!-- Simple Million wrapper -->
             <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-blue-900 to-blue-700 text-white p-4">
                <div id="quizDiv" class="text-2xl font-bold mb-8 text-center bg-white/10 p-6 rounded-xl w-full max-w-2xl border border-white/20">اضغط سؤال جديد</div>
                <div class="grid grid-cols-2 gap-4 w-full max-w-2xl">
                    <button id="c1" class="bg-blue-800 hover:bg-blue-600 p-4 rounded-xl font-bold border border-blue-400/30 transition"></button>
                    <button id="c2" class="bg-blue-800 hover:bg-blue-600 p-4 rounded-xl font-bold border border-blue-400/30 transition"></button>
                    <button id="c3" class="bg-blue-800 hover:bg-blue-600 p-4 rounded-xl font-bold border border-blue-400/30 transition"></button>
                    <button id="c4" class="bg-blue-800 hover:bg-blue-600 p-4 rounded-xl font-bold border border-blue-400/30 transition"></button>
                </div>
                <button onclick="newMQuiz()" class="mt-8 bg-yellow-500 hover:bg-yellow-600 text-black px-8 py-2 rounded-full font-bold">بدء / جديد</button>
             </div>
             <script>
                 const mRows = [<?php foreach($million_rows as $r) echo JSON_encode($r).","; ?>];
                 let currM = {};
                 function newMQuiz() {
                     if(!mRows.length) return;
                     currM = mRows[Math.floor(Math.random()*mRows.length)];
                     $('#quizDiv').text(currM.Question);
                     let ans = [currM.Correct, currM.Wrong1, currM.Wrong2, currM.Wrong3].sort(()=>Math.random()-0.5);
                     for(let i=0;i<4;i++) {
                         $(`#c${i+1}`).text(ans[i]).removeClass('bg-green-500 bg-red-500').prop('disabled',false).off('click').click(function(){
                             if($(this).text()===currM.Correct) $(this).addClass('bg-green-500');
                             else $(this).addClass('bg-red-500');
                         });
                     }
                 }
             </script>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>