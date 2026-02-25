// Data Definitions
const gamesDef = {
    'AllQeations': { icon: 'quiz', label: 'جميع الأسئلة', input: 'category' },
    'alphabetQuiz': { icon: 'sort_by_alpha', label: 'الأبجدية', input: 'letter' },
    'QuikQuations': { icon: 'bolt', label: 'أسئلة سريعة', input: 'letter' },
    'bahrharb': { icon: 'swords', label: 'بحر حرب', input: 'none' },
    'KalmaMochtaraka': { icon: 'link', label: 'الكلمة المشتركة', input: 'none' },
    'MinHarfin': { icon: 'short_text', label: 'من حرفين', input: 'none' },
    'bahrbar': { icon: 'waves', label: 'بحر بر', input: 'none' },
    'bahrsahar': { icon: 'auto_awesome', label: 'بحر سحر', input: 'none' },
    'imtidad': { icon: 'multiple_stop', label: 'امتداد', input: 'none' },
    'Moradfat': { icon: 'menu_book', label: 'مرادفات', input: 'letter' },
    'Motlazemat': { icon: 'join', label: 'متلازمات', input: 'letter' },
    'As2ilatHurof': { icon: 'abc', label: 'أسئلة حروف', input: 'letter' },
    'moojam': { icon: 'library_books', label: 'معجم', input: 'letter' }
};

const arabicChars = ['أ','ب','ت','ث','ج','ح','خ','د','ذ','ر','ز','س','ش','ص','ض','ط','ظ','ع','غ','ف','ق','ك','ل','م','ن','ه','و','ي'];
const categories = ['اختراعات واكتشافات', 'أساطير', 'إسلاميات', 'أصوات', 'إعلام وصحافة', 'أكمل الآية', 'الأوسكار', 'ألغاز', 'ألقاب الحكام', 'ألقاب الشعراء', 'ألقاب وكنى', 'أمثال', 'أوائل وأواخر', 'تاريخ', 'ترجمة', 'تقنية', 'ثنائيات', 'جغرافيا', 'جوائز نوبل', 'جوائز', 'ديانات', 'رياضة', 'سياسة', 'طب', 'عواصم', 'فلسفة واجتماع', 'فلك', 'فنون', 'فوبيا', 'قادة ومعارك', 'قرآن', 'كتب ومؤلفون', 'لغات وعملات', 'لغة وأدب', 'مشاهير', 'مصطلحات واختصارات', 'معالم وآثار', 'معلومات عامة', 'من القائل', 'نبات وحيوان', 'وفيات الأعلام'];

