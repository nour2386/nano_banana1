<?php
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');
set_time_limit(300);
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
$VIPCODE3 = '8431017329:AAFKGbangiBk7txy965cMPusBTrPtrEXd-M'; #توكنك
$ph = 'https://t.me/Z_O_Z_0o0/25';
$nhnh = 'CAACAgIAAxkBAAIMcmjDndyMvCb2OBQhIGobGVZU4f6JAAK0IwACmEspSN65vs0qW-TZNgQ'; #ملصق التحميل
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
function zeco($method, $datas = []) {
    global $VIPCODE3;
    $url = "https://api.telegram.org/bot{$VIPCODE3}/{$method}";
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $datas,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $res = curl_exec($ch);
    $curl_err = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200 || $curl_err) {
        $e = new Exception();
        $trace = $e->getTrace();
        $caller = $trace[1] ?? $trace[0] ?? [];
        $line = $caller['line'] ?? 'unknown';
        $file = basename($caller['file'] ?? 'unknown');
        $log = "[".date('Y-m-d H:i:s')."] {$file}:{$line} - {$method} - HTTP:{$http_code} - CURL:{$curl_err} - RESP:{$res}\n";
        file_put_contents('debug.log', $log, FILE_APPEND);
    }
    return json_decode($res, true);
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
$zecora = 'https://zecora0.serv00.net/ai/NanoBanana.php';
if (!file_exists('data')) mkdir('data', 0755, true); 
$update = json_decode(file_get_contents("php://input"), true); 
$ms = $update['message'] ?? null; 
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
$cacac = $update['callback_query'] ?? null; 
$cacac1 = $ms['chat']['id'] ?? $cacac['message']['chat']['id'] ?? null; 
$cacac2 = $ms['from']['id'] ?? $cacac['from']['id'] ?? null; 
$cacac3 = $ms['message_id'] ?? $cacac['message']['message_id'] ?? null; 
$cacac4 = $ms['text'] ?? null; 
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
$cacac5 = $cacac['data'] ?? null; 
$cacac6 = $ms['photo'] ?? null; 
$cacac7 = $cacac['id'] ?? null; 
$cacas = $ms['from']['first_name'] ?? $cacac['from']['first_name'] ?? 'المستخدم'; 
$s = "<a href='tg://user?id={$cacac2}'>{$cacas}</a>"; 
if (!$cacac2) exit; 
$cacac8 = "data/{$cacac2}.json"; 
$cacac9 = file_exists($cacac8) ? json_decode(file_get_contents($cacac8), true) : [];
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac4) && $cacac4 == "/start") {
    if (file_exists($cacac8)) unlink($cacac8);
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    $zez = "<b>Hi $s :)</b>\n<blockquote><tg-spoiler>\nI'm NanoBanana Bot, your AI-powered image companion. I transform your words into unique visuals and help you edit existing images with creative precision.</tg-spoiler>\n\n#Note: Better descriptions = Better results</blockquote>\n<b>Start now...</b>";
    zeco('sendPhoto', ['chat_id' => $cacac1, 'photo' => $ph, 'caption' => $zez, 'parse_mode' => 'HTML', 'has_spoiler' => true, 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Create image •', 'callback_data' => 'zecoraX'],['text' => '• Edit image •', 'callback_data' => 'zecoraV']]]])]);
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac5) && $cacac5 == 'back') {
    $zez = "<b>Hi $s :)</b>\n<blockquote><tg-spoiler>\nI'm NanoBanana Bot, your AI-powered image companion. I transform your words into unique visuals and help you edit existing images with creative precision.</tg-spoiler>\n\n#Note: Better descriptions = Better results</blockquote>\n<b>Start now...</b>";
    $kz = ['inline_keyboard' => [[['text' => '• Create image •', 'callback_data' => 'zecoraX'],['text' => '• Edit image •', 'callback_data' => 'zecoraV']]]];
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    $zc = zeco('editMessageCaption', ['chat_id' => $cacac1, 'message_id' => $cacac3, 'caption' => $zez, 'parse_mode' => 'HTML', 'reply_markup' => json_encode($kz)]);
    if (!$zc || (isset($zc['ok']) && !$zc['ok'])) { 
        zeco('deleteMessage', ['chat_id' => $cacac1, 'message_id' => $cacac3]); 
        zeco('sendPhoto', ['chat_id' => $cacac1, 'photo' => $ph, 'caption' => $zez, 'parse_mode' => 'HTML', 'has_spoiler' => true, 'reply_markup' => json_encode($kz)]); 
    }
    if (file_exists($cacac8)) unlink($cacac8);
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac5) && ($cacac5 === 'zecoraX' || $cacac5 === 'zecoraV')) {
    $wew = ($cacac5 === 'zecoraX') ? 'create' : 'edit';
    $ghg = ($wew === 'create') ? '• Send the text to create your image 😊:' : '• Send the image you want to edit:';
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    zeco('editMessageCaption', ['chat_id' => $cacac1, 'message_id' => $cacac3, 'caption' => $ghg, 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]);
    $cacac9 = ['ghg' => $wew, 'image' => null];
    file_put_contents($cacac8, json_encode($cacac9));
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac9['ghg']) && $cacac9['ghg'] === 'create' && isset($cacac4) && $cacac4 !== '/start') {
    $st = zeco('sendSticker', ['chat_id' => $cacac1, 'sticker' => $nhnh]); 
    $stid = $st['result']['message_id'] ?? null;
    $zecora2 = $zecora . '?text=' . urlencode($cacac4); 
    $ch = curl_init(); 
    curl_setopt_array($ch, [CURLOPT_URL => $zecora2, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 60, CURLOPT_SSL_VERIFYPEER => false]); 
    $zczco = curl_exec($ch); 
    $zczco2 = curl_getinfo($ch, CURLINFO_HTTP_CODE); 
    curl_close($ch);
    if ($stid) zeco('deleteMessage', ['chat_id' => $cacac1, 'message_id' => $stid]);
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    if ($zczco && $zczco2 == 200) { 
        $njnj = json_decode($zczco, true); 
        if (isset($njnj['success']) && $njnj['success'] && isset($njnj['url'])) { 
            $zez = "<b><blockquote>" . htmlspecialchars(substr($cacac4, 0, 1024)) . "</blockquote></b>"; 
            zeco('sendPhoto', ['chat_id' => $cacac1, 'photo' => $njnj['url'], 'caption' => $zez, 'parse_mode' => 'HTML', 'has_spoiler' => true, 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
        } else { 
            $error = isset($njnj['error']) ? $njnj['error'] : 'Unknown error'; 
            zeco('sendMessage', ['chat_id' => $cacac1, 'text' => "*• Sorry, an error occurred: {$error} •*", 'parse_mode' => 'markdown', 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
        } 
    } else { 
        zeco('sendMessage', ['chat_id' => $cacac1, 'text' => "*• Sorry, no response from the server. HTTP Code: {$zczco2} •*", 'parse_mode' => 'markdown', 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
    }
    if (file_exists($cacac8)) unlink($cacac8);
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac9['ghg']) && $cacac9['ghg'] === 'edit' && $cacac6 && !isset($cacac9['image'])) {
    $trtr = end($cacac6)['file_id'];
    $trtrtrt = zeco('getFile', ['file_id' => $trtr]);
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    if (isset($trtrtrt['ok']) && $trtrtrt['ok'] && isset($trtrtrt['result']['file_path'])) { 
        $link = 'https://api.telegram.org/file/bot' . $VIPCODE3 . '/' . $trtrtrt['result']['file_path']; 
        $cacac9['image'] = $link; 
        file_put_contents($cacac8, json_encode($cacac9)); 
        zeco('sendMessage', ['chat_id' => $cacac1, 'text' => "*• Image received! Now send the text you want to edit it with:*", 'parse_mode' => 'markdown', 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
    }
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac9['ghg']) && $cacac9['ghg'] === 'edit' && isset($cacac4) && isset($cacac9['image'])) {
    $st = zeco('sendSticker', ['chat_id' => $cacac1, 'sticker' => $nhnh]);
    $ststst = $st['result']['message_id'] ?? null;
    $zecora2 = $zecora . '?text=' . urlencode($cacac4) . '&links=' . urlencode($cacac9['image']);
    $ch = curl_init(); 
    curl_setopt_array($ch, [CURLOPT_URL => $zecora2, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 120, CURLOPT_SSL_VERIFYPEER => false]); 
    $zczco = curl_exec($ch); 
    $zczco2 = curl_getinfo($ch, CURLINFO_HTTP_CODE); 
    curl_close($ch);
    if ($ststst) zeco('deleteMessage', ['chat_id' => $cacac1, 'message_id' => $ststst]);
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
    if ($zczco && $zczco2 == 200) { 
        $njnj = json_decode($zczco, true); 
        if (isset($njnj['success']) && $njnj['success'] && isset($njnj['url'])) { 
            $zez = "<b><blockquote>" . htmlspecialchars(substr($cacac4, 0, 1024)) . "</blockquote></b>"; 
            zeco('sendPhoto', ['chat_id' => $cacac1, 'photo' => $njnj['url'], 'caption' => $zez, 'parse_mode' => 'HTML', 'has_spoiler' => true, 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
        } else { 
            $error = isset($njnj['error']) ? $njnj['error'] : 'Unknown error'; 
            zeco('sendMessage', ['chat_id' => $cacac1, 'text' => "*• Sorry, an error occurred: {$error} •*", 'parse_mode' => 'markdown', 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
        } 
    } else { 
        zeco('sendMessage', ['chat_id' => $cacac1, 'text' => "*• Sorry, no response from the server. HTTP Code: {$zczco2} •*", 'parse_mode' => 'markdown', 'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Back •', 'callback_data' => 'back']]]])]); 
    }
    if (file_exists($cacac8)) unlink($cacac8);
    exit;
}
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#
if (isset($cacac4) && $cacac4 !== '/start') {
    zeco('sendMessage', [
        'chat_id' => $cacac1,
        'text' => "<b>• Hello friend, start the bot and enjoy your time ✨</b>",
        'parse_mode' => 'HTML',
        'reply_markup' => json_encode(['inline_keyboard' => [[['text' => '• Start •', 'callback_data' => 'back']]]])
    ]);
    exit;
}
?>
#غير الحقوق واثبت انك فاشل اذا تريد تنقل اذكر اسمي او اسم قناتي #

#====================#
#CH : @VIPCODE3 
#DEV : @ZecoAI
#====================#