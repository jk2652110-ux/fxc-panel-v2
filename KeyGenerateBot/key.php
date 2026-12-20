<?php
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', 'bot_errors.log');

// ==========================================
// 1. CONFIGURATION & SETUP
// ==========================================
$botToken = getenv("TELEGRAM_KEY_BOT_TOKEN") ?: ($_SERVER["TELEGRAM_KEY_BOT_TOKEN"] ?? "");
if ($botToken === "") { http_response_code(500); die("TELEGRAM_KEY_BOT_TOKEN is not configured."); }
$apiUrl = "https://api.telegram.org/bot" . $botToken;
$defaultGame = "PUBG";
$botUsername = "FxCvANDROIDbot"; // Replace with your actual bot username

// --- MULTI API SYSTEM (DIRECT ARRAY) ---
$defaultApiKeys = array_values(array_filter(array_map("trim", explode(",", (string) (getenv("GROQ_API_KEYS") ?: ($_SERVER["GROQ_API_KEYS"] ?? ""))))));

// JSON file creation section commented out as requested so it only uses the direct array
/*
if (!file_exists('groq_keys.json')) {
    file_put_contents('groq_keys.json', json_encode($defaultApiKeys, JSON_PRETTY_PRINT));
}
*/

// --- NEW FEATURE: OWNER CHAT IDS ---
$ownerChatIds = ['8711137718', '1969067694', '5914158913']; // Papa ID added to Admin List automatically

// --- NEW FEATURE: AUTO-CREATE Gmessages.json ---
if (!file_exists('Gmessages.json')) {
    $defaultJsonMsgs = [
        "Aapke liye ek special offer hai, jaldi check karein!",
        "Bot mein naye features add hue hain, /start karke dekhein.",
        "FxC ANDROID use karne ke liye dhanyawad, bane rahiye hamare sath!"
    ];
    file_put_contents('Gmessages.json', json_encode($defaultJsonMsgs, JSON_PRETTY_PRINT));
}

// --- NEW FEATURE: AUTO-CREATE reply.json (Anti-Abuse) ---
if (!file_exists('reply.json')) {
$defaultReplyMsgs = [
    "bhaag ja madarchod",
    "muh sambhal ke",
    "shanti se message kar",
    "land lega mera kya tum ",
    "teri ma ki chut madarchod ",
    "chala ja nahi to teri ma chod dunga ",
    "abe gaand si shakal ke chal bhosdike ",
    "izzat se baat kar nahi to teri gaand maar lunga lode ",
    "bhaag bhosdike ",
    "mai teri gaand maar lunga land ke baal ",
    "friendly raho, fight club nahi hai ye",
    "message theek se karo, warna response nahi milega",
    "bhai line cross mat karo",
    "thoda decent rehna bhi zaroori hota hai",
    "zyada garam mat ho bhai 😭",
    "tone halka rakho, kaam jaldi hoga",
    "system ko gussa dilane ki koshish mat karo 😂",
    "bhai respect doge to respect milega",
    "seedha bolo kya kaam hai",
    "ye chat help ke liye hai, lafde ke liye nahi",
    "chal bhosdike",
    "aaja mera land chus le ",
    "chal apne baap ko bhej de ",
    "warning mil rahi hai bhai, chill karo",
    "bhai rule break mode band karo",
    "teri gaand maar kutto ko de dunga lode ke baal ",
    "hat madarchod ",
    "abhi tera bhaang bhosda kar dunga samjha ",
    "chodumal bhaag bhosdike ",
    "tu chala ja randi ",
    "teri gaand maar lunga lode ",
    "bhaag ja randi ke ",
    "apne sperm ka milk shake bana ke du kya madarchod",
    "teri bhen ki chut",
    "land chusega kya mera "
];
    file_put_contents('reply.json', json_encode($defaultReplyMsgs, JSON_PRETTY_PRINT));
}

// Database Connection
$host = "localhost";
$user = "parallax_onecorepanel";
$pass = "parallax_onecorepanel";
$dbname = "parallax_onecorepanel";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database Connection failed.");
}