const soloGames = [
    { title: 'مليون سؤال', mode: 'million', desc: 'اختبر ثقافتك العامة', bg: 'from-amber-500/20 to-orange-600/20', icon: 'school', color: 'text-amber-400' },
    { title: 'الأبجدية', mode: 'q', table: 'alphabetQuiz', desc: 'أسئلة حسب الحروف', bg: 'from-blue-500/20 to-cyan-500/20', icon: 'sort_by_alpha', color: 'text-cyan-400' },
    { title: 'أسئلة سريعة', mode: 'q', table: 'QuikQuations', desc: 'تحدي السرعة', bg: 'from-emerald-500/20 to-teal-600/20', icon: 'bolt', color: 'text-emerald-400' },
    { title: 'صح أم خطأ', mode: 'true_false', desc: 'معلومات سريعة', bg: 'from-red-600/20 to-red-800/20', icon: 'check_circle', color: 'text-red-400' },
    { title: 'بحر حرب', mode: 'q', table: 'bahrharb', desc: 'تحدي استراتيجي', bg: 'from-red-500/20 to-rose-600/20', icon: 'swords', color: 'text-rose-400' },
    { title: 'الكلمة المشتركة', mode: 'q', table: 'KalmaMochtaraka', desc: 'اوجد الرابط', bg: 'from-pink-500/20 to-rose-500/20', icon: 'link', color: 'text-pink-400' },
    { title: 'من حرفين', mode: 'q', table: 'MinHarfin', desc: 'لغوية بسيطة', bg: 'from-violet-600/20 to-indigo-600/20', icon: 'short_text', color: 'text-indigo-400' },
    { title: 'بحر بر', mode: 'q', table: 'bahrbar', desc: 'تنوع معرفي', bg: 'from-sky-500/20 to-blue-600/20', icon: 'waves', color: 'text-sky-400' },
    { title: 'بحر سحر', mode: 'q', table: 'bahrsahar', desc: 'ألغاز شيقة', bg: 'from-purple-500/20 to-violet-600/20', icon: 'auto_awesome', color: 'text-purple-400' },
    { title: 'امتداد', mode: 'q', table: 'imtidad', desc: 'تواصل الأفكار', bg: 'from-yellow-500/20 to-amber-500/20', icon: 'multiple_stop', color: 'text-yellow-400' },
    { title: 'مرادفات', mode: 'q', table: 'Moradfat', desc: 'قوة اللغة', bg: 'from-red-500/20 to-orange-500/20', icon: 'menu_book', color: 'text-orange-400' },
    { title: 'متلازمات', mode: 'q', table: 'Motlazemat', desc: 'ثنائيات شهيرة', bg: 'from-blue-500/20 to-indigo-500/20', icon: 'join', color: 'text-blue-400' },
    { title: 'أسئلة حروف', mode: 'q', table: 'As2ilatHurof', desc: 'تحدي الحروف', bg: 'from-indigo-600/20 to-purple-700/20', icon: 'abc', color: 'text-indigo-400' },
    { title: 'معجم', mode: 'q', table: 'moojam', desc: 'كنز المفردات', bg: 'from-gray-600/20 to-gray-800/20', icon: 'library_books', color: 'text-gray-400' },
    { title: 'جميع الأسئلة', mode: 'q', table: 'AllQeations', desc: 'بنك المعلومات', bg: 'from-fuchsia-700/20 to-purple-800/20', icon: 'quiz', color: 'text-fuchsia-400' },
];

const tools = [
    { title: 'موسوعة', mode: 'iframe', url: 'Wiki/', icon: 'import_contacts' },
    { title: 'الباحث الذهبي', mode: 'iframe', url: 'Wiki/WikiSearch.php', icon: 'search' },
    { title: 'قل-بس لا-تقول', mode: 'iframe', url: 'gol/', icon: 'record_voice_over' },
    { title: 'بحر صور', mode: 'iframe', url: 'BahrSwar/', icon: 'image' },
    { title: 'التحدي', mode: 'iframe', url: 'T7/index.php', icon: 'target' },
    { title: 'كلمة وصورة', mode: 'iframe', url: 'klma-w-sora/index.html', icon: 'photo_camera' },
    { title: 'كرة القدم', mode: 'iframe', url: 'koora/index.html', icon: 'sports_soccer' },
];

// Global State
let config = {};
let currentCatKey = '';
let currentCatLabel = '';
let currentSubKey = '';
let activeQIndex = -1;
let timerInterval = null;
let timeLeft = 0;
let isTimerPaused = false;
let viewerUrl = '';
let bulkPool = [];
let currentBulkKey = '';
let currentBulkLabel = '';

// --- INITIALIZATION & ROUTING ---
$(document).ready(function() {
    initSubModals();
    initDashboard();
    
    const params = new URLSearchParams(window.location.search);
    const mode = params.get('mode') || 'dashboard';
    
    // Hide all views first
    $('[id^=view-]').addClass('hidden');
    $('#nav-home-wrapper').addClass('hidden');

    if (mode === 'dashboard') {
        $('#view-dashboard').removeClass('hidden');
    } else {
        $('#nav-home-wrapper').removeClass('hidden'); // Show Home btn on internal pages
        
        if (mode === 'streamer_setup') {
            $('#view-streamer-setup').removeClass('hidden');
            renderBulkCategories();
        } else if (mode === 'streamer_game') {
            $('#view-streamer-game').removeClass('hidden');
            initStreamerGame();
        } else if (mode === 'million') {
            $('#view-million').removeClass('hidden');
            newMillionQuiz();
        } else if (mode === 'q') {
            $('#view-solo-game').removeClass('hidden');
            initSoloQ(params.get('table'));
        } else if (mode === 'true_false') {
             // Basic placeholder implementation for True/False
             alert('True/False mode is a placeholder in this demo.');
             window.location.href = 'index.html';
        } else if (mode === 'iframe') {
            $('#view-iframe').removeClass('hidden').attr('src', params.get('url'));
        }
    }
});

