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

// GROQ API KEY - ⚠️ CHANGE THIS SOON FOR SECURITY!
$groqApiKey = getenv("GROQ_API_KEY") ?: ($_SERVER["GROQ_API_KEY"] ?? "");

// Database Connection
$host = "localhost";
$user = "REMOVED_DB_USER";
$pass = "REMOVED_DB_USER";
$dbname = "REMOVED_DB_USER";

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

// Ensure AI Mode column exists
$checkAIMode = $conn->query("SHOW COLUMNS FROM user_bot_stats LIKE 'ai_mode'");
if ($checkAIMode && $checkAIMode->num_rows == 0) { 
    $conn->query("ALTER TABLE user_bot_stats ADD COLUMN ai_mode TINYINT(1) DEFAULT 0"); 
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
        'btn_free' => '🎁 Claim Weekly Free Key',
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
        'cooldown' => "⏳ <b>Free Key Cooldown Active</b>\n\nNext free key available in:\n<b>{rem}</b>",
        'free_success' => "🎁 <b>Free Key Generated!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>Next free key in 7 days.</i>",
        'ref_claim' => "🤝 <b>Referral Reward Claimed!</b>\n\n🔑 <b>Key:</b> <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>1 Credit deducted.</i>",
        'locked' => "❌ <b>Bot is currently locked!</b>\nOnly Admins and Owners can access right now.",
        'banned' => "❌ <b>Account Banned!</b>\nYour account has been blocked.",
        'first_key' => "🎉 <b>Welcome to the bot!</b>\n\n🎁 <b>Here is your First-Time Free Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours | 📱 1 Device\n\n<i>Your next free key will be available in 7 days.</i>"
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
        'step2' => "📱 <b>स्टेप 2: डिवाइस चुनें</b>\n\nआप <b>{dur} घंटे</b> के लिए कितने डिवाइस को अनुमति देना चाहते हैं?",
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
        'first_key' => "🎉 <b>बॉट में आपका स्वागत है!</b>\n\n🎁 <b>ये रही आपकी पहली फ्री Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>समय:</b> 24 घंटे | 📱 1 डिवाइस\n\n<i>आपकी अगली फ्री Key 7 दिन बाद मिलेगी।</i>"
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
        'first_key' => "🎉 <b>Bot mein aapka swagat hai!</b>\n\n🎁 <b>Ye rahi aapki First-Time Free Key:</b>\n🔑 <code>{key}</code>\n⏱ <b>Duration:</b> 24 Hours | 📱 1 Device\n\n<i>Aapki agli free key 7 din baad milegi.</i>"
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

// --- GROQ AI CHAT AGENT ---
function askGroqAI($userText, $userBal, $userRefCredits, $userLang) {
    global $groqApiKey;
    $url = "https://api.groq.com/openai/v1/chat/completions";
    
    // Smart System Prompt
    $systemPrompt = "You are a helpful Telegram bot assistant for a gaming license key store. 
    User's preferred language is '$userLang'. Reply primarily in this language (English, Hindi, or Hinglish).
    IMPORTANT USER INFO: Current balance is ₹{$userBal}. Referral credits: {$userRefCredits}.
    Prices: 24 hours (1 day) = 150 INR per device. 72 hours (3 days) = 350 INR. 7 Days = 600 INR. 30 Days = 1200 INR. (Multiply by number of devices).
    
    CRITICAL RULES:
    1. If the user asks to BUY or GENERATE a key, you MUST output this exact secret code somewhere in your response: %%GEN_KEY:HOURS:DEVICES%%
       Example: If user asks for 5 devices for 24 hours, output: %%GEN_KEY:24:5%%
    2. If the user asks to claim a REFERRAL key (using their credits), output: %%CLAIM_REF%%
    3. If their balance is lower than the required cost, tell them nicely they don't have enough balance and state the cost. Do NOT output the %%GEN_KEY%% tag if you know they cannot afford it.
    4. Never explain what the %% codes are to the user.";

    $data = [
        "model" => "llama-3.1-8b-instant", // ⚠️ UPDATED TO NEW GROQ MODEL
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $userText]
        ],
        "temperature" => 0.7, 
        "max_tokens" => 300
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $groqApiKey, "Content-Type: application/json"]);
    
    // Bypass strict SSL & set clear timeouts to prevent hanging
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 15); 
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        return "❌ cURL System Error: " . $curlError . "\n(Bhai, lagta hai hosting server outbound requests block kar raha hai ya timeout ho gaya.)";
    }

    $result = json_decode($response, true);
    
    if ($httpCode == 200 && isset($result['choices'][0]['message']['content'])) {
        return trim($result['choices'][0]['message']['content']);
    } else {
        $apiErrorMsg = isset($result['error']['message']) ? $result['error']['message'] : $response;
        return "❌ API Error (Code $httpCode): " . $apiErrorMsg . "\n\n(Groq API check karo.)";
    }
}

