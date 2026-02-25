<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شاشة العرض - جواهر المعرفة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-950">
    
    <div class="h-screen flex flex-col items-center justify-center p-8 text-center bg-[url('https://grainy-gradients.vercel.app/noise.svg')] bg-repeat overflow-hidden relative">
        <!-- Decoration -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
             <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl animate-pulse"></div>
             <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <div class="relative z-10 max-w-7xl w-full flex flex-col items-center gap-16">
            <!-- Question -->
            <div class="w-full">
                <div class="inline-block px-6 py-2 rounded-full border border-purple-500/30 bg-purple-500/10 text-purple-300 font-bold mb-6 tracking-wider uppercase backdrop-blur-sm shadow-[0_0_15px_rgba(168,85,247,0.3)]">السؤال</div>
                <div id="view-q" class="text-5xl md:text-7xl font-black text-white leading-tight drop-shadow-2xl transition-all duration-500">
                    جاري الاتصال بالبث...
                </div>
            </div>
            
            <!-- Answer -->
            <div id="view-ans-container" class="w-full opacity-0 transform translate-y-8 transition-all duration-700 ease-out">
                <div class="inline-block px-6 py-2 rounded-full border border-green-500/30 bg-green-500/10 text-green-300 font-bold mb-8 tracking-wider uppercase backdrop-blur-sm shadow-[0_0_15px_rgba(34,197,94,0.3)]">الإجابة</div>
                <div class="relative group">
                    <div class="absolute -inset-2 bg-gradient-to-r from-green-400 to-emerald-600 rounded-3xl blur opacity-20 group-hover:opacity-40 transition"></div>
                    <div id="view-a" class="relative text-6xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-br from-green-300 to-emerald-500 bg-gray-900/80 p-12 rounded-3xl border border-white/10 shadow-2xl">
                        ...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Get Game ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const gameId = urlParams.get('id') || 'default';
        let lastState = '';

        function pollState() {
            // Poll api.php with the specific Game ID
            $.ajax({
                url: `api.php?action=get_state&id=${gameId}`,
                success: function(data) {
                    let state = {};
                    try {
                        state = (typeof data === 'string') ? JSON.parse(data) : data;
                    } catch(e) {
                        console.error("Parse error", e);
                        return;
                    }

                    if(JSON.stringify(state) !== lastState) {
                        $('#view-q').text(state.question);
                        $('#view-a').text(state.answer);
                        
                        // Always show answer if it exists (Secret Host View behavior)
                        if(state.answer && state.answer.trim() !== "") {
                            $('#view-ans-container').removeClass('opacity-0 translate-y-8').addClass('opacity-100 translate-y-0');
                        } else {
                            $('#view-ans-container').addClass('opacity-0 translate-y-8').removeClass('opacity-100 translate-y-0');
                        }
                        lastState = JSON.stringify(state);
                    }
                },
                error: function() {
                    console.log("Connection lost...");
                }
            });
        }
        
        // Poll every 800ms
        setInterval(pollState, 800);
    </script>
</body>
</html>