// --- DASHBOARD RENDERING ---
function initDashboard() {
    const soloGrid = $('#dashboard-solo-grid');
    soloGames.forEach(item => {
        let link = `?mode=${item.mode}`;
        if (item.table) link += `&table=${item.table}`;
        soloGrid.append(`
            <a href="index.html${link}" class="glass-card rounded-2xl p-5 flex flex-col items-center text-center group relative overflow-hidden scale-in slide-in-up transition-all">
                <div class="absolute inset-0 bg-gradient-to-br ${item.bg} opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative z-10">
                    <div class="w-14 h-14 rounded-full bg-gray-800/50 flex items-center justify-center mb-3 mx-auto border border-white/5 group-hover:border-white/20 transition-all group-hover:scale-110 group-hover:rotate-12">
                        <span class="material-symbols-outlined text-3xl ${item.color}">${item.icon}</span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-100 mb-1 group-hover:text-white transition">${item.title}</h4>
                    <p class="text-xs text-gray-500 group-hover:text-gray-300 transition">${item.desc}</p>
                </div>
                <div class="absolute inset-0 rounded-2xl overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-purple-400 to-transparent opacity-0 group-hover:opacity-100 transition-all"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent opacity-0 group-hover:opacity-100 transition-all delay-200"></div>
                </div>
            </a>
        `);
    });

    const toolsGrid = $('#dashboard-tools-grid');
    tools.forEach(item => {
        let link = `?mode=${item.mode}&url=${encodeURIComponent(item.url)}`;
        toolsGrid.append(`
            <a href="index.html${link}" class="bg-gray-800/40 hover:bg-gray-800/80 border border-white/5 hover:border-blue-500/30 rounded-xl p-4 flex items-center gap-3 transition group scale-in slide-in-up">
                <span class="material-symbols-outlined text-gray-400 group-hover:text-blue-400 transition-transform group-hover:scale-125 group-hover:rotate-12">${item.icon}</span>
                <span class="font-semibold text-gray-300 group-hover:text-white text-sm transition">${item.title}</span>
                <div class="absolute inset-0 rounded-xl overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent opacity-0 group-hover:opacity-100 transition-all"></div>
                    <div class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-purple-400 to-transparent opacity-0 group-hover:opacity-100 transition-all delay-300"></div>
                </div>
            </a>
        `);
    });
}

// --- SETUP / BULK MODAL ---
function addTeamField() {
    const count = document.querySelectorAll('.gaming-input').length + 1;
    const div = document.createElement('div');
    div.className = 'relative group animate-pop';
    div.innerHTML = `<span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 material-symbols-outlined">badge</span><input type="text" placeholder="اسم الفريق ${count}" class="gaming-input w-full py-4 pr-12 pl-4 rounded-xl text-white outline-none font-semibold placeholder-gray-600">`;
    document.getElementById('teamsList').appendChild(div);
    document.getElementById('teamsList').scrollTop = document.getElementById('teamsList').scrollHeight;
}

function toggleGridConfig(show) {
    if(show) $('#gridConfigBtnArea').removeClass('hidden');
    else $('#gridConfigBtnArea').addClass('hidden');
}

function openBulkSetupModal() { 
    $('#bulkSetupModal').removeClass('hidden'); 
    renderBulkPool(); 
}

function renderBulkCategories() {
    const list = $('#bulkCategoriesList');
    list.empty();
    Object.keys(gamesDef).forEach(key => {
        const data = gamesDef[key];
        list.append(`
            <div class="p-3 rounded-xl bg-gray-700 hover:bg-gray-600 flex justify-between items-center cursor-pointer group" onclick="prepareBulkSub('${key}', '${data.label}', '${data.input}')">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-emerald-400">${data.icon}</span>
                    <span class="font-bold text-gray-200">${data.label}</span>
                </div>
                <span class="material-symbols-outlined text-gray-500 group-hover:text-white">chevron_left</span>
            </div>
        `);
    });
}