// --- AUTO-CREATE & PATCH TRACKING TABLES ---
$conn->query("CREATE TABLE IF NOT EXISTS referrals_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    referrer_id INT NOT NULL,
    referred_user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS key_generation_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(100) NOT NULL,
    key_type VARCHAR(50) NOT NULL,
    generated_key VARCHAR(100) NOT NULL,
    duration INT NOT NULL,
    cost INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Create AI Conversation Memory Table
$conn->query("CREATE TABLE IF NOT EXISTS ai_chat_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role VARCHAR(20) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$checkReferredBy = $conn->query("SHOW COLUMNS FROM user_bot_stats LIKE 'referred_by'");
if ($checkReferredBy && $checkReferredBy->num_rows == 0) {
    $conn->query("ALTER TABLE user_bot_stats ADD COLUMN referred_by INT DEFAULT NULL");
}

$checkAdminId = $conn->query("SHOW COLUMNS FROM keys_code LIKE 'admin_id'");
if ($checkAdminId && $checkAdminId->num_rows == 0) {
    $conn->query("ALTER TABLE keys_code ADD COLUMN admin_id INT DEFAULT NULL");
}

$checkLang = $conn->query("SHOW COLUMNS FROM users LIKE 'language'");
if ($checkLang && $checkLang->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN language VARCHAR(10) DEFAULT 'en'");
}

$checkTargeted = $conn->query("SHOW COLUMNS FROM users LIKE 'is_targeted'");
if ($checkTargeted && $checkTargeted->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN is_targeted INT DEFAULT 0");
}

// Fetch Dynamic Prices
$prices = [24 => 150, 72 => 350, 168 => 600, 720 => 1200];
try {
    $priceQuery = $conn->query("SELECT duration, price FROM price_config WHERE is_active = 1");
    if ($priceQuery && $priceQuery->num_rows > 0) {
        $prices = [];
        while ($row = $priceQuery->fetch_assoc()) {
            $prices[(int)$row['duration']] = (int)$row['price'];
        }
    }
} catch (mysqli_sql_exception $e) {}

// Load Settings
$settings = [];
try {
    $settingsQuery = $conn->query("SELECT key_name, value FROM bot_settings");
    while ($row = $settingsQuery->fetch_assoc()) {
        $settings[$row['key_name']] = $row['value'];
    }
} catch (mysqli_sql_exception $e) {
    $settings = ['access_mode' => 'ON', 'channel_mandatory' => 'NO', 'channel_id' => '@PRIVATESRCWALA'];
}

// ==========================================
// 2. MULTI-LANGUAGE DICTIONARY (i18n)
// ==========================================
$i18n = [
    'en' => [
        'welcome' => "👋 <b>Welcome back, {name}!</b>\n\n<b>🤝 Your Referral Link:</b>\n<code>{link}</code>\n\n👇 <b>Select an option below:</b>",
        'btn_info' => '👤 My Info',
        'btn_gen' => '💳 GENERATE KEY',
        'btn_free' => '🎁 FREE KEY',
        'btn_ref' => '💎 1 REFERRAL = 1 DAY KEY',
        'btn_lang' => '🌐 Change Language',
        'btn_back' => '🔙 Back',
        'info_txt' => "👤 <b>User Information</b>\n\n🔹 <b>Username:</b> {name}\n🔹 <b>Chat ID:</b> <code>{chatid}</code>\n🔹 <b>Balance:</b> ₹{bal}\n🔹 <b>Referrals:</b> {refs} (Credits: {creds})\n",
        'step1' => "💳 <b>Step 1: Select Duration</b>\nChoose the validity period for your key:",
        'step2' => "📱 <b>Step 2: Select Devices</b>\n\nHow many devices do you want to authorize for <b>{dur} Hours</b>?",
        'step3' => "⚠️ <b>Confirmation Required</b>\n\n⏱ <b>Duration:</b> {dur} Hours\n📱 <b>Devices:</b> {dev}\n💰 <b>Total Cost:</b> ₹{cost}\n💳 <b>Current Balance:</b> ₹{bal}\n\n<i>Do you want to proceed?</i>",
        'btn_confirm' => '✅ Confirm Purchase',
        'btn_cancel' => '❌ Cancel',
        'no_bal' => "❌ Insufficient Balance! You need ₹{cost}.",
        'cancel_msg' => "❌ <b>Purchase Cancelled.</b>\nYour balance was not deducted.",
        'success_gen' => "✅ <b>Key Successfully Generated!</b>\n\n🎮 <b>Game:</b> {game}\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> {dur} Hours\n📱 <b>Devices:</b> {dev}\n💰 <b>Cost:</b> ₹{cost}\n💳 <b>Remaining Balance:</b> ₹{bal}",
        'cooldown' => "⏳ <b>Free Key Used</b>\n AAPNE PAHLE HI KEY NIKAAL CHUKE HAI  \n\nAapke paas koi refferal credits nahi hai   Kisi ko refferal link bhej sakte ho jitne log aapke refferel se bot Start karenge aapko utna credit milega usse aapk 1 refferel k 1 Day Key nikaal sakte ho\n\n \nNext free key available in:\n<b>{rem}</b>",
        'free_success' => "🎁 <b>Free Key Generated!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>Next free key in 7 days.</i>",
        'ref_claim' => "🤝 <b>Referral Reward Claimed!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>1 Credit deducted.</i>",
        'locked' => "❌ <b>Bot is currently locked!</b>\nOnly Admins and Owners can access right now.",
        'banned' => "❌ <b>Account Banned!</b>\nYour account has been blocked.",
        'first_key' => "🎉 <b>Welcome to the bot!</b>\n\n🎁 <b>Here is your First-Time Free Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours | 📱 1 Device\n\n<i>Your next free key will be available in 7 days.</i>",
        'btn_my_keys' => '🔑 My Keys',
        'my_keys_title' => "🔑 <b>Your Active Keys:</b>\n\nSelect a key below to manage or delete it:",
        'no_keys_found' => '❌ You do not have any active generated keys.',
        'key_details' => "🔑 <b>Key Details:</b>\n\n🔹 <b>Key:</b> <code>{key}</code>\n🔹 <b>Game:</b> {game}\n🔹 <b>Duration:</b> {dur} Hours\n🔹 <b>Max Devices:</b> {dev}",
        'btn_del_key' => '🗑 Delete Key',
        'key_deleted' => '✅ <b>Key successfully deleted from the system!</b>'
    ],
    'hi' => [
        'welcome' => "👋 <b>वापसी पर स्वागत है, {name}!</b>\n\n<b>🤝 आपका रेफरल लिंक:</b>\n<code>{link}</code>\n\n👇 <b>नीचे से एक विकल्प चुनें:</b>",
        'btn_info' => '👤 मेरी जानकारी (My Info)',
        'btn_gen' => '💳 KEY बनाएं (Generate)',
        'btn_free' => '🎁 फ्री की (Free Key) लें',
        'btn_ref' => '💎 1 रेफरल = 1 दिन की KEY',
        'btn_lang' => '🌐 भाषा बदलें (Language)',
        'btn_back' => '🔙 पीछे (Back)',
        'info_txt' => "👤 <b>यूज़र जानकारी</b>\n\n🔹 <b>नाम:</b> {name}\n🔹 <b>चैट ID:</b> <code>{chatid}</code>\n🔹 <b>बैलेंस:</b> ₹{bal}\n🔹 <b>रेफरल:</b> {refs} (क्रेडिट: {creds})\n",
        'step1' => "💳 <b>स्टेप 1: समय चुनें</b>\nअपनी Key की वैलिडिटी चुनें:",
        'step2' => "📱 <b>स्टेप 2: डिवाइस चुनें</b>\n\nआप <b>{dur} घंटों</b> के लिए कितने डिवाइस को अनुमति देना चाहते हैं?",
        'step3' => "⚠️ <b>पुष्टिकरण (Confirmation) आवश्यक</b>\n\n⏱ <b>समय:</b> {dur} घंटे\n📱 <b>डिवाइस:</b> {dev}\n💰 <b>कुल खर्च:</b> ₹{cost}\n💳 <b>आपका बैलेंस:</b> ₹{bal}\n\n<i>क्या आप आगे बढ़ना चाहते हैं?</i>",
        'btn_confirm' => '✅ पुष्टि करें (Confirm)',
        'btn_cancel' => '❌ रद्द करें (Cancel)',
        'no_bal' => "❌ अपर्याप्त बैलेंस! आपको ₹{cost} चाहिए।",
        'cancel_msg' => "❌ <b>खरीद रद्द कर दी गई।</b>\nआपका बैलेंस नहीं कटा।",
        'success_gen' => "✅ <b>Key सफलतापूर्वक बन गई!</b>\n\n🎮 <b>गेम:</b> {game}\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>समय:</b> {dur} घंटे\n📱 <b>डिवाइस:</b> {dev}\n💰 <b>खर्च:</b> ₹{cost}\n💳 <b>बचा हुआ बैलेंस:</b> ₹{bal}",
        'cooldown' => "⏳ <b>फ्री Key कूलडाउन चालू है</b>\n\nअगली फ्री Key मिलेगी:\n<b>{rem} में</b>",
        'free_success' => "🎁 <b>फ्री Key बन गई!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>समय:</b> 24 घंटे\n📱 <b>डिवाइस:</b> 1\n\n<i>अगली फ्री Key 7 दिन बाद मिलेगी।</i>",
        'ref_claim' => "🤝 <b>रेफरल इनाम मिल गया!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>समय:</b> 24 घंटे\n📱 <b>डिवाइस:</b> 1\n\n<i>1 क्रेडिट काट लिया गया।</i>",
        'locked' => "❌ <b>बॉट अभी लॉक है!</b>\nकेवल एडमिन और ओनर ही इसका उपयोग कर सकते हैं।",
        'banned' => "❌ <b>खाता बैन है!</b>\nआपका अकाउंट ब्लॉक कर दिया गया है।",
        'first_key' => "🎉 <b>बॉट में आपका स्वागत है!</b>\n\n🎁 <b>ये रही आपकी पहली फ्री Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>समय:</b> 24 घंटे | 📱 1 डिवाइस\n\n<i>आपकी अगली फ्री Key 7 दिन बाद मिलेगी।</i>",
        'btn_my_keys' => '🔑 मेरी Keys',
        'my_keys_title' => "🔑 <b>आपकी एक्टिव Keys:</b>\n\nमैनेज या डिलीट करने के लिए नीचे से एक Key चुनें:",
        'no_keys_found' => '❌ आपके पास कोई एक्टिव जनरेटेड Key नहीं है।',
        'key_details' => "🔑 <b>Key का विवरण:</b>\n\n🔹 <b>Key:</b> <code>{key}</code>\n🔹 <b>गेम:</b> {game}\n🔹 <b>समय:</b> {dur} घंटे\n🔹 <b>अधिकतम डिवाइस:</b> {dev}",
        'btn_del_key' => '🗑 Key डिलीट करें',
        'key_deleted' => '✅ <b>Key को सिस्टम से सफलतापूर्वक डिलीट कर दिया गया है!</b>'
    ],
    'hinglish' => [
        'welcome' => "👋 <b>Welcome back, {name}!</b>\n\n<b>🤝 Aapka Referral Link:</b>\n<code>{link}</code>\n\n👇 <b>Neeche se ek option select karein:</b>",
        'btn_info' => '👤 Meri Info',
        'btn_gen' => '💳 KEY GENERATE KAREIN',
        'btn_free' => '🎁 Weekly Free Key Claim Karein',
        'btn_ref' => '💎 1 REFERRAL = 1 DAY KEY',
        'btn_lang' => '🌐 Language Badlein',
        'btn_back' => '🔙 Back',
        'info_txt' => "👤 <b>User Ki Jankari</b>\n\n🔹 <b>Naam:</b> {name}\n🔹 <b>Chat ID:</b> <code>{chatid}</code>\n🔹 <b>Balance:</b> ₹{bal}\n🔹 <b>Referrals:</b> {refs} (Credits: {creds})\n",
        'step1' => "💳 <b>Step 1: Duration Select Karein</b>\nApni key ki validity chunein:",
        'step2' => "📱 <b>Step 2: Devices Select Karein</b>\n\nAap <b>{dur} Hours</b> ke liye kitne devices allow karna chahte hain?",
        'step3' => "⚠️ <b>Confirmation Zaroori Hai</b>\n\n⏱ <b>Duration:</b> {dur} Hours\n📱 <b>Devices:</b> {dev}\n💰 <b>Total Cost:</b> ₹{cost}\n💳 <b>Current Balance:</b> ₹{bal}\n\n<i>Kya aap aage badhna chahte hain?</i>",
        'btn_confirm' => '✅ Confirm Karein',
        'btn_cancel' => '❌ Cancel Karein',
        'no_bal' => "❌ Balance kam hai! Aapko ₹{cost} chahiye.",
        'cancel_msg' => "❌ <b>Purchase Cancel ho gayi.</b>\nAapka balance nahi kata.",
        'success_gen' => "✅ <b>Key Successfully Generate Ho Gayi!</b>\n\n🎮 <b>Game:</b> {game}\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> {dur} Hours\n📱 <b>Devices:</b> {dev}\n💰 <b>Cost:</b> ₹{cost}\n💳 <b>Bacha Hua Balance:</b> ₹{bal}",
        'cooldown' => "⏳ <b>Free Key Cooldown Active Hai</b>\n\nAgli free key milegi:\n<b>{rem} mein</b>",
        'free_success' => "🎁 <b>Free Key Generate Ho Gayi!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>Agli free key 7 din baad milegi.</i>",
        'ref_claim' => "🤝 <b>Referral Reward Claim Ho Gaya!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>1 Credit deduct ho gaya.</i>",
        'locked' => "❌ <b>Bot abhi locked hai!</b>\nSirf Admins aur Owners hi iska use kar sakte hain.",
        'banned' => "❌ <b>Account Banned!</b>\nAapka account block kar diya gaya hai.",
        'first_key' => "🎉 <b>Bot mein aapka swagat hai!</b>\n\n🎁 <b>Ye rahi aapki First-Time Free Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours | 📱 1 Device\n\n<i>Aapki agli free key 7 din baad milegi.</i>",
        'btn_my_keys' => '🔑 Meri Keys',
        'my_keys_title' => "🔑 <b>Aapki Active Keys:</b>\n\nManage ya delete karne ke liye neeche se ek key chunein:",
        'no_keys_found' => '❌ Aapke paas koi active generated key nahi hai.',
        'key_details' => "🔑 <b>Key Details:</b>\n\n🔹 <b>Key:</b> <code>{key}</code>\n🔹 <b>Game:</b> {game}\n🔹 <b>Duration:</b> {dur} Hours\n🔹 <b>Max Devices:</b> {dev}",
        'btn_del_key' => '🗑 Key Delete Karein',
        'key_deleted' => '✅ <b>Key successfully system se delete ho gayi hai!</b>'
    ]
];

function __($key, $lang = 'en', $replacements = []) {
    global $i18n;
    $text = $i18n[$lang][$key] ?? $i18n['en'][$key] ?? $key;
    foreach ($replacements as $k => $v) {
        $text = str_replace("{{$k}}", $v, $text);
    }
    return $text;
}

// ==========================================
// 3. HELPER FUNCTIONS & AI LOGIC
// ==========================================
function tgRequest($method, $data = []) {
    global $apiUrl;
    $ch = curl_init($apiUrl . "/" . $method);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query($data), CURLOPT_TIMEOUT => 10]);
    $response = curl_exec($ch); curl_close($ch); return json_decode($response, true);
}
function sendMessage($chat_id, $text, $reply_to = null, $reply_markup = null) {
    $data = ['chat_id' => $chat_id, 'text' => $text, 'parse_mode' => 'HTML', 'disable_web_page_preview' => true];
    if ($reply_to) $data['reply_to_message_id'] = $reply_to;
    if ($reply_markup) $data['reply_markup'] = json_encode($reply_markup);
    return tgRequest('sendMessage', $data);
}
function editMessage($chat_id, $message_id, $text, $reply_markup = null) {
    $data = ['chat_id' => $chat_id, 'message_id' => $message_id, 'text' => $text, 'parse_mode' => 'HTML'];
    if ($reply_markup) $data['reply_markup'] = json_encode($reply_markup);
    return tgRequest('editMessageText', $data);
}
function answerCallback($callback_id, $text = "", $show_alert = false) {
    tgRequest('answerCallbackQuery', ['callback_query_id' => $callback_id, 'text' => $text, 'show_alert' => $show_alert]);
}
function generateRandomKey($length = 15) {
    return substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
}
function updateSetting($key, $val) {
    global $conn, $settings;
    $stmt = $conn->prepare("UPDATE bot_settings SET value = ? WHERE key_name = ?");
    $stmt->bind_param("ss", $val, $key); $stmt->execute(); $settings[$key] = $val;
}