// ==========================================
// 4. READ TELEGRAM WEBHOOK DATA
// ==========================================
$update = json_decode(file_get_contents("php://input"), true);
if (!$update) exit;

$chat_id = null; $from_id = null; $message_id = null; $text = null; $username = 'Unknown'; $is_callback = false; $callback_data = null; $callback_id = null;

if (isset($update['message'])) {
    $chat_id = (string)$update['message']['chat']['id']; $from_id = (string)$update['message']['from']['id']; $message_id = $update['message']['message_id'];
    $text = trim($update['message']['text'] ?? ''); $username = $update['message']['from']['username'] ?? $update['message']['from']['first_name'];
} elseif (isset($update['callback_query'])) {
    $is_callback = true; $chat_id = (string)$update['callback_query']['message']['chat']['id']; $from_id = (string)$update['callback_query']['from']['id'];
    $message_id = $update['callback_query']['message']['message_id']; $callback_data = $update['callback_query']['data']; $callback_id = $update['callback_query']['id'];
    $username = $update['callback_query']['from']['username'] ?? $update['callback_query']['from']['first_name'];
} else { exit; }

// ==========================================
// 5. AUTHENTICATION & REGISTRATION
// ==========================================
$stmt = $conn->prepare("SELECT u.*, s.referral_credits, s.total_referrals, s.last_free_claim, s.ai_mode FROM users u LEFT JOIN user_bot_stats s ON u.id_users = s.user_id WHERE u.telegram_chat_id = ? LIMIT 1");
$stmt->bind_param("s", $chat_id); $stmt->execute(); $userData = $stmt->get_result()->fetch_assoc(); $stmt->close();

$isOwner = ($userData && $userData['level'] == 1);
$isAdmin = ($userData && $userData['level'] <= 2);

if ($userData && $settings['access_mode'] === 'OFF' && !$isAdmin) {
    $l = $userData['language'] ?? 'en';
    if ($is_callback) answerCallback($callback_id, __("locked", $l), true);
    else sendMessage($chat_id, __("locked", $l), $message_id);
    exit;
}

// Auto-Register Logic
if (!$userData) {
    if ($settings['access_mode'] === 'OFF') { exit; }

    $stmt = $conn->prepare("INSERT INTO users (username, telegram_chat_id, saldo, level, status, language) VALUES (?, ?, 0, 4, 1, 'pending')");
    $tempName = "TG_" . substr($chat_id, -6);
    $stmt->bind_param("ss", $tempName, $chat_id); $stmt->execute(); $newUserId = $stmt->insert_id; $stmt->close();
    $conn->query("INSERT IGNORE INTO user_bot_stats (user_id, referral_credits, total_referrals, ai_mode) VALUES ($newUserId, 0, 0, 0)");

    if (!$is_callback && preg_match('/^\/start\s+(\d+)$/', $text, $matches)) {
        $referrer_chat_id = $matches[1];
        if ($referrer_chat_id != $chat_id) {
            $refStmt = $conn->query("SELECT id_users FROM users WHERE telegram_chat_id = '$referrer_chat_id' LIMIT 1");
            if ($refStmt && $refRow = $refStmt->fetch_assoc()) {
                $conn->query("UPDATE user_bot_stats SET referred_by = {$refRow['id_users']} WHERE user_id = $newUserId");
            }
        }
    }

    $stmt = $conn->prepare("SELECT u.*, s.referral_credits, s.total_referrals, s.last_free_claim, s.ai_mode FROM users u LEFT JOIN user_bot_stats s ON u.id_users = s.user_id WHERE u.id_users = ?");
    $stmt->bind_param("i", $newUserId); $stmt->execute(); $userData = $stmt->get_result()->fetch_assoc();
}

if ($userData['status'] != 1 && !$isOwner) {
    $l = $userData['language'] ?? 'en';
    sendMessage($chat_id, __("banned", $l)); exit;
}