function prepareBulkSub(key, label, inputType) {
    currentBulkKey = key;
    currentBulkLabel = label;
    $('#bulkSubTitle').text(label);
    $('#bulkSubArea').removeClass('hidden');
    
    const container = $('#bulkSubOptions');
    container.empty();

    if (inputType === 'none') {
        addToBulkPool(key, label, 'random');
        $('#bulkSubArea').addClass('hidden');
    } else if (inputType === 'letter') {
        arabicChars.forEach(char => {
            container.append(`<button onclick="addToBulkPool('${key}', '${label}', '${char}')" class="bg-gray-700 hover:bg-emerald-600 text-white p-2 rounded text-sm font-bold transition">${char}</button>`);
        });
    } else if (inputType === 'category') {
        categories.forEach(cat => {
             container.append(`<button onclick="addToBulkPool('${key}', '${label}', '${cat}')" class="bg-gray-700 hover:bg-emerald-600 text-white p-2 rounded text-[10px] font-bold transition truncate">${cat}</button>`);
        });
    }
}

function addToBulkPool(key, label, subKey) {
    bulkPool.push({ key, label, subKey });
    renderBulkPool();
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
    if (selectionMode === 'premade') {
        if (bulkPool.length === 0) return alert('الرجاء اختيار مجالات المسابقة أولاً!');
        let shuffledPool = [...bulkPool].sort(() => Math.random() - 0.5);
        for (let i = 1; i <= qCount; i++) {
            const item = shuffledPool[(i - 1) % shuffledPool.length];
            finalGridMapping[i] = item;
        }
    }

    const newConfig = { gameId: gameId, teams: teams, viewMode: 'dual', gameStyle: gameStyle, selectionMode: selectionMode, gridMapping: finalGridMapping, qCount: qCount, timerDefault: timerDefault, currentTurnIndex: 0, rouletteDone: false, gridState: {} };
    localStorage.setItem('streamer_config', JSON.stringify(newConfig));
    window.location.href = 'index.html?mode=streamer_game';
}

// --- STREAMER GAME LOGIC ---
function initStreamerGame() {
    config = JSON.parse(localStorage.getItem('streamer_config') || '{}');
    if(!config.teams) { window.location.href = 'index.html?mode=streamer_setup'; return; }
    
    if(config.selectionMode === 'premade') { $('#manualCatBtnDesktop').addClass('hidden'); $('#manualCatBtnMobile').addClass('hidden'); $('#premadeIndicator').removeClass('hidden'); }
    
    renderTeams(); 
    renderGridButtons();
    
    if(!config.rouletteDone) { $('#rouletteOverlay').removeClass('hidden').css('display', 'flex'); } 
    else { $('#turnBadge').text(config.teams[config.currentTurnIndex]?.name || '---'); }
    
    const firstKey = Object.keys(gamesDef)[0];
    const firstLabel = gamesDef[firstKey].label;
    currentCatKey = firstKey; currentCatLabel = firstLabel; $('#currentCatLabelDisplay').text(currentCatLabel);
    
    const baseURL = window.location.href.substring(0, window.location.href.lastIndexOf('/'));
    viewerUrl = `${baseURL}/viewer.php?id=${config.gameId || 'default'}`;

    // Fill Modal Content
    const catGrid = $('#categoryModalGrid');
    catGrid.empty();
    Object.keys(gamesDef).forEach(key => {
        const data = gamesDef[key];
        catGrid.append(`
            <button onclick="selectCategory('${key}', '${data.label}', '${data.input}', this)" class="cat-btn-modal p-4 rounded-xl bg-gray-50 text-[#1e1b4b] font-bold hover:bg-[#84cc16] hover:text-white border-2 border-transparent hover:border-[#1e1b4b] transition text-center flex flex-col items-center gap-2 shadow-sm group"><span class="material-symbols-outlined text-3xl group-hover:scale-110 transition">${data.icon}</span>${data.label}</button>
        `);
    });
}

function initSubModals() {
    const lC = $('#subModalLetters');
    arabicChars.forEach(char => lC.append(`<button onclick="confirmSubCategory('${char}')" class="aspect-square rounded-lg bg-gray-100 hover:bg-[#84cc16] hover:text-white font-bold border border-gray-200 transition">${char}</button>`));
    const cC = $('#subModalCategories');
    categories.forEach(cat => cC.append(`<button style="background-color: rgb(0 1 2);" onclick="confirmSubCategory('${cat}')" class="p-3 rounded-lg bg-gray-100 hover:bg-[#84cc16] hover:text-white font-bold border border-gray-200 transition">${cat}</button>`));
}