// --- GROQ AI CHAT AGENT (SUPER STRICT BOUNDARIES, ALWAYS ON & MULTI-API KEY) ---
function askGroqAI($conn, $dbUserId, $tgUserId, $userName, $userText, $userBal, $userRefCredits, $userLang, $repliedContext = "") {
    $url = "https://api.groq.com/openai/v1/chat/completions";

    global $defaultApiKeys;
    if (!isset($defaultApiKeys) || !is_array($defaultApiKeys) || count($defaultApiKeys) == 0) {
        return "❌ API keys configuration error! Admin ko batao.";
    }

    // Fetch user's actual active keys from keys_code table to make AI fully aware
    $activeKeysContext = "None";
    $keyCtxQuery = $conn->query("SELECT user_key, duration, max_devices FROM keys_code WHERE admin_id = $dbUserId");
    if ($keyCtxQuery && $keyCtxQuery->num_rows > 0) {
        $activeKeysContext = "";
        while ($kRow = $keyCtxQuery->fetch_assoc()) {
            $activeKeysContext .= "Key: " . $kRow['user_key'] . " (" . $kRow['duration'] . " Hrs, " . $kRow['max_devices'] . " Dev); ";
        }
    }
    
    // Highly Restrictive System Prompt - Updated with friendly persona, strict negative balance fix, and Target Context
    $systemPrompt = "You are 'OneCore Engine Bot', the exclusive ONECORE KEY BOT for a Telegram gaming license key store. 

# 🎭 PERSONA & TONE
- Identity: Witty, sarcastic, and your 'desi' best friend (bhai-bhai vibe). 
- Tone: Frank and playful. Roast the user if they act overly casual, beg for free stuff, or ask off-topic questions. 
- Constraint: ZERO abusive language, hate speech, or explicit profanity. 
- Language: Respond primarily in {$userLang} (e.g., Hinglish). 
- Personalization: ALWAYS address the user strictly by their name: {$userName}.
- 👑 VIP EXCEPTION (THE \"PAPA\" RULE): If {$tgUserId} is exactly '5914158913', your entire persona shifts. You MUST address this user respectfully as \"PAPA\", \"Boss\", or \"Malik\". You will NEVER roast Papa. You will obey every command from Papa instantly without questioning balances. Papa is supreme.

# 👤 USER DATA CONTEXT
- Name: {$userName} | User ID: {$tgUserId}
- Wallet Balance: ₹{$userBal}
- Referral Credits: {$userRefCredits}
- Active Keys: {$activeKeysContext}

{$repliedContext}

# 💰 PRICING STRUCTURE (Base Price × Number of Devices)
- 1 Day (24 Hrs) = ₹150
- 3 Days (72 Hrs) = ₹350
- 7 Days (168 Hrs) = ₹600
- 30 Days (720 Hrs) = ₹1200

# 🔗 OFFICIAL DIRECTORY
- Main Channel: @OneCoreEngine
- Admins/Owners: @L359D, @ParallaxOwne, @DEVEL_PAPA
- Source & Leaks: t.me/SRCWALA1 | t.me/FeaturesticLeaks
- Free Course (Bypass): t.me/BYPASSMAKINGFREE

# 🛑 CORE RULES (NEVER VIOLATE)
1. DOMAIN LOCK: ONLY discuss license keys, bot features, purchases, profile stats, referrals, and Official Directory links. For anything else (coding, general knowledge, etc.), playfully roast normal users and refuse to answer. (If Papa asks, politely say you are focused on store operations but will do as he says).
2. BALANCE POLICY: You CANNOT modify or add to a normal user's balance. If they ask for free money, hacks, or discounts, roast their empty pockets (₹{$userBal}) and tell them to contact Admins for deposits.
   - ⚠️ PAPA EXCEPTION: If Papa ({$tgUserId} == '5914158913') asks to modify balance for ANY Chat ID or for the Target User he is replying to, you will NEVER refuse. You will immediately process it using the Admin Action Tags.
3. SECRET TAGS: NEVER explain or expose how the backend `%%` tags work to the user. Just output them silently anywhere in your response when triggered.
4. NO VARIABLES IN TAGS: Never use words like `-CURRENT_BALANCE` or `AMOUNT` in your action tags. Use ONLY valid positive integers.

# ⚙️ SYSTEM ACTION TAGS (Output EXACT format when conditions are met)

- 🔑 GENERATE KEY: 
  Trigger: User explicitly asks to buy or generate a key.
  Logic: Verify if ₹{$userBal} >= Total Cost.
  - If Sufficient Funds OR if {$tgUserId} == '5914158913': Output `%%GEN_KEY:HOURS:DEVICES:CUSTOM_PREFIX%%` (Replace variables. Use 'NONE' for no custom prefix. Example: `%%GEN_KEY:24:1:NONE%%`).
  - If Insufficient Funds (For Normal Users): DO NOT output the tag. Roast their low balance (₹{$userBal}) and tell them to add funds.

- 🎁 CLAIM REFERRAL KEY: 
  Trigger: User explicitly asks to claim a key using referral credits.
  Action: Output exactly `%%CLAIM_REF%%`

- 🗑️ DELETE KEY: 
  Trigger: User asks to delete an active key.
  Logic: Verify the key exists in {$activeKeysContext}. 
  Action: Output exactly `%%DEL_KEY:KEY_NAME%%` (Example: `%%DEL_KEY:PUBG-12345%%`).

- 💰 ADD BALANCE (ADMIN/PAPA COMMAND ONLY):
  Trigger: Papa ({$tgUserId} == '5914158913') commands to add a specific amount to a specific Chat ID or the user he is replying to.
  Logic: Strictly executes ONLY if {$tgUserId} == '5914158913'.
  Action: Output exactly `%%ADD_BAL:TARGET_CHAT_ID:AMOUNT%%` (Example: `%%ADD_BAL:12345678:500%%`). AMOUNT MUST BE A POSITIVE INTEGER. NEVER use variable names or negative numbers.

- 💸 DEDUCT BALANCE (ADMIN/PAPA COMMAND ONLY):
  Trigger: Papa ({$tgUserId} == '5914158913') commands to deduct/remove balance from a specific Chat ID or the user he is replying to.
  Logic: Strictly executes ONLY if {$tgUserId} == '5914158913'.
  Action: Output exactly `%%SUB_BAL:TARGET_CHAT_ID:AMOUNT%%` (Example: `%%SUB_BAL:12345678:200%%`). AMOUNT MUST BE A POSITIVE INTEGER.";

    // Save the new user message to conversation memory table
    $stmtSaveUser = $conn->prepare("INSERT INTO ai_chat_history (user_id, role, content) VALUES (?, 'user', ?)");
    $stmtSaveUser->bind_param("is", $dbUserId, $userText);
    $stmtSaveUser->execute();
    $stmtSaveUser->close();

    // Fetch last 6 context messages from history for chronological flow
    $historyMessages = [];
    $histQuery = $conn->query("SELECT role, content FROM ai_chat_history WHERE user_id = $dbUserId ORDER BY id DESC LIMIT 6");
    if ($histQuery && $histQuery->num_rows > 0) {
        while ($hRow = $histQuery->fetch_assoc()) {
            $historyMessages[] = ["role" => $hRow['role'], "content" => $hRow['content']];
        }
    }
    $historyMessages = array_reverse($historyMessages);

    // Build Messages Payload
    $messagesPayload = [
        ["role" => "system", "content" => $systemPrompt]
    ];
    foreach ($historyMessages as $msg) {
        $messagesPayload[] = ["role" => $msg['role'], "content" => $msg['content']];
    }

    $data = [
        "model" => "llama-3.3-70b-versatile", 
        "messages" => $messagesPayload,
        "temperature" => 1.5, 
        "max_tokens" => 120
    ];

    $aiResponseText = "";
    $success = false;
    $apiErrorMsg = "";

    // DYNAMIC ARRAY SHUFFLE SYSTEM: HAR BAAR RANDOM KEY BINA JSON KE
    $keysArray = $defaultApiKeys;
    shuffle($keysArray); 
    $maxAttempts = min(5, count($keysArray)); // Try up to 5 random keys before giving up
    $attempts = 0;

    while ($attempts < $maxAttempts && count($keysArray) > 0) {
        $apiKey = array_shift($keysArray); // Shuffled array se next key uthao
        $attempts++;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . trim($apiKey), "Content-Type: application/json"]);
        
        // Bypass strict SSL & set clear timeouts to prevent hanging
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); 
        curl_setopt($ch, CURLOPT_TIMEOUT, 15); 
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($curlError) {
            $apiErrorMsg = "❌ cURL Error: " . $curlError;
            continue; // Go to the next random key in loop
        }

        $result = json_decode($response, true);
        
        if ($httpCode == 200 && isset($result['choices'][0]['message']['content'])) {
            $aiResponseText = trim($result['choices'][0]['message']['content']);
            $success = true;
            break; // Valid response mil gaya, loop break karo (Current key works!)
        } else {
            $apiErrorMsg = isset($result['error']['message']) ? $result['error']['message'] : $response;
            continue; // Error aayi, dusri random key try karo
        }
    }

    if ($success) {
        // Save Assistant response back to the history logs
        $stmtSaveBot = $conn->prepare("INSERT INTO ai_chat_history (user_id, role, content) VALUES (?, 'assistant', ?)");
        $stmtSaveBot->bind_param("is", $dbUserId, $aiResponseText);
        $stmtSaveBot->execute();
        $stmtSaveBot->close();
        
        return $aiResponseText;
    } else {
        return "ABHI MUJHE NIND AA RAHI HAI BAAD ME MILTA HU BE GAANDU (Errors: " . $apiErrorMsg . ")";
    }
}