// Language Setup
if ($userData['language'] == 'pending') {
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
                        sendMessage($rRow['telegram_chat_id'], "🎉 <b>Referral Success!</b>\n👤 A new user joined via your link.\n🎁 <b>Reward Added:</b> +1 Day Credit");
                    }
                }
            }
        }
        $callback_data = 'back_to_main';
    } else {
        $kb = ['inline_keyboard' => [
            [['text' => '🇬🇧 English', 'callback_data' => 'setlang_en']],
            [['text' => '🇮🇳 हिंदी', 'callback_data' => 'setlang_hi']],
            [['text' => '🗣️ Hinglish', 'callback_data' => 'setlang_hinglish']]
        ]];
        if ($is_callback) editMessage($chat_id, $message_id, "🌐 <b>Please select your language / कृपया अपनी भाषा चुनें / Apni language select karein:</b>", $kb);
        else sendMessage($chat_id, "🌐 <b>Please select your language / कृपया अपनी भाषा चुनें / Apni language select karein:</b>", $message_id, $kb);
        exit;
    }
}
$ULANG = $userData['language'];

// ==========================================
// 6. AI CHAT HANDLER (TEXT MESSAGES)
// ==========================================
if (!$is_callback && $text && strpos($text, "/") !== 0) {
    if ($userData['ai_mode'] == 1) {
        tgRequest('sendChatAction', ['chat_id' => $chat_id, 'action' => 'typing']);
        
        $aiResponse = askGroqAI($text, $userData['saldo'], $userData['referral_credits'], $ULANG);
        
        // INTERCEPT: AI requested a Key Generation
        if (preg_match('/%%GEN_KEY:(\d+):(\d+)%%/', $aiResponse, $matches)) {
            $hours = (int)$matches[1];
            $devices = (int)$matches[2];
            
            $basePrice = isset($prices[$hours]) ? $prices[$hours] : (($hours / 24) * 150);
            $totalCost = $basePrice * $devices;
            
            // Re-verify balance on PHP side just in case AI messes up
            if ($userData['saldo'] < $totalCost) {
                $err = str_replace($matches[0], "", $aiResponse); // Remove tag
                if (trim($err) == "") $err = "Aapka balance kam hai. ₹$totalCost chahiye!";
                sendMessage($chat_id, "🤖 " . trim($err));
                exit;
            }
            
            $license = "AI-" . generateRandomKey(10);
            $conn->begin_transaction();
            try {
                $newBalance = $userData['saldo'] - $totalCost;
                $conn->query("UPDATE users SET saldo = $newBalance WHERE id_users = {$userData['id_users']}");
                $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$license', $hours, $devices, 'AI_AGENT', {$userData['id_users']})");
                $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'AI_GEN', '$license', $hours, $totalCost)");
                $conn->commit();
                
                $msgText = str_replace($matches[0], "", $aiResponse); 
                $msg = "🤖 " . trim($msgText) . "\n\n✅ <b>Key Successfully Generated!</b>\n🔑 <b>Key:</b> <code>$license</code>\n⏱ <b>Duration:</b> $hours Hours\n📱 <b>Devices:</b> $devices\n💰 <b>Cost:</b> ₹$totalCost\n💳 <b>Remaining Bal:</b> ₹$newBalance";
                sendMessage($chat_id, $msg);
            } catch (Exception $e) {
                $conn->rollback();
                sendMessage($chat_id, "🤖 Oops, system error aa gaya key banate waqt.");
            }
            exit;
        } 
        // INTERCEPT: AI requested Referral Claim
        elseif (strpos($aiResponse, '%%CLAIM_REF%%') !== false) {
            if ($userData['referral_credits'] < 1) {
                $err = str_replace('%%CLAIM_REF%%', "", $aiResponse);
                if (trim($err) == "") $err = "Aapke paas referral credits nahi hain!";
                sendMessage($chat_id, "🤖 " . trim($err));
                exit;
            }
            
            $key = "TgFreeRef+" . generateRandomKey(7); 
            $conn->query("UPDATE user_bot_stats SET referral_credits = referral_credits - 1 WHERE user_id = {$userData['id_users']}");
            $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$key', 24, 1, 'AI_AGENT', {$userData['id_users']})");
            $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'REFERRAL', '$key', 24, 0)");
            
            $msgText = str_replace('%%CLAIM_REF%%', "", $aiResponse);
            $msg = "🤖 " . trim($msgText) . "\n\n🤝 <b>Referral Reward Claimed!</b>\n🔑 <b>Key:</b> <code>$key</code>\n⏱ <b>Duration:</b> 24 Hours\n📱 <b>Devices:</b> 1\n\n<i>1 Credit deducted.</i>";
            sendMessage($chat_id, $msg);
            exit;
        }
        
        // NORMAL CHAT
        sendMessage($chat_id, "🤖 " . $aiResponse);
        exit;
    } else {
        sendMessage($chat_id, "❌ <b>AI Mode is OFF.</b>\nPlease use the menu buttons or turn on AI Mode from /start menu.");
        exit;
    }
}