function openViewerModal() { $('#viewerLinkModal').removeClass('hidden'); $('#viewerUrlInput').val(viewerUrl); $('#qrCodeContainer').addClass('hidden').removeClass('flex'); $('#showQrBtn').removeClass('hidden'); $('#qrcode').empty(); }
function togglePrivacyCurtain() { $('#privacyCurtain').toggleClass('hidden'); }
function showQRCode() { $('#showQrBtn').addClass('hidden'); $('#qrCodeContainer').removeClass('hidden').addClass('flex'); new QRCode(document.getElementById("qrcode"), { text: viewerUrl, width: 128, height: 128 }); }
function copyLink() { const input = document.getElementById('viewerUrlInput'); input.select(); input.setSelectionRange(0, 99999); navigator.clipboard.writeText(input.value); const btn = $('#copyBtn'); const originalHtml = btn.html(); btn.html('<span class="material-symbols-outlined text-sm">check</span> تم النسخ').removeClass('bg-blue-600').addClass('bg-green-600'); setTimeout(() => { btn.html(originalHtml).removeClass('bg-green-600').addClass('bg-blue-600'); }, 2000); }
function spinRoulette() { $('#spinBtn').addClass('hidden'); const teams = config.teams; let iterations = 0; const spinner = $('#rouletteSpinner'); const interval = setInterval(() => { const randomTeam = teams[Math.floor(Math.random() * teams.length)]; spinner.text(randomTeam.name); iterations++; if(iterations > 20) { clearInterval(interval); const winnerIndex = Math.floor(Math.random() * teams.length); config.currentTurnIndex = winnerIndex; config.rouletteDone = true; saveConfig(); spinner.text(teams[winnerIndex].name).addClass('text-[#84cc16] scale-125 transition'); $('#startBtn').removeClass('hidden'); } }, 100); }
function closeRoulette() { $('#rouletteOverlay').hide().addClass('hidden'); renderTeams(); $('#turnBadge').text(config.teams[config.currentTurnIndex]?.name); $('#gameMainView').addClass('hidden'); $('#gridContainer').removeClass('hidden'); renderGridButtons(); }
function toggleCategoryModal() { $('#categoryModal').toggleClass('hidden'); }

function selectCategory(key, label, inputType, btn) { 
    currentCatKey = key; currentCatLabel = label; 
    $('.cat-btn-modal').removeClass('bg-[#84cc16] text-white border-[#1e1b4b]').addClass('bg-gray-50 text-[#1e1b4b]'); 
    $(btn).removeClass('bg-gray-50 text-[#1e1b4b]').addClass('bg-[#84cc16] text-white border-[#1e1b4b]'); 
    if(inputType === 'letter' || inputType === 'category') { 
        $('#categoryModal').addClass('hidden'); $('#subCategoryModal').removeClass('hidden'); 
        if(inputType === 'category') { $('#subModalLetters').addClass('hidden'); $('#subModalCategories').removeClass('hidden').addClass('grid'); } 
        else { $('#subModalCategories').addClass('hidden').removeClass('grid'); $('#subModalLetters').removeClass('hidden'); } 
    } else { confirmSubCategory(''); } 
}

function confirmSubCategory(subKey) { 
    currentSubKey = subKey; $('#categoryModal').addClass('hidden'); $('#subCategoryModal').addClass('hidden'); 
    let display = currentCatLabel; if(currentSubKey && currentSubKey !== 'random') display += ` (${currentSubKey})`; 
    $('#currentCatLabelDisplay').text(display); 
}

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
function syncState(q, a, show) { $.ajax({ url: "api.php", type: "POST", data: { action: 'update_state', id: config.gameId, data: JSON.stringify({ question: q, answer: a, showAnswer: show }) } }); }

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
    
    let apiTable = currentCatKey;
    let apiKey = '';

    if (currentSubKey && currentSubKey !== 'random') {
        apiKey = currentSubKey;
    } else {
        if(currentCatKey == 'MinHarfin') apiKey = 'majal';
        else if(currentCatKey == 'KalmaMochtaraka') apiKey = 'الكلمة المشتركة';
        else apiKey = 'random'; 
    }

    $.ajax({
        url: "api.php",
        type: "POST",
        data: { searchkey: apiKey, tablename: apiTable },
        success: function(response) {
            if(response.error) {
                 $('#mainQText').text("خطأ: " + response.error);
                 return;
            }
            const qText = response.questions || response.Question || response['السؤال'] || response.bahrklma || response.one || "سؤال";
            const aText = response.answers || response.Answer || response['الإجابة'] || response.harbklma || response.two || "جواب";
            
            $('#mainQText').text(qText);
            $('#mainAText').text(aText);
            
            resetTimer();
            syncState(qText, aText, false);
        }
    });
}