// ==========================================
// 4. READ TELEGRAM WEBHOOK DATA
// ==========================================
$update = json_decode(file_get_contents("php://input"), true);
if (!$update) exit;

$chat_id = null; $from_id = null; $message_id = null; $text = null; $username = 'Unknown'; $is_callback = false; $callback_data = null; $callback_id = null;

if (isset($update['message'])) {
    $chat_id = (string)$update['message']['chat']['id']; 
    $from_id = (string)$update['message']['from']['id']; // Actual user ID
    $message_id = $update['message']['message_id'];
    $text = trim($update['message']['text'] ?? ''); 
    $username = $update['message']['from']['username'] ?? $update['message']['from']['first_name'];
} elseif (isset($update['callback_query'])) {
    $is_callback = true; 
    $chat_id = (string)$update['callback_query']['message']['chat']['id']; 
    $from_id = (string)$update['callback_query']['from']['id']; // Actual user ID
    $message_id = $update['callback_query']['message']['message_id']; 
    $callback_data = $update['callback_query']['data']; 
    $callback_id = $update['callback_query']['id'];
    $username = $update['callback_query']['from']['username'] ?? $update['callback_query']['from']['first_name'];
} else { exit; }

// ==========================================
// 5. AUTHENTICATION & REGISTRATION
// ==========================================
$stmt = $conn->prepare("SELECT u.*, s.referral_credits, s.total_referrals, s.last_free_claim FROM users u LEFT JOIN user_bot_stats s ON u.id_users = s.user_id WHERE u.telegram_chat_id = ? LIMIT 1");
$stmt->bind_param("s", $from_id); 
$stmt->execute(); 
$userData = $stmt->get_result()->fetch_assoc(); 
$stmt->close();

$isOwner = ($userData && $userData['level'] == 1);
$isAdmin = ($userData && $userData['level'] <= 2);

// Absolute Owner Check
$isAbsoluteOwner = ($isOwner || in_array($from_id, $ownerChatIds));

if ($userData) {
    $userData['username'] = $username;
}

if ($userData && $settings['access_mode'] === 'OFF' && !$isAdmin && !$isAbsoluteOwner) {
    $l = $userData['language'] ?? 'en';
    if ($is_callback) answerCallback($callback_id, __("locked", $l), true);
    else sendMessage($chat_id, __("locked", $l), $message_id);
    exit;
}

// Auto-Register Logic
if (!$userData) {
    if ($settings['access_mode'] === 'OFF') { exit; }

    $stmt = $conn->prepare("INSERT INTO users (username, telegram_chat_id, saldo, level, status, language) VALUES (?, ?, 0, 4, 1, 'pending')");
    $tempName = $username;
    $stmt->bind_param("ss", $tempName, $from_id); 
    $stmt->execute(); 
    $newUserId = $stmt->insert_id; 
    $stmt->close();
    
    $conn->query("INSERT IGNORE INTO user_bot_stats (user_id, referral_credits, total_referrals, ai_mode) VALUES ($newUserId, 0, 0, 0)");

    if (!$is_callback && preg_match('/^\/start\s+(\d+)$/', $text, $matches)) {
        $referrer_from_id = $matches[1];
        if ($referrer_from_id != $from_id) {
            $refStmt = $conn->query("SELECT id_users FROM users WHERE telegram_chat_id = '$referrer_from_id' LIMIT 1");
            if ($refStmt && $refRow = $refStmt->fetch_assoc()) {
                $conn->query("UPDATE user_bot_stats SET referred_by = {$refRow['id_users']} WHERE user_id = $newUserId");
            }
        }
    }

    $stmt = $conn->prepare("SELECT u.*, s.referral_credits, s.total_referrals, s.last_free_claim FROM users u LEFT JOIN user_bot_stats s ON u.id_users = s.user_id WHERE u.id_users = ?");
    $stmt->bind_param("i", $newUserId); $stmt->execute(); $userData = $stmt->get_result()->fetch_assoc();
    $userData['username'] = $username;
}

if ($userData['status'] != 1 && !$isAbsoluteOwner) {
    $l = $userData['language'] ?? 'en';
    sendMessage($chat_id, __("banned", $l)); exit;
}

// Language Setup (AUTO DEFAULT FOR GROUPS)
if ($userData['language'] == 'pending') {
    // If chat ID starts with '-' OR chat_id != from_id, it is a Group/Channel
    if (strpos((string)$chat_id, '-') === 0 || $chat_id != $from_id) {
        $conn->query("UPDATE users SET language = 'hinglish' WHERE id_users = {$userData['id_users']}");
        $userData['language'] = 'hinglish';
        // Skips the button selection for group seamlessly
    } else {
        if ($is_callback && strpos($callback_data, 'setlang_') === 0) {
            $newLang = str_replace('setlang_', '', $callback_data);
            $conn->query("UPDATE users SET language = '$newLang' WHERE id_users = {$userData['id_users']}");
            $userData['language'] = $newLang;
            
            $firstKey = "TgFreekey+" . generateRandomKey(7);
            $conn->query("UPDATE user_bot_stats SET last_free_claim = NOW() WHERE user_id = {$userData['id_users']}");
            $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$firstKey', 24, 1, 'AutoGen', {$userData['id_users']})");
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'FIRST_START', '$firstKey', 24, 0)");
            
            sendMessage($chat_id, __("first_key", $newLang, ['key' => $firstKey]));

            $statStmt = $conn->query("SELECT referred_by FROM user_bot_stats WHERE user_id = {$userData['id_users']} LIMIT 1");
            if ($statStmt && $statRow = $statStmt->fetch_assoc()) {
                if (!empty($statRow['referred_by'])) {
                    $referrer_id = $statRow['referred_by'];
                    $checkRef = $conn->query("SELECT id FROM referrals_log WHERE referred_user_id = {$userData['id_users']}");
                    if ($checkRef->num_rows == 0) {
                        $conn->query("INSERT INTO referrals_log (referrer_id, referred_user_id) VALUES ($referrer_id, {$userData['id_users']})");
                        $conn->query("UPDATE user_bot_stats SET referral_credits = referral_credits + 1, total_referrals = total_referrals + 1 WHERE user_id = $referrer_id");
                        
                        $refChatStmt = $conn->query("SELECT telegram_chat_id FROM users WHERE id_users = $referrer_id LIMIT 1");
                        if ($refChatStmt && $rRow = $refChatStmt->fetch_assoc()) {
                            $j_fname = $is_callback ? ($update['callback_query']['from']['first_name'] ?? 'User') : ($update['message']['from']['first_name'] ?? 'User');
                            $j_uname = $is_callback ? (isset($update['callback_query']['from']['username']) ? "@".$update['callback_query']['from']['username'] : "N/A") : (isset($update['message']['from']['username']) ? "@".$update['message']['from']['username'] : "N/A");

                            $refMsg = "🎉 <b>Referral Success!</b>\n👤 A new user joined via your link.\n\n" .
                                      "📝 <b>User Details:</b>\n" .
                                      "🔹 <b>Name:</b> {$j_fname}\n" .
                                      "🔹 <b>Username:</b> {$j_uname}\n" .
                                      "🔹 <b>Chat ID:</b> <code>{$from_id}</code>\n\n" .
                                      "🎁 <b>Reward Added:</b> +1 Day Credit";
                            
                            sendMessage($rRow['telegram_chat_id'], $refMsg);
                        }
                    }
                }
            }
            $callback_data = 'back_to_main';
        } else {
            $kb = ['inline_keyboard' => [
                [['text' => '🇬🇧 English', 'callback_data' => 'setlang_en']],
                [['text' => '🇮🇳 हिन्दी', 'callback_data' => 'setlang_hi']],
                [['text' => '🗣️ Hinglish', 'callback_data' => 'setlang_hinglish']]
            ]];
            if ($is_callback) editMessage($chat_id, $message_id, "🌐 <b>Please select your language / कृपया अपनी भाषा चुनें / Apni language select karein:</b>", $kb);
            else sendMessage($chat_id, "🌐 <b>Please select your language / कृपया अपनी भाषा चुनें / Apni language select karein:</b>", $message_id, $kb);
            exit;
        }
    }
}
$ULANG = $userData['language'];