// ==========================================
// 7. CALLBACK QUERY HANDLER
// ==========================================
if ($is_callback) {
    
    // LANGUAGE CHANGE
    if ($callback_data == 'change_lang_menu') {
        $kb = ['inline_keyboard' => [
            [['text' => '🇬🇧 English', 'callback_data' => 'updatelang_en']],
            [['text' => '🇮🇳 हिंदी', 'callback_data' => 'updatelang_hi']],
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
        $refLink = "https://t.me/$botUsername?start=" . $chat_id;
        $welcome = __("welcome", $ULANG, ['name' => $userData['username'], 'link' => $refLink]);
        $aiStatus = ($userData['ai_mode'] == 1) ? '🟢 ON' : '🔴 OFF';
        
        $kb = ['inline_keyboard' => [
            [['text' => __('btn_info', $ULANG), 'callback_data' => 'my_info'], ['text' => __('btn_gen', $ULANG), 'callback_data' => 'buy_key_menu']],
            [['text' => __('btn_free', $ULANG), 'callback_data' => 'claim_free']],
            [['text' => __('btn_ref', $ULANG), 'callback_data' => 'claim_ref']],
            [['text' => __('btn_lang', $ULANG), 'callback_data' => 'change_lang_menu'], ['text' => "🤖 AI Chat Mode: $aiStatus", 'callback_data' => 'toggle_ai_mode']]
        ]];
        if ($isAdmin) $kb['inline_keyboard'][] = [['text' => '🛡 Admin Panel', 'callback_data' => 'admin_main']];
        
        editMessage($chat_id, $message_id, $welcome, $kb); exit;
    }

    // AI TOGGLE
    if ($callback_data == 'toggle_ai_mode') {
        $newMode = ($userData['ai_mode'] == 1) ? 0 : 1;
        $conn->query("UPDATE user_bot_stats SET ai_mode = $newMode WHERE user_id = {$userData['id_users']}");
        $userData['ai_mode'] = $newMode;
        $statusText = ($newMode == 1) ? "AI Chat ON! Type a message." : "AI Chat OFF.";
        answerCallback($callback_id, $statusText, true);
        
        $aiStatus = ($newMode == 1) ? '🟢 ON' : '🔴 OFF';
        $refLink = "https://t.me/$botUsername?start=" . $chat_id;
        $kb = ['inline_keyboard' => [
            [['text' => __('btn_info', $ULANG), 'callback_data' => 'my_info'], ['text' => __('btn_gen', $ULANG), 'callback_data' => 'buy_key_menu']],
            [['text' => __('btn_free', $ULANG), 'callback_data' => 'claim_free']],
            [['text' => __('btn_ref', $ULANG), 'callback_data' => 'claim_ref']],
            [['text' => __('btn_lang', $ULANG), 'callback_data' => 'change_lang_menu'], ['text' => "🤖 AI Chat Mode: $aiStatus", 'callback_data' => 'toggle_ai_mode']]
        ]];
        if ($isAdmin) $kb['inline_keyboard'][] = [['text' => '🛡 Admin Panel', 'callback_data' => 'admin_main']];
        tgRequest('editMessageReplyMarkup', ['chat_id' => $chat_id, 'message_id' => $message_id, 'reply_markup' => json_encode($kb)]);
        exit;
    }

    // USER INFO
    if ($callback_data == 'my_info') {
        $statStmt = $conn->query("SELECT referral_credits, total_referrals FROM user_bot_stats WHERE user_id = {$userData['id_users']} LIMIT 1")->fetch_assoc();
        $info = __("info_txt", $ULANG, ['name' => $userData['username'], 'chatid' => $chat_id, 'bal' => $userData['saldo'], 'refs' => $statStmt['total_referrals'], 'creds' => $statStmt['referral_credits']]);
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

        if ($userData['saldo'] < $totalCost) {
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

        if ($userData['saldo'] < $totalCost) {
            answerCallback($callback_id, __("no_bal", $ULANG, ['cost' => $totalCost]), true); exit;
        }

        $license = ($customPrefix !== 'NONE') ? $customPrefix . "-" . generateRandomKey(10) : generateRandomKey(15);
        $conn->begin_transaction();
        try {
            $newBalance = $userData['saldo'] - $totalCost;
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
        if ($statStmt['referral_credits'] < 1) { answerCallback($callback_id, "❌ Not enough credits", true); exit; }
        
        $key = "TgFreekey+" . generateRandomKey(7); 
        $conn->query("UPDATE user_bot_stats SET referral_credits = referral_credits - 1 WHERE user_id = {$userData['id_users']}");
        $conn->query("INSERT INTO keys_code (game, user_key, duration, max_devices, registrator, admin_id) VALUES ('$defaultGame', '$key', 24, 1, '{$userData['username']}', {$userData['id_users']})");
        $conn->query("INSERT INTO key_generation_log (user_id, username, key_type, generated_key, duration, cost) VALUES ({$userData['id_users']}, '{$userData['username']}', 'REFERRAL', '$key', 24, 0)");
        
        answerCallback($callback_id, "✅");
        editMessage($chat_id, $message_id, __("ref_claim", $ULANG, ['key' => $key]), ['inline_keyboard' => [[['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]]);
        exit;
    }

    // ADMIN PANEL
    if ($isAdmin) {
        if ($callback_data == 'admin_main') {
            $kb = ['inline_keyboard' => [[['text' => '⚙️ Settings', 'callback_data' => 'admin_settings'], ['text' => '📊 Statistics', 'callback_data' => 'admin_stats']], [['text' => __('btn_back', $ULANG), 'callback_data' => 'back_to_main']]]];
            editMessage($chat_id, $message_id, "🛡 <b>Admin Control Panel</b>\nSelect an option below:", $kb); exit;
        }
        if ($callback_data == 'admin_settings') {
            $am = $settings['access_mode'] === 'ON' ? '🟢 ON' : '🔴 OFF';
            $kb = ['inline_keyboard' => [[['text' => "Access Mode: $am", 'callback_data' => 'toggle_am']], [['text' => __('btn_back', $ULANG), 'callback_data' => 'admin_main']]]];
            editMessage($chat_id, $message_id, "⚙️ <b>Bot Settings</b>\nClick to toggle settings.", $kb); exit;
        }
        if ($callback_data == 'toggle_am' && $isOwner) {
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
if (preg_match('/^\/(setowner|setadmin|setnormal)\s+(\d+)$/i', $text, $matches)) {
    if (!$isOwner) { sendMessage($chat_id, "❌ <b>Permission Denied.</b> Owners only."); exit; }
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
    
    if ($userData['saldo'] < $totalCost) {
        sendMessage($chat_id, __("no_bal", $ULANG, ['cost' => $totalCost])); exit;
    }
    
    $kb = ['inline_keyboard' => [[['text' => __('btn_confirm', $ULANG), 'callback_data' => "cgen_{$hours}_{$devices}_{$customPrefix}"]], [['text' => __('btn_cancel', $ULANG), 'callback_data' => 'cancel_gen']]]];
    $msg = __("step3", $ULANG, ['dur' => $hours, 'dev' => $devices, 'cost' => $totalCost, 'bal' => $userData['saldo']]);
    sendMessage($chat_id, $msg, $message_id, $kb); exit;
}

if (strpos($text, "/start") === 0) {
    $refLink = "https://t.me/$botUsername?start=" . $chat_id;
    $aiStatus = ($userData['ai_mode'] == 1) ? '🟢 ON' : '🔴 OFF';
    
    $kb = ['inline_keyboard' => [
        [['text' => __('btn_info', $ULANG), 'callback_data' => 'my_info'], ['text' => __('btn_gen', $ULANG), 'callback_data' => 'buy_key_menu']],
        [['text' => __('btn_free', $ULANG), 'callback_data' => 'claim_free']],
        [['text' => __('btn_ref', $ULANG), 'callback_data' => 'claim_ref']],
        [['text' => __('btn_lang', $ULANG), 'callback_data' => 'change_lang_menu'], ['text' => "🤖 AI Chat Mode: $aiStatus", 'callback_data' => 'toggle_ai_mode']]
    ]];
    if ($isAdmin) $kb['inline_keyboard'][] = [['text' => '🛡 Admin Panel', 'callback_data' => 'admin_main']];
    sendMessage($chat_id, __("welcome", $ULANG, ['name' => $userData['username'], 'link' => $refLink]), $message_id, $kb);
    exit;
}

if ($text == "/info" || preg_match('/^\/gen/i', $text)) {
    sendMessage($chat_id, "⚠️ <b>Commands disabled!</b>\nUse buttons / बटन का उपयोग करें", $message_id); exit;
}

// Fallback message for text commands if AI mode is OFF
if (!$is_callback && $text && strpos($text, "/") !== 0) {
    sendMessage($chat_id, "❌ <b>Unknown Action!</b>\nType /start to open the menu. Turn ON '🤖 AI Chat Mode' to talk to the AI agent.", $message_id);
}
?>