// --- SOLO Q MODE ---
function initSoloQ(table) {
    let uiType = 'letters';
    let apiKey = '';
    let apiTable = table;
    
    // Logic from old PHP
    if (['bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'].includes(table)) { uiType = 'button'; apiTable = table; }
    else if (table == 'MinHarfin') { uiType = 'button'; apiTable = 'MinHarfin'; apiKey = 'majal'; }
    else if (table == 'KalmaMochtaraka') { uiType = 'button'; apiTable = 'KalmaMochtaraka'; apiKey = 'الكلمة المشتركة'; }
    else if (table == 'AllQeations') { uiType = 'categories'; apiTable = 'AllQeations'; }

    const container = $('#solo-controls');
    container.empty();

    if (uiType === 'letters') {
        let grid = $('<div class="grid grid-cols-6 gap-2 bg-gray-100 p-4 rounded-xl mb-6"></div>');
        arabicChars.forEach(char => {
            grid.append(`<div class="letter-btn bg-white p-2 rounded shadow cursor-pointer font-bold transition hover:scale-110 hover:bg-blue-600 hover:text-white" onclick="getSoloQ('${char}', '${apiTable}')">${char}</div>`);
        });
        container.append(grid);
    } else if (uiType === 'button') {
        container.append(`<button onclick="getSoloQ('${apiKey}', '${apiTable}')" class="bg-blue-600 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-blue-700 transition mb-6">سؤال جديد</button>`);
    } else if (uiType === 'categories') {
        let grid = $('<div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-60 overflow-y-auto p-2 bg-gray-50 rounded-xl mb-6 custom-scrollbar"></div>');
        categories.forEach(c => {
            grid.append(`<div onclick="getSoloQ('${c}', '${apiTable}')" class="bg-white p-2 rounded shadow cursor-pointer text-sm font-bold hover:bg-blue-50">${c}</div>`);
        });
        container.append(grid);
    }
}

function getSoloQ(key, table) {
    $('.letter-btn').removeClass('bg-blue-800 text-white selected');
    // Highlight if letter
    $('.letter-btn').filter((i,e)=>$(e).text()===key).addClass('bg-blue-800 text-white selected');

    $('#q-txt').text('Loading...'); $('#a-txt').hide();
    
    $.ajax({
        url: "api.php", type: "POST", data: { searchkey: key, tablename: table },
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

// --- MILLION MODE ---
let millionRows = [];
let currM = {};

function newMillionQuiz() {
    // If empty, fetch
    if(millionRows.length === 0) {
        $('#million-quiz-text').text("جاري تحميل قاعدة البيانات...");
        $.ajax({
            url: "api.php?action=get_million",
            success: function(data) {
                millionRows = (typeof data === 'string') ? JSON.parse(data) : data;
                runMillionRound();
            }
        });
    } else {
        runMillionRound();
    }
}

function runMillionRound() {
     if(!millionRows.length) return;
     currM = millionRows[Math.floor(Math.random()*millionRows.length)];
     $('#million-quiz-text').text(currM.Question);
     let ans = [currM.Correct, currM.Wrong1, currM.Wrong2, currM.Wrong3].sort(()=>Math.random()-0.5);
     for(let i=0;i<4;i++) {
         $(`#mc${i+1}`).text(ans[i]).removeClass('bg-green-500 bg-red-500').prop('disabled',false).off('click').click(function(){
             if($(this).text()===currM.Correct) $(this).addClass('bg-green-500');
             else $(this).addClass('bg-red-500');
         });
     }
}