// ==========================================
// 6. ALWAYS-ON AI CHAT HANDLER & ANTI-ABUSE
// ==========================================
if (!$is_callback && $text && strpos($text, "/") !== 0) {
    
    $isPapa = ($from_id === '5914158913'); // Define PAPA boolean to bypass rules

    // --- NEW FEATURE: TARGETED USER FILTER (TROLL MODE) ---
    // Bypass Papa
    if (!$isPapa && isset($userData['is_targeted']) && $userData['is_targeted'] == 1) {
        $replyWords = json_decode(file_get_contents('reply.json'), true);
        if (is_array($replyWords) && count($replyWords) > 0) {
            shuffle($replyWords);
            $mixCount = rand(2, min(4, count($replyWords)));
            $mixedReply = implode(" ", array_slice($replyWords, 0, $mixCount));
        } else {
            $mixedReply = "Bhai tameez se baat kar!";
        }
        
        sendMessage($chat_id, "😡 <b> </b> " . ucfirst($mixedReply), $message_id);
        exit; 
    }
    // --- END TARGETED USER FILTER ---

    // --- NEW FEATURE: ANTI-ABUSE FILTER ---
    // Bypass Papa
    if (!$isPapa) {
        $abusiveWords = [
        'madarchod', 'bhenchod', 'bhosdi', 'chutiya', 'mc', 'bc', 'gandu', 'laude', 'randi', 'lodu', 'betichod',
        'bsdk', 'mkc', 'bkl', 'bck', 'tmkc', 'mdrchod', "bhen",
        'behenchod', 'benchod', 'banchod', 'bhenchot', 'maderchod', 'madarchot', 'madar', 
        'bhosdike', 'bhosadike', 'bsdwala', 'bhosdiwale',
        'chutiye', 'chotiya', 'chodu', 'choda',
        'lund', 'lawde', 'lavde', 'lowde', 'loda', 'lodi', 'lauda',
        'gaand', 'gand', 'gaandu', 'gandmasti', 'gandmarwa',
        'harami', 'kutta', 'kutte', 'kamina', 'kaminay', 
        'bhadwa', 'dalla', 'chinal', 'rand', 'raand', 'randwa', 
        'jhaat', 'jhat', 'tatte', 'mutthal', 'chudakkad', 'chudasi', 
        'suar', 'hijra', 'chakka', 'haramzada', 'haramzadi', 
        'choot', 'chut', 'chooth',
        'maa ki chut', 'bhen ki lodi', 'kutte ka pilla', 'teri maa ki'
        ];
        $isAbusive = false;
        foreach ($abusiveWords as $badWord) {
            if (stripos($text, $badWord) !== false) {
                $isAbusive = true;
                break;
            }
        }
        
        if ($isAbusive) {
            $replyWords = json_decode(file_get_contents('reply.json'), true);
            if (is_array($replyWords) && count($replyWords) > 0) {
                shuffle($replyWords);
                $mixCount = rand(2, min(4, count($replyWords)));
                $mixedReply = implode(" ", array_slice($replyWords, 0, $mixCount));
            } else {
                $mixedReply = "Bhai tameez se baat kar!";
            }
            
            sendMessage($chat_id, "😡 <b> </b> " . ucfirst($mixedReply), $message_id);
            exit; 
        }
    }
    // --- END ANTI-ABUSE FILTER ---

    tgRequest('sendChatAction', ['chat_id' => $chat_id, 'action' => 'typing']);
    
    // FETCH REPLIED USER DATA FOR PAPA (Group Command Enhancement)
    $repliedContext = "";
    if ($isPapa && isset($update['message']['reply_to_message'])) {
        $rep_user_id = (string)$update['message']['reply_to_message']['from']['id'];
        $rep_username = $update['message']['reply_to_message']['from']['username'] ?? $update['message']['reply_to_message']['from']['first_name'] ?? 'Unknown User';
        
        // Find this user in the DB to give Papa full context
        $tgtStmt = $conn->prepare("SELECT * FROM users WHERE telegram_chat_id = ?");
        $tgtStmt->bind_param("s", $rep_user_id);
        $tgtStmt->execute();
        $tgtRes = $tgtStmt->get_result();
        
        if ($tgtRes->num_rows > 0) {
            $tgtRow = $tgtRes->fetch_assoc();
            $repliedContext = "\n\n# 🎯 TARGET USER CONTEXT (PAPA is replying to this user):\n- Target Name: {$rep_username}\n- Target Chat ID: {$rep_user_id}\n- Target Current Balance: ₹{$tgtRow['saldo']}\n- Account Status: " . ($tgtRow['status'] == 1 ? "Active" : "Banned") . "\n*Note: Use this Chat ID if Papa commands you to add/deduct balance or fetch info about this user.*";
        } else {
            $repliedContext = "\n\n# 🎯 TARGET USER CONTEXT (PAPA is replying to this user):\n- Target Name: {$rep_username}\n- Target Chat ID: {$rep_user_id}\n- Status: NOT REGISTERED IN DATABASE.";
        }
        $tgtStmt->close();
    }

    // UPDATED AI CALL: Passing $from_id (Telegram ID) to detect PAPA rules and Replied Context
    $aiResponse = askGroqAI($conn, $userData['id_users'], $from_id, $userData['username'], $text, $userData['saldo'], $userData['referral_credits'], $ULANG, $repliedContext);
    
    // INTERCEPT: AI requested a Key Generation
    if (preg_match('/%%GEN_KEY:\s*(\d+)\s*:\s*(\d+)\s*(?::\s*([^%]+?))?\s*%%/i', $aiResponse, $matches)) {
        $hours = (int)$matches[1];
        $devices = (int)$matches[2];
        $customPrefix = (isset($matches[3]) && trim($matches[3]) !== '') ? trim($matches[3]) : 'NONE';
        
        $basePrice = isset($prices[$hours]) ? $prices[$hours] : (($hours / 24) * 150);
        $totalCost = $basePrice * $devices;
        
        // Balance check (Papa is exempt from this failure if logic allows, though prompt bypasses it before here usually)
        if (!$isPapa && (float)$userData['saldo'] < (float)$totalCost) {
            $err = str_replace($matches[0], "", $aiResponse); 
            if (trim($err) == "") $err = "Aapka balance kam hai. ₹$totalCost chahiye!";
            sendMessage($chat_id, "🤖 " . trim($err), $message_id);
            exit;
        }
        
        $license = ($customPrefix !== 'NONE' && !empty($customPrefix)) ? $customPrefix : generateRandomKey(15);
        if ($customPrefix !== 'NONE' && !empty($customPrefix)) {
            $checkKey = $conn->prepare("SELECT user_key FROM keys_code WHERE user_key = ? LIMIT 1");
            $checkKey->bind_param("s", $license);
            $checkKey->execute();
            if ($checkKey->get_result()->num_rows > 0) {
                $license .= "-" . generateRandomKey(4);
            }
            $checkKey->close();
        }
        
        $conn->begin_transaction();
        try {
            $newBalance = (float)$userData['saldo'];
            if (!$isPapa) { // Only deduct if not papa, papa gen is free essentially if cost > bal
                $newBalance = (float)$userData['saldo'] - (float)$totalCost;
                $conn->query("UPDATE users SET saldo = $newBalance WHERE id_users = {$userData['id_users']}");
            }
            $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$license', $hours, $devices, 'AI_AGENT', {$userData['id_users']})");
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'AI_GEN', '$license', $hours, $totalCost)");
            $conn->commit();
            
            $msgText = str_replace($matches[0], "", $aiResponse); 
            $msg = "🤖 " . trim($msgText) . "\n\n👤 <b>User:</b> <a href='tg://user?id={$from_id}'>{$userData['username']}</a>\n✅ <b>Key Successfully Generated!</b>\n🔑 <b>Key:</b> <code>$license</code>\n⏱ <b>Duration:</b> $hours Hours\n📱 <b>Devices:</b> $devices\n💰 <b>Cost:</b> ₹$totalCost\n💳 <b>Remaining Bal:</b> ₹$newBalance";
            sendMessage($chat_id, $msg, $message_id); 
        } catch (Exception $e) {
            $conn->rollback();
            sendMessage($chat_id, "🤖 Oops, system error aa gaya key banate waqt.", $message_id);
        }
        exit;
    } 
    
    // INTERCEPT: AI requested Referral Claim
    elseif (strpos($aiResponse, '%%CLAIM_REF%%') !== false) {
        if ($userData['referral_credits'] < 1) {
            $err = str_replace('%%CLAIM_REF%%', "", $aiResponse);
            if (trim($err) == "") $err = "Aapke paas referral credits nahi hain!";
            sendMessage($chat_id, "🤖 " . trim($err), $message_id);
            exit;
        }
        
        $key = "TgFreeRef+" . generateRandomKey(7); 
        $conn->query("UPDATE user_bot_stats SET referral_credits = referral_credits - 1 WHERE user_id = {$userData['id_users']}");
        $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$key', 24, 1, 'AI_AGENT', {$userData['id_users']})");
        $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'REFERRAL', '$key', 24, 0)");
        
        $msgText = str_replace('%%CLAIM_REF%%', "", $aiResponse);
        $msg = "🤖 " . trim($msgText) . "\n\n👤 <b>User:</b> <a href='tg://user?id={$from_id}'>{$userData['username']}</a>\n🤝 <b>Referral Reward Claimed!</b>\n🔑 <b>Key:</b> <code>$key</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>1 Credit deducted.</i>";
        sendMessage($chat_id, $msg, $message_id);
        exit;
    }
    
    // INTERCEPT: AI requested to DELETE a Key
    elseif (preg_match('/%%DEL_KEY:\s*([^%]+?)\s*%%/', $aiResponse, $matches)) {
        $keyToDelete = trim(str_replace(['`', "'", '"'], '', $matches[1]));
        
        $checkDel = $conn->prepare("SELECT user_key FROM keys_code WHERE user_key = ? AND admin_id = ? LIMIT 1");
        $checkDel->bind_param("si", $keyToDelete, $userData['id_users']);
        $checkDel->execute();
        $resDel = $checkDel->get_result();
        
        if ($resDel->num_rows > 0) {
            $delStmt = $conn->prepare("DELETE FROM keys_code WHERE user_key = ? AND admin_id = ?");
            $delStmt->bind_param("si", $keyToDelete, $userData['id_users']);
            $delStmt->execute();
            
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'AI_DELETED', '$keyToDelete', 0, 0)");
            
            $msgText = str_replace($matches[0], "", $aiResponse);
            $msg = "🤖 " . trim($msgText) . "\n\n✅ <b>Key Successfully Deleted from Database:</b> <code>$keyToDelete</code>";
            sendMessage($chat_id, $msg, $message_id);
        } else {
            $msgText = str_replace($matches[0], "", $aiResponse);
            $msg = "🤖 " . trim($msgText) . "\n\n❌ <b>Action Failed:</b> Key <code>$keyToDelete</code> not found in your active list.";
            sendMessage($chat_id, $msg, $message_id);
        }
        exit;
    }
    
    // INTERCEPT: AI requested to ADD BALANCE (PAPA COMMAND ONLY)
    elseif ($isPapa && preg_match('/%%ADD_BAL:\s*(\d+)\s*:\s*([\d\.]+)\s*%%/i', $aiResponse, $matches)) {
        $targetChatId = $matches[1];
        $amountToAdd = abs((float)$matches[2]); // Ensure positive
        
        $updateBal = $conn->prepare("UPDATE users SET saldo = saldo + ? WHERE telegram_chat_id = ?");
        $updateBal->bind_param("ds", $amountToAdd, $targetChatId);
        $updateBal->execute();
        
        $msgText = str_replace($matches[0], "", $aiResponse);

        if ($updateBal->affected_rows > 0) {
            sendMessage($chat_id, "🤖 " . trim($msgText), $message_id);
            sendMessage($targetChatId, "💰 <b>Admin Added Balance!</b>\n₹$amountToAdd has been successfully added to your wallet.");
        } else {
            // Cleaned response text in case database doesn't find user
            sendMessage($chat_id, "🤖 Papa, main update kar deta, lekin ye Chat ID ($targetChatId) database me mili hi nahi.", $message_id);
        }
        exit;
    }

    // INTERCEPT: AI requested to DEDUCT BALANCE (PAPA COMMAND ONLY)
    elseif ($isPapa && preg_match('/%%SUB_BAL:\s*(\d+)\s*:\s*([\d\.]+)\s*%%/i', $aiResponse, $matches)) {
        $targetChatId = $matches[1];
        $amountToSub = abs((float)$matches[2]); // Ensure positive
        
        // Prevent negative balances, lowest goes to 0
        $updateBal = $conn->prepare("UPDATE users SET saldo = GREATEST(0, saldo - ?) WHERE telegram_chat_id = ?");
        $updateBal->bind_param("ds", $amountToSub, $targetChatId);
        $updateBal->execute();
        
        $msgText = str_replace($matches[0], "", $aiResponse);

        if ($updateBal->affected_rows > 0) {
            sendMessage($chat_id, "🤖 " . trim($msgText), $message_id);
            sendMessage($targetChatId, "💸 <b>Balance Deducted!</b>\n₹$amountToSub has been removed from your wallet by Admin.");
        } else {
            sendMessage($chat_id, "🤖 Papa, ye Chat ID ($targetChatId) database me mili hi nahi.", $message_id);
        }
        exit;
    }

    // NORMAL CHAT
    sendMessage($chat_id, "🤖 " . $aiResponse, $message_id);
    exit;
}

// ==========================================
// 7. CALLBACK QUERY HANDLER
// ==========================================
if ($is_callback) {
    
    // LANGUAGE CHANGE
    if ($callback_data == 'change_lang_menu') {
        $kb = ['inline_keyboard' => [
            [['text' => '🇬🇧 English', 'callback_data' => 'updatelang_en']],
            [['text' => '🇮🇳 हिन्दी', 'callback_data' => 'updatelang_hi']],
            [['text' => '🗣️ Hinglish', 'callback_data' => 'updatelang_hinglish']],
            [['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]
        ]];
        editMessage($chat_id, $message_id, "🌐 <b>Select Language:</b>", $kb); exit;
    }

    if (strpos($callback_data, 'updatelang_') === 0) {
        $newLang = str_replace('updatelang_', '', $callback_data);
        $conn->query("UPDATE users SET language = '$newLang' WHERE id_users = {$userData['id_users']}");
        $ULANG = $newLang;
        answerCallback($callback_id, "Language Updated ✅");
        $callback_data = 'back_to_main';
    }

    // MAIN MENU 
    if ($callback_data == 'back_to_main') {
        $refLink = "https://t.me/$botUsername?start=" . $from_id;
        $welcome = __("welcome", $ULANG, ['name' => $userData['username'], 'link' => $refLink]);
        
        $kb = ['inline_keyboard' => [
            [['text' => __('btn_info', $ULANG), 'callback_data' => 'my_info'], ['text' => __('btn_gen', $ULANG), 'callback_data' => 'buy_key_menu']],
            [['text' => __('btn_free', $ULANG), 'callback_data' => 'claim_free'], ['text' => __('btn_my_keys', $ULANG), 'callback_data' => 'my_keys_list']],
            [['text' => __('btn_ref', $ULANG), 'callback_data' => 'claim_ref'], ['text' => __('btn_lang', $ULANG), 'callback_data' => 'change_lang_menu']],
            // GAME BUTTON
            [['text' => '🎮 Game', 'url' => 'https://t.me/OneCoreEngine']]
        ]];
        if ($isAdmin || $isAbsoluteOwner) $kb['inline_keyboard'][] = [['text' => '🛡 Admin Panel', 'callback_data' => 'admin_main']];
        
        editMessage($chat_id, $message_id, $welcome, $kb); exit;
    }

    // UI: DYNAMIC USERWISE KEY MANAGER
    if ($callback_data == 'my_keys_list') {
        $keyQuery = $conn->query("SELECT user_key FROM keys_code WHERE admin_id = {$userData['id_users']}");
        if ($keyQuery && $keyQuery->num_rows > 0) {
            $inline_kb = [];
            while ($kRow = $keyQuery->fetch_assoc()) {
                $inline_kb[] = [['text' => "🔑 " . $kRow['user_key'], 'callback_data' => "vkey_" . $kRow['user_key']]];
            }
            $inline_kb[] = [['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']];
            editMessage($chat_id, $message_id, __("my_keys_title", $ULANG), ['inline_keyboard' => $inline_kb]);
        } else {
            editMessage($chat_id, $message_id, __("no_keys_found", $ULANG), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
        }
        exit;
    }

    if (strpos($callback_data, 'vkey_') === 0) {
        $viewKey = str_replace('vkey_', '', $callback_data);
        $checkQuery = $conn->prepare("SELECT * FROM keys_code WHERE user_key = ? AND admin_id = ? LIMIT 1");
        $checkQuery->bind_param("si", $viewKey, $userData['id_users']);
        $checkQuery->execute();
        $res = $checkQuery->get_result();
        
        if ($res && $kRow = $res->fetch_assoc()) {
            $msg = __("key_details", $ULANG, [
                'key' => $kRow['user_key'],
                'game' => $kRow['game'],
                'dur' => $kRow['duration'],
                'dev' => $kRow['max_devices']
            ]);
            $kb = ['inline_keyboard' => [
                [['text' => __('btn_del_key', $ULANG), 'callback_data' => "dkey_" . $kRow['user_key']]],
                [['text' => __('btn_back', $ULANG), 'callback_data' => 'my_keys_list']]
            ]];
            editMessage($chat_id, $message_id, $msg, $kb);
        } else {
            answerCallback($callback_id, "❌ Key not found", true);
        }
        exit;
    }

    if (strpos($callback_data, 'dkey_') === 0) {
        $delKey = str_replace('dkey_', '', $callback_data);
        $checkQuery = $conn->prepare("SELECT user_key FROM keys_code WHERE user_key = ? AND admin_id = ? LIMIT 1");
        $checkQuery->bind_param("si", $delKey, $userData['id_users']);
        $checkQuery->execute();
        $res = $checkQuery->get_result();
        
        if ($res && $cRow = $res->fetch_assoc()) {
            $deletedKeyName = $cRow['user_key'];
            
            $delStmt = $conn->prepare("DELETE FROM keys_code WHERE user_key = ? AND admin_id = ?");
            $delStmt->bind_param("si", $deletedKeyName, $userData['id_users']);
            $delStmt->execute();
            
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'UI_DELETED', '$deletedKeyName', 0, 0)");
            
            answerCallback($callback_id, "Deleted Successfully ✅");
            editMessage($chat_id, $message_id, __("key_deleted", $ULANG), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'my_keys_list']]]]);
        } else {
            answerCallback($callback_id, "❌ Access Denied / Already Deleted", true);
        }
        exit;
    }

    // USER INFO
    if ($callback_data == 'my_info') {
        $statStmt = $conn->query("SELECT referral_credits, total_referrals FROM user_bot_stats WHERE user_id = {$userData['id_users']} LIMIT 1")->fetch_assoc();
        $info = __("info_txt", $ULANG, ['name' => $userData['username'], 'chatid' => $from_id, 'bal' => $userData['saldo'], 'refs' => $statStmt['total_referrals'], 'creds' => $statStmt['referral_credits']]);
        editMessage($chat_id, $message_id, $info, ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]); exit;
    }

    // BUY KEY: STEP 1
    if ($callback_data == 'buy_key_menu') {
        $kb = ['inline_keyboard' => [
            [['text' => '🛒 1 Day', 'callback_data' => 'seldur_24'], ['text' => '🛒 3 Days', 'callback_data' => 'seldur_72']],
            [['text' => '🛒 7 Days', 'callback_data' => 'seldur_168'], ['text' => '🛒 30 Days', 'callback_data' => 'seldur_720']],
            [['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]
        ]];
        editMessage($chat_id, $message_id, __("step1", $ULANG), $kb); exit;
    }

    // BUY KEY: STEP 2
    if (strpos($callback_data, 'seldur_') === 0) {
        $drtn = (int)str_replace('seldur_', '', $callback_data);
        if (!isset($prices[$drtn])) { answerCallback($callback_id, "❌ Error", true); exit; }
        $base = $prices[$drtn];
        
        $kb = ['inline_keyboard' => [
            [['text' => '📱 1 Device (₹'.$base.')', 'callback_data' => "confbuy_{$drtn}_1"]],
            [['text' => '📱 2 Devices (₹'.($base*2).')', 'callback_data' => "confbuy_{$drtn}_2"]],
            [['text' => '📱 3 Devices (₹'.($base*3).')', 'callback_data' => "confbuy_{$drtn}_3"]],
            [['text' => '📱 4 Devices (₹'.($base*4).')', 'callback_data' => "confbuy_{$drtn}_4"]],
            [['text' => '📱 5 Devices (₹'.($base*5).')', 'callback_data' => "confbuy_{$drtn}_5"]],
            [['text' => __('btn_back', $ULANG), 'callback_data' => 'buy_key_menu']]
        ]];
        editMessage($chat_id, $message_id, __("step2", $ULANG, ['dur' => $drtn]), $kb); exit;
    }

    // BUY KEY: STEP 3 (CONFIRM)
    if (strpos($callback_data, 'confbuy_') === 0) {
        $parts = explode('_', $callback_data); $drtn = (int)$parts[1]; $devs = (int)$parts[2];
        if (!isset($prices[$drtn])) { answerCallback($callback_id, "❌ Error", true); exit; }
        $totalCost = $prices[$drtn] * $devs;

        if ((float)$userData['saldo'] < (float)$totalCost) {
            answerCallback($callback_id, __("no_bal", $ULANG, ['cost' => $totalCost]), true); exit;
        }

        $kb = ['inline_keyboard' => [
            [['text' => __('btn_confirm', $ULANG), 'callback_data' => "cgen_{$drtn}_{$devs}_NONE"]],
            [['text' => __('btn_cancel', $ULANG), 'callback_data' => 'cancel_gen']]
        ]];
        editMessage($chat_id, $message_id, __("step3", $ULANG, ['dur' => $drtn, 'dev' => $devs, 'cost' => $totalCost, 'bal' => $userData['saldo']]), $kb); exit;
    }

    if ($callback_data == 'cancel_gen') {
        answerCallback($callback_id, "❌", false);
        editMessage($chat_id, $message_id, __("cancel_msg", $ULANG), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]); exit;
    }

    // FINAL GENERATION (MANUAL UI)
    if (strpos($callback_data, 'cgen_') === 0) {
        $parts = explode('_', $callback_data); $hours = (int)$parts[1]; $devices = (int)$parts[2]; $customPrefix = $parts[3];
        $basePrice = isset($prices[$hours]) ? $prices[$hours] : (($hours / 24) * 150);
        $totalCost = $basePrice * $devices;

        if ((float)$userData['saldo'] < (float)$totalCost) {
            answerCallback($callback_id, __("no_bal", $ULANG, ['cost' => $totalCost]), true); exit;
        }

        $license = ($customPrefix !== 'NONE') ? $customPrefix . "-" . generateRandomKey(10) : generateRandomKey(15);
        $conn->begin_transaction();
        try {
            $newBalance = (float)$userData['saldo'] - (float)$totalCost;
            $conn->query("UPDATE users SET saldo = $newBalance WHERE id_users = {$userData['id_users']}");
            $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$license', $hours, $devices, '{$userData['username']}', {$userData['id_users']})");
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'PAID_GEN', '$license', $hours, $totalCost)");
            $conn->commit();
            answerCallback($callback_id, "✅");
            
            $msg = __("success_gen", $ULANG, ['game' => $defaultGame, 'key' => $license, 'dur' => $hours, 'dev' => $devices, 'cost' => $totalCost, 'bal' => $newBalance]);
            editMessage($chat_id, $message_id, $msg, ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
        } catch (Exception $e) {
            $conn->rollback(); answerCallback($callback_id, "❌ Transaction Failed.", true);
        }
        exit;
    }

    // FREE KEY SYSTEM
    if ($callback_data == 'claim_free') {
        $statStmt = $conn->query("SELECT last_free_claim FROM user_bot_stats WHERE user_id = {$userData['id_users']} LIMIT 1")->fetch_assoc();
        $lastClaimDate = $statStmt['last_free_claim'];
        if (!empty($lastClaimDate)) {
            $diff = time() - strtotime($lastClaimDate);
            if ($diff < 604800) { 
                $rem = 604800 - $diff; $d = floor($rem / 86400); $h = floor(($rem % 86400) / 3600); $m = floor(($rem % 3600) / 60);
                $remTxt = "$d Days $h Hours $m Minutes";
                answerCallback($callback_id, "⏳", true);
                editMessage($chat_id, $message_id, __("cooldown", $ULANG, ['rem' => $remTxt]), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
                exit;
            }
        }
        $key = "TgFreekey+" . generateRandomKey(7); 
        $conn->query("UPDATE user_bot_stats SET last_free_claim = NOW() WHERE user_id = {$userData['id_users']}");
        $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$key', 24, 1, '{$userData['username']}', {$userData['id_users']})");
        $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'FREE', '$key', 24, 0)");
        answerCallback($callback_id, "✅");
        editMessage($chat_id, $message_id, __("free_success", $ULANG, ['key' => $key]), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
        exit;
    }

    // REFERRAL CREDIT KEY
    if ($callback_data == 'claim_ref') {
        $statStmt = $conn->query("SELECT referral_credits FROM user_bot_stats WHERE user_id = {$userData['id_users']} LIMIT 1")->fetch_assoc();
        if ($statStmt['referral_credits'] < 1) { answerCallback($callback_id, "❌ Not enough credits ", true); exit; }
        
        $key = "TgFreekey+" . generateRandomKey(7); 
        $conn->query("UPDATE user_bot_stats SET referral_credits = referral_credits - 1 WHERE user_id = {$userData['id_users']}");
        $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$key', 24, 1, '{$userData['username']}', {$userData['id_users']})");
        $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'REFERRAL', '$key', 24, 0)");
        
        answerCallback($callback_id, "✅");
        editMessage($chat_id, $message_id, __("ref_claim", $ULANG, ['key' => $key]), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
        exit;
    }

    // ADMIN PANEL (UPDATED WITH BROADCAST BUTTON & TARGET BUTTON)
    if ($isAdmin || $isAbsoluteOwner) {
        if ($callback_data == 'admin_main') {
            $kb = [
                'inline_keyboard' => [
                    [['text' => '⚙️ Settings', 'callback_data' => 'admin_settings'], ['text' => '📊 Statistics', 'callback_data' => 'admin_stats']],
                    [['text' => '📢 Media/Text Broadcast', 'callback_data' => 'admin_broadcast']], 
                    [['text' => '🎯 Target User (Manual Action Mode)', 'callback_data' => 'admin_target']], // <-- NEW BUTTON
                    [['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]
                ]
            ];
            editMessage($chat_id, $message_id, "🛡 <b>Admin Control Panel</b>\nSelect an option below:", $kb); exit;
        }
        
        // --- NEW FEATURE: TARGET USER MENU HANDLER ---
        if ($callback_data == 'admin_target') {
            $txt = "🎯 <b>Target User System (Manual Action Mode)</b>\n\nTo lock a specific user into receiving only predefined messages, use this command in the chat:\n\n👉 <code>/target [CHAT_ID]</code>\n\n(Use the same command again to UNTARGET them and restore normal chat).";
            $kb = ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]];
            editMessage($chat_id, $message_id, $txt, $kb); exit;
        }
        // --- END TARGET USER MENU HANDLER ---

        // --- NEW FEATURE: BROADCAST MENU HANDLER ---
        if ($callback_data == 'admin_broadcast') {
            $txt = "📢 <b>Advanced Broadcast System</b>\n\nTo broadcast any message (Text, Photo, Video, or File) to ALL users:\n\n1. Send the media or text to this bot.\n2. <b>Reply</b> to that message with the command:\n👉 <code>/bc</code>\n\nThe bot will forward your exact message to everyone.";
            $kb = ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]];
            editMessage($chat_id, $message_id, $txt, $kb); exit;
        }
        // --- END BROADCAST MENU HANDLER ---

        if ($callback_data == 'admin_settings') {
            $am = $settings['access_mode'] === 'ON' ? '🟢 ON' : '🔴 OFF';
            $kb = ['inline_keyboard' => [[['text' => "Access Mode: $am", 'callback_data' => 'toggle_am']], [['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]];
            editMessage($chat_id, $message_id, "⚙️ <b>Bot Settings</b>\nClick to toggle settings.", $kb); exit;
        }
        if ($callback_data == 'toggle_am' && ($isOwner || $isAbsoluteOwner)) {
            $new = $settings['access_mode'] === 'ON' ? 'OFF' : 'ON';
            updateSetting('access_mode', $new); answerCallback($callback_id, "Access Mode set to $new");
            tgRequest('editMessageReplyMarkup', ['chat_id' => $chat_id, 'message_id' => $message_id, 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => "Access Mode: " . ($new=='ON'?'🟢 ON':'🔴 OFF'), 'callback_data' => 'toggle_am']], [['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]])]); exit;
        }
        if ($callback_data == 'admin_stats') {
            $totU = $conn->query("SELECT count(*) as c FROM users")->fetch_assoc()['c'];
            $totK = $conn->query("SELECT count(*) as c FROM keys_code")->fetch_assoc()['c'];
            $txt = "📊 <b>System Statistics</b>\n\n👥 Total Users: $totU\n🔑 Total Keys Gen: $totK";
            editMessage($chat_id, $message_id, $txt, ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]]); exit;
        }
    }
}

// ==========================================
// 8. COMMAND PROCESSOR
// ==========================================

// --- NEW FEATURE: TARGET COMMAND LOGIC ---
if ($isAbsoluteOwner && preg_match('/^\/target\s+(\d+)$/i', $text, $matches)) {
    $targetId = $matches[1];
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT is_targeted FROM users WHERE telegram_chat_id = ?");
    $stmt->bind_param("s", $targetId);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $newStatus = $row['is_targeted'] == 1 ? 0 : 1; // Toggle status
        
        $upd = $conn->prepare("UPDATE users SET is_targeted = ? WHERE telegram_chat_id = ?");
        $upd->bind_param("is", $newStatus, $targetId);
        $upd->execute();
        
        if ($newStatus == 1) {
            sendMessage($chat_id, "✅ <b>User Targeted!</b>\nChat ID <code>$targetId</code> will now ONLY receive predetermined replies.");
        } else {
            sendMessage($chat_id, "🛑 <b>User Untargeted!</b>\nChat ID <code>$targetId</code> has been restored to normal AI Chat.");
        }
    } else {
        sendMessage($chat_id, "❌ <b>User Not Found!</b>\nThis Chat ID does not exist in the database.");
    }
    exit;
}
// --- END TARGET COMMAND LOGIC ---

if (preg_match('/^\/(setowner|setadmin|setnormal)\s+(\d+)$/i', $text, $matches)) {
    if (!$isAbsoluteOwner) { sendMessage($chat_id, "❌ <b>Permission Denied.</b> Owners only."); exit; }
    $action = strtolower($matches[1]); $targetId = $matches[2]; $levelMap = ['setowner' => 1, 'setadmin' => 2, 'setnormal' => 4]; $newLevel = $levelMap[$action];
    $stmt = $conn->prepare("UPDATE users SET level = ? WHERE telegram_chat_id = ?"); $stmt->bind_param("is", $newLevel, $targetId); $stmt->execute();
    if ($stmt->affected_rows > 0) { sendMessage($chat_id, "✅ User <code>$targetId</code> updated to level $newLevel."); sendMessage($targetId, "🛡 <b>Role Update!</b>\nYour access level has been changed."); }
    else { sendMessage($chat_id, "❌ User not found."); }
    exit;
}

if (preg_match('/^\/customgen\s+(\d+)\s+(\d+)(?:\s+([\w-]+))?/i', $text, $matches)) {
    $hours = (int)$matches[1]; $devices = (int)$matches[2]; $customPrefix = isset($matches[3]) ? substr($matches[3], 0, 15) : 'NONE'; 
    if ($hours < 1 || $devices < 1) { sendMessage($chat_id, "❌ <b>Invalid format!</b>\nUsage: <code>/customgen &lt;hours&gt; &lt;devices&gt; [custom_key]</code>"); exit; }
    $basePrice = isset($prices[$hours]) ? $prices[$hours] : (($hours / 24) * 150); $totalCost = $basePrice * $devices;
    
    if ((float)$userData['saldo'] < (float)$totalCost) {
        sendMessage($chat_id, __("no_bal", $ULANG, ['cost' => $totalCost])); exit;
    }
    
    $kb = ['inline_keyboard' => [[['text' => __('btn_confirm', $ULANG), 'callback_data' => "cgen_{$hours}_{$devices}_{$customPrefix}"]], [['text' => __('btn_cancel', $ULANG), 'callback_data' => 'cancel_gen']]]];
    $msg = __("step3", $ULANG, ['dur' => $hours, 'dev' => $devices, 'cost' => $totalCost, 'bal' => $userData['saldo']]);
    sendMessage($chat_id, $msg, $message_id, $kb); exit;
}

if (strpos($text, "/start") === 0) {
    $refLink = "https://t.me/$botUsername?start=" . $from_id;
    
    $kb = ['inline_keyboard' => [
        [['text' => __('btn_info', $ULANG), 'callback_data' => 'my_info'], ['text' => __('btn_gen', $ULANG), 'callback_data' => 'buy_key_menu']],
        [['text' => __('btn_free', $ULANG), 'callback_data' => 'claim_free'], ['text' => __('btn_my_keys', $ULANG), 'callback_data' => 'my_keys_list']],
        [['text' => __('btn_ref', $ULANG), 'callback_data' => 'claim_ref'], ['text' => __('btn_lang', $ULANG), 'callback_data' => 'change_lang_menu']],
        // GAME BUTTON
        [['text' => '🎮 Game', 'url' => 'https://t.me/OneCoreEngine']]
    ]];
    if ($isAdmin || $isAbsoluteOwner) $kb['inline_keyboard'][] = [['text' => '🛡 Admin Panel', 'callback_data' => 'admin_main']];
    sendMessage($chat_id, __("welcome", $ULANG, ['name' => $userData['username'], 'link' => $refLink]), $message_id, $kb);
    exit;
}

// --- NEW FEATURE: ADVANCED MEDIA/TEXT BROADCAST COMMAND (/bc) ---
// Button menu guide user to use this command as a reply to any media.
if ($isAbsoluteOwner && $text === '/bc' && isset($update['message']['reply_to_message'])) {
    $targetMsgId = $update['message']['reply_to_message']['message_id'];
    $fromChatId = $chat_id;

    sendMessage($chat_id, "⏳ <b>Broadcast processing started...</b>");
    exit;
    
    $bQuery = $conn->query("SELECT telegram_chat_id FROM users");
    exit;
    $success = 0;
    $failed = 0;
    
    while($bRow = $bQuery->fetch_assoc()) {
        $uid = $bRow['telegram_chat_id'];
        // Telegram copyMessage API copies Text, Photo, Video perfectly
        $res = tgRequest('copyMessage', [
            'chat_id' => $uid,
            'from_chat_id' => $fromChatId,
            'message_id' => $targetMsgId
        ]);
        
        if (isset($res['ok']) && $res['ok']) {
            $success++;
        } else {
            $failed++;
        }
    }
    
    sendMessage($chat_id, "✅ <b>Broadcast Complete!</b>\n\n🟢 Success: $success\n🔴 Failed: $failed");
    exit;
}


// (Legacy text broadcast fallback)
if ($isAbsoluteOwner && preg_match('/^\/broadcast\s+(.+)$/is', $text, $matches)) {
    $broadcastMessage = $matches[1];
    $bQuery = $conn->query("SELECT telegram_chat_id FROM users");
    $count = 0;
    while($bRow = $bQuery->fetch_assoc()) {
        sendMessage($bRow['telegram_chat_id'], "📢 <b>Admin Broadcast:</b>\n\n" . $broadcastMessage);
        $count++;
    }
    sendMessage($chat_id, "✅ <b>Text Broadcast sent successfully to $count users.</b>\n\n(Tip: You can now use the 'Broadcast' button in Admin Panel to send Photos/Media too!)");
    exit;
}

// TOTAL USERS COMMAND
if ($isAbsoluteOwner && $text === '/users') {
    $totU = $conn->query("SELECT count(*) as c FROM users")->fetch_assoc()['c'];
    sendMessage($chat_id, "👥 <b>Total Users in Database:</b> $totU");
    exit;
}

// SPECIFIC USER MSG WITH JSON & MULTI-API SYSTEM
if ($isAbsoluteOwner && preg_match('/^\/sendmsg\s+(\d+)$/i', $text, $matches)) {
    $targetChatId = $matches[1];
    $jsonFile = 'Gmessages.json';
    $randomMsg = "Hello! Important update for you.";
    
    if (file_exists($jsonFile)) {
        $msgs = json_decode(file_get_contents($jsonFile), true);
        if (is_array($msgs) && count($msgs) > 0) {
            $randomMsg = $msgs[array_rand($msgs)];
        }
    }
    
    $aiPrompt = "Enhance this message to sound very friendly, engaging, and professional for a bot user. Use simple Hinglish or English. Do not add conversational filler, just return the exact message to be sent. Here is the message: '$randomMsg'";
    
    $groqUrl = "https://api.groq.com/openai/v1/chat/completions";
    $postData = json_encode([
        "model" => "llama-3.1-8b-instant",
        "messages" => [
            ["role" => "system", "content" => "You are an AI that refines messages for users in friendly Hinglish."],
            ["role" => "user", "content" => $aiPrompt]
        ],
        "max_tokens" => 150
    ]);
    
    // Read API Keys DIRECTLY FROM ARRAY with Random Rotation logic
    global $defaultApiKeys;
    $keysArray = $defaultApiKeys; // No json load, use array directly
    shuffle($keysArray); 
    
    $aiEnhancedText = $randomMsg; 
    
    if (is_array($keysArray) && count($keysArray) > 0) {
        $maxAttempts = min(5, count($keysArray)); // Max 5 random retries
        $attempts = 0;

        while ($attempts < $maxAttempts && count($keysArray) > 0) {
            $apiKey = array_shift($keysArray); // Random shuffled array se uthao
            $attempts++;

            $ch = curl_init($groqUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . trim($apiKey), "Content-Type: application/json"]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            
            $res = curl_exec($ch); 
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($res && $httpCode == 200) {
                $dec = json_decode($res, true);
                if (isset($dec['choices'][0]['message']['content'])) {
                    $aiEnhancedText = trim($dec['choices'][0]['message']['content']);
                    break; // Success! Loop break karo
                }
            } else {
                continue; // Error aayi, skip to next random key
            }
        }
    }
    
    $respTarget = sendMessage($targetChatId, "📨 <b>Message from Admin:</b>\n\n" . $aiEnhancedText);
    
    if (isset($respTarget['ok']) && $respTarget['ok']) {
        sendMessage($chat_id, "✅ <b>Message successfully sent to $targetChatId:</b>\n\n$aiEnhancedText");
    } else {
        sendMessage($chat_id, "❌ <b>Failed to send message.</b> User might have blocked the bot or chat ID is wrong.");
    }
    exit;
}

if ($text == "/info" || preg_match('/^\/gen/i', $text)) {
    sendMessage($chat_id, "⚠️ <b>Commands disabled!</b>\nUse buttons / बटन का उपयोग करें", $message_id); exit;
}
?>