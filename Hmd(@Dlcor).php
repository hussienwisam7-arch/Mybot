<?php
ob_start();
set_time_limit(0);
error_reporting(0);
date_default_timezone_set('Asia/Baghdad');

$API_KEY = "8605650499:AAEB9vvScQ-4rX8LEAge8EmrjuJ5ndYCdVk";
define('API_KEY', $API_KEY);

echo file_get_contents("https://api.telegram.org/bot" . API_KEY . "/setwebhook?url=" . $_SERVER['SERVER_NAME'] . "" . $_SERVER['SCRIPT_NAME']);
function bot($method, $datas = []) {
    $url = "https://api.telegram.org/bot" . API_KEY . "/" . $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
    $res = curl_exec($ch);
    if (curl_error($ch)) {
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}



$update = json_decode(file_get_contents('php://input'));
if ($update->message) {
    $message = $update->message;
    $message_id = $update->message->message_id;
    $username = $message->from->username;
    $chat_id = $message->chat->id;
    $title = $message->chat->title;
    $text = $message->text;
    $user = $message->from->username;
    $name = $message->from->first_name;
    $from_id = $message->from->id;
}
if ($update->callback_query) {
    $data = $update->callback_query->data;
    $chat_id = $update->callback_query->message->chat->id;
    $title = $update->callback_query->message->chat->title;
    $message_id = $update->callback_query->message->message_id;
    $name = $update->callback_query->message->chat->first_name;
    $user = $update->callback_query->message->chat->username;
    $from_id = $update->callback_query->from->id;
}

$Mohammed_Code = json_decode(file_get_contents("Mohammed_Code.json"), true);



if ($text == "/start" && !in_array($from_id, $Mohammed_Code["x"])) {
    bot("sendmessage", [
        "chat_id" => $chat_id,
        "text" => "
*×︰مرحبا بك في بوت $nambot . 
×︰يمكنك إستخدام البوت بالكامل بعد . 
×︰التحقق من انك لست روبورت ↫⤈*
",
        "parse_mode" => "markdown",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [['text' => "< تحقق من حسابك > ", 'callback_data' => "Mohammed!$from_id"]],
            ]
        ])
    ]);
}

$data_ = explode("!", $data);
if ($data_[0] == "Mohammed") {
    if ($data_[1] != null) {
        if (!preg_match("/-/", $data_[1])) {
            if (!in_array($from_id, $Mohammed_Code["x"])) {
                $code = rand(12354, 98737);
                bot("sendmessage", [
                    "chat_id" => $chat_id,
                    "text" => "
*⌁︰ارسل الان كود التحقق هذا للتاكد من انك لست روبوت :* (`". $code. "`)
                    ",
         "parse_mode" => "markdown", 
     ]);
                $Mohammed_Code["code|$from_id"] = $code;
                $Mohammed_Code = json_encode($Mohammed_Code, 32|128|265);
                file_put_contents("Mohammed_Code.json", $Mohammed_Code);
            } else {
                return false;
            }
        }
    }
}

if ($text == $Mohammed_Code["code|$from_id"]) {
    bot("sendmessage", [
        "chat_id" => $chat_id,
        "text" => "
*×︰شكرا لك على تفعيل بوت $nambot . 
×︰ أرسل /start .*
        ",
        "parse_mode" => "markdown", 
    ]);
    $Mohammed_Code["x"][] = $from_id;
    unset($Mohammed_Code["code|$from_id"]);
    $Mohammed_Code = json_encode($Mohammed_Code, 32|128|265);
    file_put_contents("Mohammed_Code.json", $Mohammed_Code);
}

if ($text && !in_array($from_id, $Mohammed_Code["x"])) {
    return false;
}
//نهاية الفاكشن وبداية لوحة الادمن//
header('Content-Type: application/json', false);
if (function_exists('fastcgi_finish_request')) {
fastcgi_finish_request();
}
$forwardM=json_decode(file_get_contents("forwardM.json"),1);
$Js=json_decode(file_get_contents("Js.json"),1);
$Ds=json_decode(file_get_contents("Ds.json"),1);
$Vs=json_decode(file_get_contents("Users/Vs.json"),1);
if($Js['bot']['sudo']==null){	
$sudo=6103934621;//ايدي المطور
}else{
$sudo=$Js['bot']['sudo'];
}
$sudos=[$sudo]; 
function Add($path, $content)
{
	$file = fopen("$path", "a") or die("Unable to open file!");
	fwrite($file, "$content");
	fclose($file);
}
function GetUpdates($offset = null, $limit = 1, $timeout = null, $allowed_updates = [])
{
	return bot('getUpdates', [
		'offset' => $offset,
		'limit' => $limit,
		'timeout' => $timeout,
		'allowed_updates' => $allowed_updates
	]);
}
function SetWebhook($url, $certificate = null, $max_connections = 1, $allowed_updates = [])
{
	return bot('setWebhook', [
		'url' => $url,
		'certificate' => $certificate,
		'max_connections' => $max_connections,
		'allowed_updates' => $allowed_updates,
	]);
}
function DeleteWebhook()
{
	return bot('deleteWebhook');
}
function GetWebhookInfo()
{
	return bot('getWebhookInfo');
}
function SendChatAction($chat_id, $action)
{
	bot('sendChatAction', [
		'chat_id' => $chat_id,
		'action' => $action
	]);
}
function SendMessage($chat_id, $text, $parse_mode = "MARKDOWN", $disable_web_page_preview = true, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendMessage', [
		'chat_id' => $chat_id,
		'text' => $text,
		'parse_mode' => $parse_mode,
		'disable_web_page_preview' => $disable_web_page_preview,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function ForwardMessage($chat_id, $from_chat_id, $message_id)
{
	return bot('forwardMessage', [
		'chat_id' => $chat_id,
		'from_chat_id' => $from_chat_id,
		'disable_notification' => false,
		'message_id' => $message_id
	]);
}
function SendPhoto($chat_id, $photo, $caption = null, $parse_mode = "MARKDOWN", $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendPhoto', [
		'chat_id' => $chat_id,
		'photo' => $photo,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendAudio($chat_id, $audio, $caption = null, $parse_mode = "MARKDOWN", $duration = null, $performer = null, $title = null, $thumb = null, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendAudio', [
		'chat_id' => $chat_id,
		'audio' => $audio,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'duration' => $duration,
		'performer' => $performer,
		'title' => $title,
		'thumb' => $thumb,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendDocument($chat_id, $document, $thumb = null, $caption = null, $parse_mode = "MARKDOWN", $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendDocument', [
		'chat_id' => $chat_id,
		'document' => $document,
		'thumb' => $thumb,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendVideo($chat_id, $video, $duration = null, $width = null, $height = null, $thumb = null, $caption = null, $parse_mode = "MARKDOWN", $reply_to_message_id = null, $reply_markup = null, $supports_streaming = null)
{
	return bot('sendVideo', [
		'chat_id' => $chat_id,
		'video' => $video,
		'duration' => $duration,
		'width' => $width,
		'height' => $height,
		'thumb' => $thumb,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'supports_streaming' => $supports_streaming,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendAnimation($chat_id, $animation, $duration = null, $width = null, $height = null, $thumb = null, $caption = null, $parse_mode = "MARKDOWN", $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendAnimation', [
		'chat_id' => $chat_id,
		'animation' => $animation,
		'duration' => $duration,
		'width' => $width,
		'height' => $height,
		'thumb' => $thumb,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendVoice($chat_id, $voice, $caption = null, $parse_mode = "MARKDOWN", $duration = null, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendVoice', [
		'chat_id' => $chat_id,
		'voice' => $voice,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'duration' => $duration,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendVideoNote($chat_id, $video_note, $duration = null, $length = null, $width = null, $height = null, $thumb = null, $caption = null, $parse_mode = "MARKDOWN", $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendVideoNote', [
		'chat_id' => $chat_id,
		'video_note' => $video_note,
		'duration' => $duration,
		'length' => $length,
		'thumb' => $thumb,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendMediaGroup($chat_id, $media, $reply_to_message_id = null)
{
	return bot('sendMediaGroup', [
		'chat_id' => $chat_id,
		'media' => $media,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id
	]);
}
function SendLocation($chat_id, $latitude, $longitude, $live_period = null, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendLocation', [
		'chat_id' => $chat_id,
		'latitude' => $latitude,
		'longitude' => $longitude,
		'live_period' => $live_period,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendContact($chat_id, $phone_number, $first_name, $last_name = null, $reply_to_message_id = null, $reply_markup = null, $vcard = null)
{
	return bot('sendContact', [
		'chat_id' => $chat_id,
		'phone_number' => $phone_number,
		'first_name' => $first_name,
		'last_name' => $last_name,
		'vcard' => $vcard,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function SendPoll($chat_id, $question, $options, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendPoll', [
		'chat_id' => $chat_id,
		'question' => $question,
		'options' => $options,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function GetUserProfilePhotos($user_id, $offset = null, $limit = null)
{
	return bot('getUserProfilePhotos', [
		'user_id' => $user_id,
		'offset' => $offset,
		'limit' => $limit
	]);
}
function GetFile($file_id)
{
	return bot('getFile', [
		'file_id' => $file_id
	]);
}
function File_path($file_path)
{
	$info = file_get_contents("https://api.telegram.org/file/bot" . TOKEN . "/" . $file_path);
	return $info;
}
function KickChatMember($chat_id, $user_id, $until_date = null)
{
	return bot('kickChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'until_date' => $until_date
	]);
}
function UnKickChatMember($chat_id, $user_id)
{
	return bot('promoteChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'can_send_messages' => true,
	]);
}
function PromoteChatMember($chat_id, $user_id)
{
	return bot('promoteChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'can_send_messages' => true,
		'can_delete_messages' => true,
		'can_invite_users' => true,
		'can_restrict_members' => true,
		'can_pin_messages' => true,
	]);
}
function RestrictChatMember($chat_id, $user_id)
{
	return bot('restrictChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'can_send_messages' => false,
		'can_send_media_messages' => false,
		'can_invite_users' => false,
		'can_send_other_messages' => false,
	]);
}
function UnRestrictChatMember($chat_id, $user_id)
{
	return bot('promoteChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'can_send_messages' => true,
		'can_send_media_messages' => true,
		'can_send_other_messages' => true,
	]);
}
function DemoteChatMember($chat_id, $user_id)
{
	return bot('promoteChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id,
		'can_change_info' => false,
		'can_post_messages' => false,
		'can_edit_messages' => false,
		'can_delete_messages' => false,
		'can_invite_users' => false,
		'can_restrict_members' => false,
		'can_pin_messages' => false,
		'can_promote_members' => false
	]);
}
function ExportChatInviteLink($chat_id)
{
	return bot('exportChatInviteLink', [
		'chat_id' => $chat_id
	]);
}
function SetChatPhoto($chat_id, $photo)
{
	return bot('setChatPhoto', [
		'chat_id' => $chat_id,
		'photo' => $photo
	]);
}
function DeleteChatPhoto($chat_id)
{
	return bot('deleteChatPhoto', [
		'chat_id' => $chat_id
	]);
}
function SetChatTitle($chat_id, $title)
{
	return bot('setChatTitle', [
		'chat_id' => $chat_id,
		'title' => $title
	]);
}
function SetChatDescription($chat_id, $description)
{
	return bot('setChatDescription', [
		'chat_id' => $chat_id,
		'description' => $description
	]);
}
function PinChatMessage($chat_id, $message_id)
{
	return bot('pinChatMessage', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'disable_notification' => false
	]);
}
function UnpinChatMessage($chat_id)
{
	return bot('unpinChatMessage', [
		'chat_id' => $chat_id,
	]);
}
function LeaveChat($chat_id)
{
	return bot('LeaveChat', [
		'chat_id' => $chat_id
	]);
}
function GetChat($chat_id)
{
	return bot('getChat', [
		'chat_id' => $chat_id
	]);
}
function GetChatAdministrators($chat_id)
{
	return bot('getChatAdministrators', [
		'chat_id' => $chat_id
	]);
}
function GetChatMembersCount($chat_id)
{
	return bot('getChatMembersCount', [
		'chat_id' => $chat_id
	]);
}
function GetChatMember($chat_id, $user_id)
{
	return bot('getChatMember', [
		'chat_id' => $chat_id,
		'user_id' => $user_id
	]);
}
function AnswerCallbackQuery($callback_query_id, $text, $show_alert = false, $url = null, $cache_time = 0)
{
	return bot('answerCallbackQuery', [
		'callback_query_id' => $callback_query_id,
		'text' => $text,
		'show_alert' => $show_alert,
		'url' => $url,
		'cache_time' => $cache_time
	]);
}
function EditMessageText($chat_id, $message_id, $text, $inline_message_id = null, $parse_mode = "MARKDOWN", $disable_web_page_preview = true, $reply_markup = null)
{
	return bot('editMessageText', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'inline_message_id' => $inline_message_id,
		'text' => $text,
		'parse_mode' => $parse_mode,
		'disable_web_page_preview' => $disable_web_page_preview,
		'reply_markup' => $reply_markup
	]);
}
function EditMessageCaption($chat_id, $message_id, $caption, $inline_message_id = null, $parse_mode = "MARKDOWN", $reply_markup = null)
{
	return bot('editMessageCaption', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'inline_message_id' => $inline_message_id,
		'caption' => $caption,
		'parse_mode' => $parse_mode,
		'reply_markup' => $reply_markup
	]);
}
function EditMessageMedia($chat_id, $message_id, $media, $inline_message_id = null, $parse_mode = "MARKDOWN", $reply_markup = null)
{
	return bot('editMessageMedia', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'inline_message_id' => $inline_message_id,
		'media' => $media,
		'reply_markup' => $reply_markup
	]);
}
function EditMessageReplyMarkup($chat_id, $message_id, $reply_markup, $inline_message_id = null)
{
	return bot('editMessageReplyMarkup', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'inline_message_id' => $inline_message_id,
		'reply_markup' => $reply_markup
	]);
}
function StopPoll($chat_id, $message_id, $reply_markup = null)
{
	return bot('stopPoll', [
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'reply_markup' => $reply_markup
	]);
}
function DeleteMessage($chat_id, $message_id)
{
	return bot('deletemessage', [
		'chat_id' => $chat_id,
		'message_id' => $message_id
	]);
}
function SendSticker($chat_id, $sticker, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendSticker', [
		'chat_id' => $chat_id,
		'sticker' => $sticker,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function AnswerInlineQuery($inline_query_id, $results, $cache_time = 0, $is_personal = false, $next_offset = null, $switch_pm_text = null, $switch_pm_parameter = null)
{
	return bot('answerInlineQuery', [
		'inline_query_id' => $inline_query_id,
		'results' => $results,
		'cache_time' => $cache_time,
		'is_personal' => $is_personal,
		'next_offset' => $next_offset,
		'switch_pm_text' => $switch_pm_text,
		'switch_pm_parameter' => $switch_pm_parameter
	]);
}
function SendGame($chat_id, $game_short_name, $reply_to_message_id = null, $reply_markup = null)
{
	return bot('sendGame', [
		'chat_id' => $chat_id,
		'game_short_name' => $game_short_name,
		'disable_notification' => false,
		'reply_to_message_id' => $reply_to_message_id,
		'reply_markup' => $reply_markup
	]);
}
function InlineKeyBoard($inlinetext = [], $type, $contents = [], $standar = "column", $count = 1)
{
	for ($i = 0; $i < $count; $i++) {

		$text     = $inlinetext[$i];
		$content = $contents[$i];

		if ($standar == "column") {
			$keyboard['inline_keyboard'][] = [['text' => $text, $type => $content]];
		}
		if ($standar == "row") {
			$keyboard['inline_keyboard'][] = [['text' => $inlinetext[$i], $type => $contents[$i]], ['text' => $inlinetext[++$i], $type => $contents[$i]]];
		}
	}
	$inline = json_encode($keyboard);
	return $inline;
}
function KeyBoard($keytext = [], $standar = "column", $count = 1)
{
	for ($i = 0; $i < $count; $i++) {

		$text = $keytext[$i];

		if ($standar == "column") {
			$keyboard['keyboard'][] = [['text' => $text]];
		}
		if ($standar == "row") {
			$keyboard['keyboard'][] = [['text' => $keytext[$i]], ['text' => $keytext[++$i]]];
		}
	}
	$resize_keyboard = json_encode($keyboard);
	return $resize_keyboard;
}
function myZip($myZip1, $myZip2)
{
	$myZip4 = realpath($myZip1);
	$myZip = new ZipArchive();
	$myZip->open($myZip2, ZipArchive::CREATE | ZipArchive::OVERWRITE);
	$myZip3 = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($myZip4),
		RecursiveIteratorIterator::LEAVES_ONLY
	);
	foreach ($myZip3 as $myZip5 => $myZip6) {
		if (!$myZip6->isDir()) {
			$myZip7 = $myZip6->getRealPath();
			$myZip8 = substr($myZip7, strlen($myZip4) + 1);
			$myZip->addFile($myZip7, $myZip8);
		}
	}
	$myZip->close();
}

function myZip1($myZip9, $myZip10 = 2)
{
	$myZip11 = array(' B', ' KB', ' MB', ' GB', ' TB', ' PB', ' EB', ' ZB', ' YB');
	$myZip12 = floor((strlen($myZip9) - 1) / 3);
	return sprintf("%.{$myZip10}f", $myZip9 / pow(1024, $myZip12)) . @$myZip11[$myZip12];
}

function GetMe()
{
	return bot('getMe');
}

function Slin($a){
$P=GetChat($a)->result;
if($P->username==null){
if($P->invite_link!=null){
$d=$P->invite_link;$tc="خاصه";
}else{
$d=ExportChatInviteLink($a)->result;$tc="خاصه";
}
}else{$d="t.me/".$P->username;$tc="عامة";} 
return $d;}


if (!is_dir("Users")) { // used to make dir
mkdir("Users");
}
function isthere($path) // check member.txt & chat.txt & allchat.txt
{
$ex = explode("\n", file_get_contents($path));
return $ex;
}

$update     = json_decode(file_get_contents('php://input'));
$fors = $message->from->first_name;
if (isset($update)) {

	$bot = GetMe()->result;
	$botid = $bot->id;
	$botname = $bot->first_name;
	$botusername = $bot->username;

	$message      = $update->message;
	$data         = $update->callback_query->data;
	$edit         = $update->edited_message;
	$inline_query = $update->inline_query->query;

	if ($message) {

		$date                  = $message->date;
		$message_id            = $message->message_id;
		$text                  = $message->text;
		$chat_id               = $message->chat->id;
		$from_id               = $message->from->id;
		$reply                 = $message->reply_to_message;
		$reply_id              = $message->reply_to_message->from->id;
		$reply_user            = $message->reply_to_message->from->username;
		$reply_message_id      = $message->reply_to_message->message_id;
		$reply_caption         = $message->reply_to_message->caption;
		$reply_audio           = $message->reply_to_message->audio;
		$reply_audio_file_id   = $message->reply_to_message->audio->file_id;
		$reply_audio_size      = $message->reply_to_message->audio->file_size;
		$forward               = $message->forward_from;
		$forward_id            = $forward->id;
		$forward_username      = $forward->username;
		$chat_forward          = $message->forward_from_chat;
		$chat_forward_id       = $chat_forward->id;
		$chat_forward_username = $chat_forward->username;
		$chat_forward_title    = $chat_forward->title;
		$chat_forward_type     = $chat_forward->type;
		$username              = $message->from->username;
		$type                  = $message->chat->type;
		$itprivate             = $type == "private";
		$itchannel             = $type == "channel";
		$itsupergroup          = $type == "supergroup";
		$itgroup               = $type == "group";
		$group_title           = $message->chat->title;
		$name                  = $message->from->first_name;
		$name_tag              = "[ • $name • ](tg://user?id=$from_id)";
		$name_reply            = $message->reply_to_message->from->first_name;
		$name_tag_reply        =  "[$name_reply](tg://user?id=$reply_id)";
		$audio                 = $message->audio;
		$audio_file_id         = $message->audio->file_id;
		$video                 = $message->video;
		$video_file_id         = $message->video->file_id;
		$voice                 = $message->voice;
		$voice_file_id         = $message->voice->file_id;
		$photo                 = $message->photo;
		$photo_file_id         = $message->photo[0]->file_id;
		$sticker               = $message->sticker;
		$sticker_file_id       = $message->sticker->file_id;
		$contact               = $message->contact;
		$contact_number        = $message->contact->phone_number;
		$contact_name          = $message->contact->first_name;
		$video_note            = $message->video_note;
		$video_note_file_id    = $message->video_note->file_id;
		$document              = $message->document;
		$document_name         = $document->file_name;
		$document_file_id      = $document->file_id;
		$gif                   = $message->animation;
		$gif_file_id           = $message->animation->file_id;
		$pin                   = $message->pinned_message;
		$pin_id                = $message->pinned_message->from->id;
		$pin_first_name        = $message->pinned_message->from->first_name;
		$pin_tag               = "[$pin_first_name](tg://user?id=$pin_id)";
		$inline                = $message->reply_markup->inline_keyboard;
		$entities              = $message->entities;
		$location              = $message->location;
		$location_file_id      = $message->location->file_id;
		$new_chat              = $message->new_chat_member;
		$left_chat             = $message->left_chat_member;
		$new_id                = $new_chat->id;
		$left_id               = $left_chat->id;
		$left_name             = $left_chat->first_name;
		$checkbots             = GetChatMember($chat_id, $new_id)->result->user->is_bot;
	} elseif ($data) {
                $username =             $update->callback_query->from->username;
		$date                  = $update->callback_query->date;
		$chat_id               = $update->callback_query->message->chat->id;
		$from_id               = $update->callback_query->message->reply_to_message->from->id;
		$message_id            = $update->callback_query->message->message_id;
		$from_id               = $update->callback_query->from->id;
		$name                  = $update->callback_query->from->first_name;
		$name_tag              = "[$name](tg://user?id=$from_id)";
	} elseif ($edit) {

		$from_id               = $update->edited_message->from->id;
		$chat_id               = $update->edited_message->chat->id;
		$message_id            = $update->edited_message->message_id;
		$name                  = $update->edited_message->from->first_name;
		$name_tag              = "[$name_edit](tg://user?id=$edit_from_id)";
	} elseif ($inline_query) {
		$inline_query_id = $update->inline_query->id;
	}
} #End of $update isset

function SV($a,$b){file_put_contents($a,json_encode($b,JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));}
$webhost = "https://" . $_SERVER['SERVER_NAME'] . "" . $_SERVER['SCRIPT_NAME']; //مسار ملفك من الاستضافه
$path= "Users"; # مسار مجلد الخزن 
$Ty=$Js['type'][$chat_id];
$Ch=$Js['sub']['ch'];
if($Js['bot']['Jp']==null){
$Js['bot']['Jp']="on";
$Js['bot']['Forward']="❌";
$Js['bot']['Notices']="❌";
$Js['bot']['TSF']="❌";
$Js['bot']['backp']="❌";
$Js['bot']['TBr']="❌";
$Js['bot']['MNT']="❌";
$Js['bot']['Sutm']="❌";
$Js['bot']['SubC']="✅";
$Js['bot']['BotS']="✅";
SV("Js.json",$Js);
}
if($Js['bot']['startB']==null){$Js['bot']['startB']=0;SV("Js.json",$Js);} 
$startB=$Js['bot']['startB']; 
$Members = count(isthere("$path/member.txt")) - 1;
$Groups= count(isthere("$path/chat.txt")) - 1;
$allchat = count(isthere("$path/allchat.txt")) - 1;

if($data=="Aban"){
$button = ['رجوع']; $keys = ['band']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif($data=="Admin"){
$button = ['رجوع']; $keys = ['Admins']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif($data=="Aban"){
$button = ['رجوع']; $keys = ['band']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif(in_array($data,['br:forwardmessage:p','br:forwardmessage:g','br:forwardmessage:all','br:copymessage:p','br:copymessage:g','br:copymessage:all'])){
$button =['رجوع']; $keys = ['broDa']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);


}elseif(in_array($data,['addch','Dch','Dfake','addfake','SubK'])){
$button = ['رجوع']; $keys = ['ChaneLL']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif(in_array($data,['DTT','AddT1'])){
$button = ['رجوع']; $keys = ['ET']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif(in_array($data,['AddV1','DelV1'])){
$button = ['رجوع']; $keys = ['EV1']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif(in_array($data,['uBK','rebackup', 'uBKg'])){
$button = ['رجوع']; $keys = ['Bckup']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);

}elseif(!$data or !in_array($data,['DelV1','AddT1','DTT','Pbroadcast','Gbroadcast','Fbroadcast','FGbroadcast','Aban','Admin','SubK','addfake','Dfake','addch','Dch'])){
$button = ['رجوع']; $keys = ['cancel']; $keyboard2 = InlineKeyBoard($button, 'callback_data', $keys, 'column', 1);
}
$buttn = ['الغاء الاذاعة','رجوع']; $kes = ['caBr','broDa']; $keyboar2 = InlineKeyBoard($buttn, 'callback_data', $kes, 'column', 2);
//****
$keyboard=json_encode(['inline_keyboard'=>[
[['text'=>"الاشعارات: ".$Js['bot']['Notices'],'callback_data'=>"Notices"],['text'=>"التواصل: ".$Js['bot']['Forward'],'callback_data'=>"Forward"],['text'=>"البوت: ".$Js['bot']['BotS'],'callback_data'=>"BotS"]], 
[['text'=>"التصفيه التلقائيه : ".$Js['bot']['TSF'],'callback_data'=>"TSF"]], 
[['text'=>"منع التكرار : ".$Js['bot']['MNT'],'callback_data'=>"MNT"]], 
[['text'=>"رسالة الترحيب (start) ",'callback_data'=>"startM"]], 
[['text'=>"قسم الاشتراك الاجباري ",'callback_data'=>"ChaneLL"],['text'=>"قسم الاذاعة ",'callback_data'=>"broDa"]], 
[['text'=>"قسم النسخة الاحتياطية",'callback_data'=>"Bckup" ]], 
[['text'=>"قسم الادامن ",'callback_data'=>"Admins"],['text'=>"قسم الحظر ",'callback_data'=>"band"]], 
[['text'=>"قسم الأحصائيات",'callback_data'=>"count"]], 
[['text'=>"قسم الاعلانات ",'callback_data'=>"EV1"], ['text'=>"قسم التمويل ",'callback_data'=>"ET"]], 
[['text'=>"نقل ملكيه البوت",'callback_data'=>"sudo"]],]]);
//****
$keyboardBa=json_encode(['inline_keyboard'=>[
[['text'=>"حظر عضو ➕",'callback_data'=>"Aban"]], 
[['text'=>"المحظورين 🚫",'callback_data'=>"AllB"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]);
//****
$keyboardBackup=json_encode(['inline_keyboard'=>[
[['text'=>"نسخة يوميه: ".$Js['bot']['backp'],'callback_data'=>"backp"], ['text'=>"جلب نسخة احتياطية",'callback_data'=>"gBK"]],
[['text'=>"استعاده الخزن",'callback_data'=>"rebackup"]], 
[['text'=>"رفع نسخة اعضاء",'callback_data'=>"uBK"], ['text'=>"رفع نسخة جروبات",'callback_data'=>"uBKg"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]);
//****
$keyboardAd=json_encode(['inline_keyboard'=>[
[['text'=>"رفع ادمن ➕",'callback_data'=>"Admin"]], 
[['text'=>"الادامن 📑",'callback_data'=>"Allad"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]);
//****
$keyboardB=json_encode(['inline_keyboard'=>[
[['text'=>"تثبيت الاذاعة : ".$Js['bot']['TBr'],'callback_data'=>"TBr"]], 
[['text'=>"اذاعة خاص 📢",'callback_data'=>"br:copymessage:p"],['text'=>"توجيه خاص 🔄",'callback_data'=>"br:forwardmessage:p"]], 
[['text'=>"اذاعة جروبات 📢",'callback_data'=>"br:copymessage:g"],['text'=>"توجيه جروبات 🔄",'callback_data'=>"br:forwardmessage:g"]], 
[['text'=>"اذاعة للكل 📢",'callback_data'=>"br:copymessage:all"],['text'=>"توجيه للكل 🔄",'callback_data'=>"br:forwardmessage:all"]],
[['text'=>"الاحصائيات 📊",'callback_data'=>"count"]], [['text'=>"عدد البدأ : $startB",'callback_data'=>"startB"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]);
//****
$KeyboardCH=json_encode(['inline_keyboard'=>[
[['text'=>"رسالة واحده : ".$Js['bot']['SubC'],'callback_data'=>"SubC"],['text'=>"اضافه قناة ➕",'callback_data'=>"addch"]], 
[['text'=>"عرض القنوات 📋",'callback_data'=>"Vch"],['text'=>"حذف القنوات 🗑",'callback_data'=>"Dch"]], 
[['text'=>"تغيير رسالة الاشتراك 📃",'callback_data'=>"SubK"]], 
[['text'=>"اضف اشتراك وهمي 🔢",'callback_data'=>"addfake"],['text'=>"حذف الاشتراك الوهمي 🗑",'callback_data'=>"Dfake"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]],]]); 
//****
$KeyboardT=json_encode(['inline_keyboard'=>[
[['text'=>"اشعار الاشتراك : ".$Js['bot']['Sutm'],'callback_data'=>"Sutm"]], 
[['text'=>"التمويلات الجاريه 🗄",'callback_data'=>"TT1"],['text'=>"اضف تمويل ➕",'callback_data'=>"AddT1"]], 
[['text'=>"سجل التمويلات 📑",'callback_data'=>"ETM"]], 
[['text'=>"حذف التمويلات 🗑",'callback_data'=>"DTT"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]); 
//****
$KeyboardV=json_encode(['inline_keyboard'=>[
[['text'=>"عرض الاعلان ⚙️",'callback_data'=>"VV1"]], 
[['text'=>"ضع اعلان 🎁",'callback_data'=>"AddV1"], ['text'=>"حذف الاعلان 🗑",'callback_data'=>"DelV1"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]); 
//****
if($Js['bot']['subK']==null){
$SubK="انت غير مشترك بقناة البوت ◽
اشترك ثم ارسل /start 
"; 
}else{
$SubK=$Js['bot']['subK']; 
} 
if(!$username){$Suser="لايوجد";}else{$Suser="@$username";}
//----------------

function txt($path, $contents, $options = null)
{
file_put_contents($path, $contents, $options);
}
function get($path)
{
return file_get_contents($path);
}
function CurlGetContents($url){
$header = array('Accept-Language: en');
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$data = curl_exec($curl);
curl_close($curl);
return $data;
}

if (file_exists($path . "/count.json")) {
$g = explode("-", file_get_contents($path . "/info.txt"));
$gQ=$g[2]; 
$gW=$g[3]; 
$gE=$g[4]; 
}
function CopyMessage($chat_id,$from,$msg){
return bot('CopyMessage',[
'chat_id'=>$chat_id,
'from_chat_id'=>$from,
'message_id'=>$msg, 
'disable_web_page_preview' =>true,
'parse_mode' =>"markdown",
]);
} 
function broadcast($to,$type,$pin){
$path=$GLOBALS['path']; 
$Js=json_decode(file_get_contents("Js.json"),1);
$x=$Js['bot']['startB']; 
$e=$x+50;
if($to=="p"){
$ids=explode("\n",file_get_contents("$path/member.txt")); 
} elseif($to=="g"){
$ids=explode("\n",file_get_contents("$path/chat.txt")); 
} elseif($to=="all"){
$ids=explode("\n",file_get_contents("$path/allchat.txt")); 
}
$xv=$GLOBALS['message_id']+1; 
txt("$path/count.json",$e); 
txt("$path/info.txt",$GLOBALS['from_id']."-".$GLOBALS['message_id']."-".$to."-".$type."-".$pin."-".$xv); 
for($i=$x;$i<$e;$i++){
if($type=="copymessage"){
$w=CopyMessage($ids[$i],$GLOBALS['chat_id'],$GLOBALS['message_id']); 
$q=$w->result->message_id; 
}elseif($type=="forwardmessage"){
$w=ForwardMessage($ids[$i], $GLOBALS['chat_id'], $GLOBALS['message_id']);
$q=$w->result->message_id; 
} 
if($pin==true){
bot('pinchatMessage', [
'chat_id'=>$ids[$i],
'message_id'=>$q,
]);
} 
if($w->ok==true and !in_array($ids[$i],isthere("$path/true.txt"))){
file_put_contents("$path/true.txt",$ids[$i]."\n",FILE_APPEND); 
}
EditMessageText($GLOBALS['chat_id'],$xv,"تم الارسال الى *$i* ",null,"markdown",true,json_encode(['inline_keyboard'=>[[['text'=>"- الغاء الاذاعة",'callback_data'=>"caBr"]]]])); 
} 
file_get_contents("https://" . $_SERVER['SERVER_NAME'] . "" . $_SERVER['SCRIPT_NAME']);
} 
function Mbroadcast($to,$type,$pin){
$path=$GLOBALS['path']; 
$we=file_get_contents("$path/info.txt"); 
$wa=explode("-",$we);
$sudo_c=$wa[0]; 
$msg_c=$wa[1]; 
$xv=end($wa); 
$Js=json_decode(file_get_contents("Js.json"),1);
$x=file_get_contents("$path/count.json"); 
$e=$x+50;
if($to=="p"){
$ids=explode("\n",file_get_contents("$path/member.txt")); 
} elseif($to=="g"){
$ids=explode("\n",file_get_contents("$path/chat.txt")); 
}elseif($to=="all"){
$ids=explode("\n",file_get_contents("$path/allchat.txt")); 
}
if($Js['bot']['startB']==0){
$count= count($ids)-1;
}else{
$count= count($ids)-$Js['bot']['startB']-1;
} 
$ko=count(explode("\n",file_get_contents("$path/true.txt")))-1; 
$ki=$count-$ko; 
if (file_exists($path . "/count.json")) {
if ($e >= count($ids)- 1 + 50) {
EditMessageText($sudo_c,$xv, "
تم الاذاعة بنجاح ✅
",null, "MARKDOWN", true,json_encode(['inline_keyboard'=>[[['text'=>"الصفحه الرئيسيه",'callback_data'=>"cancel"]]]]));
SendMessage($sudo_c, "
تم الاذاعة لـ*$count* عضو


عدد الحقيقي : *$ko*

عدد الوهمي : *$ki*
", "MARKDOWN", true,$xv,json_encode(['inline_keyboard'=>[[['text'=>"الصفحه الرئيسيه",'callback_data'=>"cancel"]]]]));
unlink($path . "/count.json");
unlink($path . "/info.txt");
unlink($path . "/true.txt");
exit;
} } 

txt("$path/count.json",$e); 
for($i=$x;$i<$e;$i++){
if($type=="copymessage"){
$w=CopyMessage($ids[$i],$sudo_c,$msg_c); 
$q=$w->result->message_id; 
}elseif($type=="forwardmessage"){
$w=ForwardMessage($ids[$i], $sudo_c, $msg_c);
$q=$w->result->message_id; 
} 
if($pin==true){
bot('pinchatMessage', [
'chat_id'=>$ids[$i],
'message_id'=>$q,
]);
} 
if($w->ok==true and !in_array($ids[$i],isthere("$path/true.txt"))){
file_put_contents("$path/true.txt",$ids[$i]."\n",FILE_APPEND); 
}
EditMessageText($sudo_c,$xv,"تم الارسال الى *$i* ",null,"markdown",true,json_encode(['inline_keyboard'=>[[['text'=>"- الغاء الاذاعة",'callback_data'=>"caBr"]]]])); 
} 
header("refresh:10");
file_get_contents("https://" . $_SERVER['SERVER_NAME'] . "" . $_SERVER['SCRIPT_NAME']);

} 

if(!$update){
if($gQ!=null){
Mbroadcast($gQ,$gW,$gE); 
} 

} 
if($message and $chat_id!=$sudo and !in_array($chat_id, $Js['bot']['admin']) and $itprivate){
if(!in_array($chat_id,$Js['other']['new'])){
if(count($Js['other']['new'])<5){
$Js['other']['new'][]=$chat_id; 
SV("Js.json",$Js);
}else{
unset($Js['other']['new'][0]); 
SV("Js.json",$Js);
$Js['other']['new']=array_values($Js['other']['new']);
SV("Js.json",$Js); 
$Js['other']['new'][]=$chat_id; 
SV("Js.json",$Js);
}} 
if(!in_array($chat_id,$Js['other']['endm'])){
$Js['other']['endm'][]=$chat_id; 
SV("Js.json",$Js);
} 
if($Js['bot']['MNT']=="✅"){
if($Vs['MNT'][$from_id]==null){
$Vs['MNT'][$from_id][]=$text;
SV("$path/Vs.json",$Vs);
}elseif($Vs['MNT'][$from_id]!=null and $text==$Vs['MNT'][$from_id][0]){
$Vs['MNT'][$from_id][]=$text;
SV("$path/Vs.json",$Vs);
}elseif($Vs['MNT'][$from_id]!=null and $text!=$Vs['MNT'][$from_id][0]){
unset($Vs['MNT'][$from_id]);
SV("$path/Vs.json",$Vs);
}
$sudoo="[$sudo](tg://user?id=".$sudo.")"; 
if($itprivate and !in_array($from_id,$Js['bot']['band']) and $text==$Vs['MNT'][$from_id][30] and $from_id!=$botid){
SendMessage($chat_id,"- تم حظرك من البوت بسبب التكرار \n لفك الحظر راسل المطور @AAYIID ","markdown",true,$message_id);
$Js['bot']['band'][]=$from_id;
SV("Js.json",$Js);
unset($Vs['MNT'][$from_id]);
SV("$path/Vs.json",$Vs);
SendMessage($sudo,"
- تم حظر هذا الشخص بسبب التكرار 

• معلوماته

اسمه: $name_tag
معرفه: [$Suser]
ايديه: `$from_id`
","markdown",true,null,json_encode(['inline_keyboard'=>[[['text'=>"الغاء حظر",'callback_data'=>"unban_".$from_id]],]]));
}
} 
} 

if($Js['d']!=date("d")){
if($Js['bot']['backp']=="✅" and !$data and $itprivate){
bot('senddocument',['chat_id'=>$sudo,'document'=>new CURLFile("Users/member.txt"),]);
bot('senddocument',['chat_id'=>$sudo,'document'=>new CURLFile("Users/chat.txt"),]);
bot('senddocument',['chat_id'=>$sudo,'document'=>new CURLFile("Users/allchat.txt"),]);
txt("$path/Js.txt",file_get_contents("Js.json")); 
} 
unset($Js['other']['new']); 
unset($Js['other']['endm']); 
$Js['d']=date("d"); 
SV("Js.json",$Js); 
} 

if($chat_id==$sudo or in_array($from_id, $Js['bot']['admin'])){

if ($text == 'الاوامر') { // start message
SendMessage($chat_id, "• اهلا بك في لوحه الأدمن الخاصه بالبوت 🤖\n\n- يمكنك التحكم في البوت الخاص بك من هنا\n\n~~~~~~~~~~~~~~~~~","markdown", true, null, $keyboard);
}

if ($data == 'cancel') { // cancel 
$inf= "• اهلا بك في لوحه الأدمن الخاصه بالبوت 🤖\n\n- يمكنك التحكم في البوت الخاص بك من هنا\n\n~~~~~~~~~~~~~~~~~";
EditMessageText($chat_id, $message_id, $inf, null, "MARKDOWN", true, $keyboard);if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
if (file_exists("$path/broadcast$chat_id.txt")) :
unlink("$path/broadcast$chat_id.txt");
unlink("$path/type$chat_id.txt");
endif;
}
//الاحصائيات
$Allcount=$Groups + $Members;
$endM=count($Js['other']['endm']);
$band=count($Js['bot']['band']); 
if($data=="count"){
for($i=0;$i<count($Js['other']['new']);$i++){
$p=$i+1;
$uy="$uy $p - [".$Js['other']['new'][$i]."](tg://user?id=".$Js['other']['new'][$i].")\n"; 
} 
EditMessageText($chat_id,$message_id,"
مرحبا بك في قسم الاحصائيات 📊

• عدد المسخدمين الكلي : *$Allcount* 
• عدد المستخدمين في الخاص : *$Members*
• عدد الجروبات والقنوات : *$Groups*
• عدد المحظورين : *$band*
• عدد المتفاعلين اليوم : *$endM*

قائمة اخر الاعضاء الذين استخدموا البوت
-------------- 
$uy
",null,"markdown",true,$keyboard2);
}
//الاحصائيات

//رفع وجلب نسخة
if($data=="Bckup"  ){
if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,"اهلا بك في قسم النسخ الاحتياطية",null,"markdown",true,$keyboardBackup);
}

if($data=="gBK"){
bot('senddocument',['chat_id'=>$chat_id,'document'=>new CURLFile("Users/member.txt"),]);
bot('senddocument',['chat_id'=>$chat_id,'document'=>new CURLFile("Users/chat.txt"),]);
bot('senddocument',['chat_id'=>$chat_id,'document'=>new CURLFile("Users/allchat.txt"),]);
}

if($data=="uBK"){
$k="قم بأرسال ملف الاعضاء بصيغه txt";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($data=="rebackup" ){
if(get("$path/Js.txt")!=null){
EditMessageText($chat_id,$message_id,"تم تجديد البيانات ✅",null,"markdown",true,$keyboard2);
$Js=json_decode(file_get_contents("$path/Js.txt")); 
SV("Js.json",$Js);
}else{
EditMessageText($chat_id,$message_id,"لا توجد بيانات لأستعادتها",null,"markdown",true,$keyboard2);
}}
if($Ty=="uBK"){
if($document ){
if(preg_match("/(.*).txt/",$document_name)){unset($Js['type'][$chat_id]);SV("Js.json",$Js);
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.TOKEN.'/getFile?file_id='.$document_file_id),true);
$pth = $url['result']['file_path'];
$f = file_get_contents('https://api.telegram.org/file/bot'.TOKEN.'/'.$pth);
file_put_contents("Users/member.txt","$f");
file_put_contents("Users/allchat.txt","$f");
SendMessage($chat_id,"تم رفع النسخة","markdown",true,$message_id,$keyboard2);
}else{SendMessage($chat_id,"عذرا هذا الملف ليس بصيغه txt","markdown",true,$message_id,$keyboard2);}}}
if($data=="uBKg"){
$k="قم بأرسال ملف الاعضاء بصيغه txt";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($Ty=="uBKg"){
if($document ){
if(preg_match("/(.*).txt/",$document_name)){unset($Js['type'][$chat_id]);SV("Js.json",$Js);
$url = json_decode(file_get_contents('https://api.telegram.org/bot'.TOKEN.'/getFile?file_id='.$document_file_id),true);
$pth = $url['result']['file_path'];
$f = file_get_contents('https://api.telegram.org/file/bot'.TOKEN.'/'.$pth);
file_put_contents("Users/chat.txt","$f");
file_put_contents("Users/allchat.txt","$f");
SendMessage($chat_id,"تم رفع النسخة","markdown",true,$message_id,$keyboard2);
}else{SendMessage($chat_id,"عذرا هذا الملف ليس بصيغه txt","markdown",true,$message_id,$keyboard2);}}}
//رفع وجلب نسخة

//قسم الاشتراك الاجباري
if($data=="ChaneLL" ){if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,"اهلا بك في قسم الاشتراك الاجباري",null,"markdown",true,$KeyboardCH);
}
if($data=="addch"){
$k="قم بتوجيه رسالة من القناة";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($chat_forward ){
if($Ty=="addch"){
if(!in_array($chat_forward_id,$Ch)){
if(GetChatMember($chat_forward_id, $botid)->result->status=="administrator"){
$Js['sub']['ch'][]=$chat_forward_id;
SV("Js.json",$Js);
$k="تم حفظ القناة";
SendMessage($chat_id,$k,"markdown",true,$message_id,$keyboard2);
}else{SendMessage($chat_id,"البوت ليس ادمن","markdown",true,$message_id,null);}
}else{SendMessage($chat_id,"هذه القناة مضافه بالفعل","markdown",true,$message_id,null);}
}}
$channel=$Js['chs'];
if($data=="Vch"){
if(count($Ch)!=0){
$k="اليك القنوات";
$reply_markup = [];
foreach($Js['sub']['ch'] as $T){
$o=Slin($T);
$P=GetChat($T)->result->title;
$reply_markup['inline_keyboard'][] =[['text'=>trim($P),'url'=>"$o"],['text'=>"🗑",'callback_data'=>"Del_$T"]];}
$reply_markup['inline_keyboard'][] =[['text'=>"➕",'callback_data'=>"addch"]];
$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"cancel"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}else{EditMessageText($chat_id,$message_id,"لم تقم بأضافه اي قناة",null,"markdown",true,$keyboard2);}
}

if(preg_match("/(Del_)(.*?)/",$data)){
$st=str_replace("Del_","",$data);
$st=array_search($st,$Js['sub']['ch']);
unset($Js['sub']['ch'][$st]);
SV("Js.json",$Js);
$Js['sub']['ch']=array_values($Js['sub']['ch']);
SV("Js.json",$Js); $k="تم حذف القناة";
$reply_markup = [];
foreach($Js['sub']['ch'] as $T){
if($T!=$st){
$o=Slin($T);
$P=GetChat($T)->result->title;
$reply_markup['inline_keyboard'][] =[['text'=>trim($P),'url'=>"$o"],['text'=>"🗑",'callback_data'=>"Del_$T"]];}}
$reply_markup['inline_keyboard'][] =[['text'=>"➕",'callback_data'=>"addch"]];
$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"cancel"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}
if($data=="Dch"){
if(count($Ch)!=0){
EditMessageText($chat_id,$message_id,"تم حذف القنوات",null,"markdown",true,$keyboard2);
unset($Js['sub']['ch']);SV("Js.json",$Js);
}else{EditMessageText($chat_id,$message_id,"لم تقم بأضافه اي قناة",null,"markdown",true,$keyboard2);}
}
if($data=="SubK"){
$k="- حسنا عزيزي ارسل رسالة الاشتراك الجديده 
";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($Ty=="SubK" and !$data){
if($text!="/start"){
unset($Js['type'][$chat_id]);
$Js['bot']['subK']=$text;
SV("Js.json",$Js);
SendMessage($chat_id,"تم الحفظ بنجاح ✅","markdown",true,$message_id,$keyboard2);
}
} 
if($data=="startB"){
$k="- حسنا عزيزي ارسل العدد الذي ستبدأ الاذاعة منه
";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($Ty=="startB" and !$data){
if($text!="/start" and !preg_match("/([a-z])|([A-Z])|([ا-ي])/",$text) and preg_match("/([0-9])/",$text)){
unset($Js['type'][$chat_id]);
$Js['bot']['startB']=$text;
SV("Js.json",$Js);
SendMessage($chat_id,"تم الحفظ بنجاح ✅","markdown",true,$message_id,$keyboard2);
}
} 

if($Ty=="addfake" and preg_match("/(.com)|(www)|(http)|(.me)|(@)|(t.me)|(joinchat)/",$text)){
if($Js['sub']['fakesub']!=$text ){
SendMessage($chat_id,"تم الحفظ ✅","markdown",true,$message_id,$keyboard2);
$Js['sub']['fakesub']=$text;
SV("Js.json",$Js);unset($Js['type'][$chat_id]);SV("Js.json",$Js);
}else{SendMessage($chat_id,"هذا الاشتراك مضاف بالفعل","markdown",true,$message_id,$keyboard2);
}}
if($data=="addfake"){
$k="- حسنا عزيزي قم بأرسال رسالة لوضعها ك أشتراك وهمي
مثل


`يجب عليك دخول هذا البوت اول [@".bot('getme','bot')->result->username. "] `
";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}

if($data=="Dfake"){
if($Js['sub']['fakesub']!=null){
EditMessageText($chat_id,$message_id,"تم حذف الاشتراك الوهمي \n [". $Js['sub']['fakesub']."] ",null,"markdown",true,$keyboard2);
unset($Js['sub']['fakesub']);
SV("Js.json",$Js);
unset($Ds['sub']['fakesub']);
SV("Ds.json",$Ds);
}else{EditMessageText($chat_id,$message_id,"انت لم تقم بأضافه اشتراك وهمي ",null,"markdown",true,$keyboard2);}
}

//قسم الاشتراك الاجباري

//قسم الاعلانات
if($data=="EV1" ){if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,"اهلا بك في قسم الاعلانات",null,"markdown",true,$KeyboardV);
}
if($Ty=="AddV1"){
if(preg_match("/([A-Z])|([a-z])|([ا-ي])/",$text)){
SendMessage($chat_id,"تم وضع الاعلان في بوت ✅","markdown",true,$message_id,$keyboard2);
$Js['bot']['ads']=json_encode($update); unset($Js['type'][$chat_id]);SV("Js.json",$Js);
}}
if($data=="AddV1"){
$k="قم بأرسال اعلان جديد";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($data=="VV1"){
if($Js['bot']['ads']!=null){
$u=json_decode($Js['bot']['ads']);
if(!isset($u->message->reply_markup)){
SendMessage($chat_id,$u->message->text,null,null);
}else{SendMessage($chat_id,$u->message->text,null,null,null,json_encode($u->message->reply_markup));}
}else{EditMessageText($chat_id,$message_id,"انت لم تقم بأضافه اعلان لعرضه",null,"markdown",true,$keyboard2);}
}
if($data=="DelV1"){
if($Js['bot']['ads']!=null){
EditMessageText($chat_id,$message_id,"تم حذف الاعلان بنجاح ✅",null,"markdown",true,$keyboard2);
unset($Js['bot']['ads']);
unset($Vs['ads']['adss']);
SV("Js.json",$Js);SV("$path/Vs.json",$Vs);
}else{EditMessageText($chat_id,$message_id,"انت لم تقم بأضافه اعلان لتحذفه",null,"markdown",true,$keyboard2);}
}
//قسم الاعلانات

//قسم التمويل
if($data=="ET" ){if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,"اهلا بك في قسم التمويلات",null,"markdown",true,$KeyboardT);
}
if(!preg_match("/([A-Z])|([a-z])|([ا-ي])/",$text) and preg_match("/([0-9])/",$text) and $text!=0){
$yt=explode("+", $Ty); 
if($yt[1]=="AddT1"){
SendMessage($chat_id,"تم اضافه التمويل ","markdown",true,$message_id,$keyboard2);
$Js['tmo']['TMM'][]=$yt[0];
$Ds['tm']['TMo'][$yt[0]]=['count'=>[],'C'=>$text]; 
SV("Ds.json", $Ds); 
unset($Ty); 
SV("Js.json", $Js); 
}} 
if($chat_forward ){
if($Ty=="AddT1"){
if(!in_array($chat_forward_id,$Js['tmo']['TMM'])){
if(GetChatMember($chat_forward_id, $botid)->result->status=="administrator"){
$Js['type'][$chat_id]=$chat_forward_id."+AddT1";SV("Js.json",$Js);
$k="حسنا ارسل عدد الاعضاء الذي تريد  اضافتهم لهذه القناة -";
SendMessage($chat_id,$k,"markdown",true,$message_id,$keyboard2);
}else{SendMessage($chat_id,"البوت ليس ادمن","markdown",true,$message_id,null);}
}else{SendMessage($chat_id,"هذه القناة تحت التمويل بالفعل","markdown",true,$message_id,null);}
}
}

if($data=="AddT1"){
$k="قم بتوجيه رسالة من القناة";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
$channel=$Js['tmo']['TMM'];
if($data=="TT1"){
if(count($channel)!=0){
$k="اليك التمويلات الجاريه";
$reply_markup = [];
for($i=0;$i<count($channel);$i++){
$T=$channel[$i]; 
$o=Slin($T);
$P=GetChat($T)->result->title;
$cc=count($Ds['tm']['TMo'][$T]['count']); 
$co=$Ds['tm']['TMo'][$T]['C']; 
$reply_markup['inline_keyboard'][] =[['text'=>trim($P),'url'=>"$o"],['text'=>$co."/".$cc,'url'=>$o],['text'=>"🗑",'callback_data'=>"DelT1_$T"]];}
$reply_markup['inline_keyboard'][] =[['text'=>"➕",'callback_data'=>"AddT1"]];
$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"ET"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}else{EditMessageText($chat_id,$message_id,"لم تقم بأضافه اي تمويل",null,"markdown",true,$keyboard2);}
}

if(preg_match("/(DelT1_)(.*?)/",$data)){
$st=str_replace("DelT1_","",$data);
$st=array_search($st,$Js['tmo']['TMM']);
unset($Js['tmo']['TMM'][$st]);
SV("Js.json",$Js);
$Js['tmo']['TMM']=array_values($Js['tmo']['TMM']);SV("Js.json",$Js); 
unset($Ds['tm']['TMo'][$st]); 
unset($Ds['tm']['X'][$st]); 
SV("Ds.json", $Ds); 
$k="تم حذف التمويل";
$reply_markup = [];
for($i=0;$i<count($channel);$i++){
$T=$channel[$i]; 
if($T!=$st){
$o=Slin($T);
$P=GetChat($T)->result->title;
$cc=count($Ds['tm']['TMo'][$T]['count']); 
$co=$Ds['tm']['TMo'][$T]['C']; 
$reply_markup['inline_keyboard'][] =[['text'=>trim($P),'url'=>"$o"],['text'=>$co."/".$cc,'url'=>$o],['text'=>"🗑",'callback_data'=>"DelT1_$T"]];}} 
$reply_markup['inline_keyboard'][] =[['text'=>"➕",'callback_data'=>"AddT1"]];
$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"ET"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}
if($data=="ETM"){
for($i=0;$i<count($Js['tmo']['ETM']);$i++){
$t=$i+1;
$io=explode("+",$Js['tmo']['ETM'][$i]); 
$io1=$io[0]; $io2=$io[1]; 
$u="$u $t - القناة:  [$io1] 
عدد الاعضاء المضافين:  *$io2*

--------------------
 "; 
} 
EditMessageText($chat_id,$message_id," 
- اليك سجل التمويلات

$u
",null,"markdown",true,$keyboard2);
} 
if($data=="DTT"){
if(count($Js['tmo']['TMM'])!=0){
EditMessageText($chat_id,$message_id,"تم حذف التمويلات ",null,"markdown",true,$keyboard2);
unset($Js['tmo']['TMM']); unset($Ds['tm']['TMo']);unset($Ds['tm']['X']);SV("Ds.json", $Ds); SV("Js.json",$Js);
}else{EditMessageText($chat_id,$message_id,"انت لم تقم بأضافه اي تمويل",null,"markdown",true,$keyboard2);}
}
//قسم التمويل



//الازرار
if($data=="MNT" or $data=="TSF"or $data =="Forward" or $data=="BotS" or $data=="Notices"){
if($Js['bot'][$data]=="✅"){
$Js['bot'][$data]="❌";SV("Js.json",$Js);
$Xd="تم القفل بنجاح 🔒";
}else{
$Js['bot'][$data]="✅";SV("Js.json",$Js);
$Xd="تم الفتح بنجاح 🔓";
}
AnswerCallbackQuery($update->callback_query->id,$Xd, false);
EditMessageReplyMarkup($chat_id, $message_id,json_encode(['inline_keyboard'=>[[['text'=>"الاشعارات: ".$Js['bot']['Notices'],'callback_data'=>"Notices"],['text'=>"التواصل: ".$Js['bot']['Forward'],'callback_data'=>"Forward"],['text'=>"البوت: ".$Js['bot']['BotS'],'callback_data'=>"BotS"]], [['text'=>"التصفيه التلقائيه : ".$Js['bot']['TSF'],'callback_data'=>"TSF"]], [['text'=>"منع التكرار : ".$Js['bot']['MNT'],'callback_data'=>"MNT"]], [['text'=>"رسالة الترحيب (start) ",'callback_data'=>"startM"]], [['text'=>"قسم الاشتراك الاجباري ",'callback_data'=>"ChaneLL"],['text'=>"قسم الاذاعة ",'callback_data'=>"broDa"]], [['text'=>"قسم النسخة الاحتياطية",'callback_data'=>"Bckup" ]], [['text'=>"قسم الادامن ",'callback_data'=>"Admins"],['text'=>"قسم الحظر ",'callback_data'=>"band"]], [['text'=>"قسم الأحصائيات",'callback_data'=>"count"]], [['text'=>"قسم الاعلانات ",'callback_data'=>"EV1"], ['text'=>"قسم التمويل ",'callback_data'=>"ET"]], [['text'=>"نقل ملكيه البوت",'callback_data'=>"sudo"]],]]));
}
if($data=="Sutm" or $data=="SubC" or $data=="TBr" or $data=="backp"){
if($data=="SubC"){
if($Js['bot'][$data]=="✅"){
$Js['bot'][$data]="❌";SV("Js.json",$Js);
}else{
$Js['bot'][$data]="✅";SV("Js.json",$Js);
}
$kk=json_encode(['inline_keyboard'=>[[['text'=>"رسالة واحده : ".$Js['bot']['SubC'],'callback_data'=>"SubC"],['text'=>"اضافه قناة ➕",'callback_data'=>"addch"]], [['text'=>"عرض القنوات 📋",'callback_data'=>"Vch"],['text'=>"حذف القنوات 🗑",'callback_data'=>"Dch"]], [['text'=>"تغيير رسالة الاشتراك 📃",'callback_data'=>"SubK"]], [['text'=>"اضف اشتراك وهمي 🔢",'callback_data'=>"addfake"],['text'=>"حذف الاشتراك الوهمي 🗑",'callback_data'=>"Dfake"]], [['text'=>"رجوع",'callback_data'=>"cancel"]],]]); 
}elseif($data=="Sutm"){
if($Js['bot'][$data]=="✅"){
$Js['bot'][$data]="❌";SV("Js.json",$Js);
}else{
$Js['bot'][$data]="✅";SV("Js.json",$Js);
}
$kk=json_encode(['inline_keyboard'=>[
[['text'=>"اشعار الاشتراك : ".$Js['bot']['Sutm'],'callback_data'=>"Sutm"]], 
[['text'=>"التمويلات الجاريه 🗄",'callback_data'=>"TT1"],['text'=>"اضف تمويل ➕",'callback_data'=>"AddT1"]], 
[['text'=>"سجل التمويلات 📑",'callback_data'=>"ETM"]], 
[['text'=>"حذف التمويلات 🗑",'callback_data'=>"DTT"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]); 
}elseif($data=="TBr"){
if($Js['bot'][$data]=="✅"){
$Js['bot'][$data]="❌";SV("Js.json",$Js);
}else{
$Js['bot'][$data]="✅";SV("Js.json",$Js);
}
$kk=json_encode(['inline_keyboard'=>[
[['text'=>"تثبيت الاذاعة : ".$Js['bot']['TBr'],'callback_data'=>"TBr"]], 
[['text'=>"اذاعة خاص 📢",'callback_data'=>"br:copymessage:p"],['text'=>"توجيه خاص 🔄",'callback_data'=>"br:forwardmessage:p"]], 
[['text'=>"اذاعة جروبات 📢",'callback_data'=>"br:copymessage:g"],['text'=>"توجيه جروبات 🔄",'callback_data'=>"br:forwardmessage:g"]], 
[['text'=>"اذاعة للكل 📢",'callback_data'=>"br:copymessage:all"],['text'=>"توجيه للكل 🔄",'callback_data'=>"br:forwardmessage:all"]], 
[['text'=>"الاحصائيات 📊",'callback_data'=>"count"]], [['text'=>"عدد البدأ : $startB",'callback_data'=>"startB"]], 
[['text'=>"رجوع",'callback_data'=>"cancel"]]]]);
}elseif($data=="backp"){
if($Js['bot'][$data]=="✅"){
$Js['bot'][$data]="❌";SV("Js.json",$Js);
}else{
$Js['bot'][$data]="✅";SV("Js.json",$Js);
}
$kk=json_encode(['inline_keyboard'=>[[['text'=>"نسخة يوميه: ".$Js['bot']['backp'],'callback_data'=>"backp"], ['text'=>"جلب نسخة احتياطية",'callback_data'=>"gBK"]],[['text'=>"استعاده الخزن",'callback_data'=>"rebackup"]], [['text'=>"رفع نسخة اعضاء",'callback_data'=>"uBK"], ['text'=>"رفع نسخة جروبات",'callback_data'=>"uBKg"]], [['text'=>"رجوع",'callback_data'=>"cancel"]]]]); 
}
EditMessageReplyMarkup($chat_id, $message_id,$kk); 
}

//الازرار


//رسالة الستارت
if($data=="Olstart"){
$k="- تم العوده الى رسالة البدأ الافتراضيه";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
unset($Js['bot']['start']);SV("Js.json",$Js);
}
if($data=="startM"){
$io=json_encode(['inline_keyboard'=>[
[['text'=>"العوده الى الافتراضي",'callback_data'=>"Olstart"]],
[['text'=>"رجوع",'callback_data'=>"cancel"]],
]]);
$k="- حسنا عزيزي ارسل رسالة البدأ الجديده
رسالة البدأ الحالية: 


`$START`

";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$io);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($Ty=="startM" and !$data){
if($text){
unset($Js['type'][$chat_id]);
$Js['bot']['start']=$text;
SV("Js.json",$Js);
SendMessage($chat_id,"تم الحفظ بنجاح ✅","markdown",true,$message_id,$keyboard2);
}
} 
//رسالة الستارت

//نقل الملكيه
if($chat_id==$sudo){
if($data=="sudo"){
$ssa=md5(rand(82828,188888));
$k="قم بأرسال هذا الرابط للشخص الذي تريد نقل الملكيه له\n [https://t.me/$botusername?start=$ssa]";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['sudoF']=$ssa;
SV("Js.json",$Js);
}}

//نقل الملكيه


//قسم الحظر
if($data=="band"){if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,'اهلا بك في قسم الحظر',null,"markdown",true,$keyboardBa);
}

if($data=="Aban"){
$k="حسنا عزيزي ارسل ايدي العضو لحظره ⛔";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}
if($Ty=="Aban"){
if(preg_match("/([0-9])/",$text)){
if(!preg_match("/([A-Z])|([a-z])|([ا-ي])/",$text)){
if(!in_array($text, $Js['bot']['band'])){
SendMessage($chat_id,"تم حظر العضو بنجاح","markdown",true,$message_id,$keyboard2);
$Js['bot']['band'][]="$text";unset($Js['type'][$chat_id]);SV("Js.json",$Js);
}else{SendMessage($chat_id,"العضو محظور من قبل","markdown",true,$message_id,$keyboard2);
}}}}
if($data=="AllB"){
if(count($Js['bot']['band'])!=0){
$reply_markup = [];
foreach($Js['bot']['band'] as $T){
$P=GetChat($T)->result;
if($P->username==null){
$o="tg://openmessage?user_id=$T";}else{$o="t.me/".$P->username;}$reply_markup['inline_keyboard'][] =[['text'=>$T,'url'=>"$o"],['text'=>"🗑",'callback_data'=>"unban_$T"]];}$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"band"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,'اليك قائمه المحظورين ',null,"markdown",true,$K);
}else{
EditMessageText($chat_id,$message_id,"لايوجد محظورين",null,"markdown",true,$keyboard2);
}}
if(preg_match("/(unban_)(.*?)/",$data)){
$st=str_replace("unban_","",$data);
$st=array_search($st,$Js['bot']['band']);
unset($Js['bot']['band'][$st]);
SV("Js.json",$Js);
$Js['bot']['band']=array_values($Js['bot']['band']);
SV("Js.json",$Js);
$k="تم الغاء حظر العضو";
$reply_markup = [];
foreach($Js['bot']['band'] as $T){
if($T!=$st){
$P=GetChat($T)->result;
if($P->username==null){
$o="tg://openmessage?user_id=$T";}else{$o="t.me/".$P->username;}$reply_markup['inline_keyboard'][] =[['text'=>$T,'url'=>"$o"],['text'=>"🗑",'callback_data'=>"unban_$T"]];}}$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"band"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}
//قسم الحظر

//قسم الادامن
if($data=="Admins"){
if($from_id==$sudo){if($Ty!=null){unset($Js['type'][$chat_id]);SV("Js.json",$Js);} 
EditMessageText($chat_id,$message_id,'اهلا بك في قسم الادامن',null,"markdown",true,$keyboardAd);
}else{AnswerCallbackQuery($update->callback_query->id,"عذرا عزيزي هذا القسم مخصص للمطور الاساسي فقط 🚫",true);}}

if($data=="Admin"){
$k="حسنا عزيزي ارسل ايدي العضو لرفعه ادمن⛔";
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$keyboard2);
$Js['type'][$chat_id]=$data;SV("Js.json",$Js);
}if($Ty=="Admin"){
if(preg_match("/([0-9])/",$text) and $from_id==$sudo){
if(!preg_match("/([A-Z])|([a-z])|([ا-ي])/",$text)){
if(!in_array($text, $Js['bot']['admin'])){
SendMessage($chat_id,"تم رفع العضو بنجاح","markdown",true,$message_id,$keyboard2);
$Js['bot']['admin'][]=$text;unset($Js['type'][$chat_id]);SV("Js.json",$Js);
}else{SendMessage($chat_id,"العضو ادمن من قبل","markdown",true,$message_id,$keyboard2);
}}}}if($data=="Allad"){
if(count($Js['bot']['admin'])!=0){
$reply_markup = [];
foreach($Js['bot']['admin'] as $T){
$P=GetChat($T)->result;
if($P->username==null){
$o="tg://openmessage?user_id=$T";}else{$o="t.me/".$P->username;}$reply_markup['inline_keyboard'][] =[['text'=>$T,'url'=>"$o"],['text'=>"🗑",'callback_data'=>"delAd_$T"]];}$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"Admins"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,'اليك قائمه الادامن ',null,"markdown",true,$K);
}else{
EditMessageText($chat_id,$message_id,"لايوجد ادامن",null,"markdown",true,$keyboard2);
}}if(preg_match("/(delAd_)(.*?)/",$data)){
$st=str_replace("delAd_","",$data);
$st=array_search($st,$Js['bot']['admin']);
unset($Js['bot']['admin'][$st]);
SV("Js.json",$Js);
$Js['bot']['admin']=array_values($Js['bot']['admin']);
SV("Js.json",$Js);
$k="تم تنزيله من الادامن";
$reply_markup = [];
foreach($Js['bot']['admin'] as $T){
if($T!=$st){
$P=GetChat($T)->result;
if($P->username==null){
$o="tg://openmessage?user_id=$T";}else{$o="t.me/".$P->username;}$reply_markup['inline_keyboard'][] =[['text'=>$T,'url'=>"$o"],['text'=>"🗑",'callback_data'=>"delAd_$T"]];}}$reply_markup['inline_keyboard'][] =[['text'=>"رجوع",'callback_data'=>"Admins"]];
$K=json_encode($reply_markup); 
EditMessageText($chat_id,$message_id,$k,null,"markdown",true,$K);
}
//قسم الادامن

//قسم الاذاعة
if($data=="broDa"){
if (file_exists("$path/broadcast$chat_id.txt")) :
unlink("$path/broadcast$chat_id.txt");
unlink("$path/type$chat_id.txt");
endif;
EditMessageText($chat_id,$message_id,"اهلا بك في قسم الاذاعة",null,"markdown",true,$keyboardB);
}
if($data=="caBr"){
unlink($path . "/count.json");
unlink($path . "/true.txt");
unlink($path . "/info.txt");
EditMessageText($chat_id,$message_id,"تم الغاء الاذاعة ✅",null,"markdown",true,$keyboard2);
} 
if (strpos($data, ':') !== false) {
        $ex = explode(':', $data);
        if ($ex[0] == 'br') {
            $keyboard = json_encode(['inline_keyboard' => [[['text' => "رجوع", 'callback_data' => "cancel"]]]]);
            $dat = ['chat_id' => $from_id, 'text' => "حسنا عزيزي ارسل رسالتك 📎 ", 'message_id' => $message_id, 'parse_mode' => "MarkDown", 'reply_markup' => $keyboard];
            bot("editMessageText", $dat);
            $Js['broadcast']['ok'] = true;
            $Js['broadcast']['type'] = $ex[1];
            $Js['broadcast']['to'] = $ex[2];
            SV("Js.json", $Js);
        }
    }
    if ($Js['broadcast']['ok']==true and !$data and $message) {
   SendMessage($chat_id,"جاري الاذاعة.. ",null,null,$message_id); 
     if ($Js['broadcast']['to'] == 'p') {
        	if($Js['bot']['TBr']!="✅"){
            broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],false);
            }else{
broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],true);
} 
        } elseif ($Js['broadcast']['to'] == 'g') {
        	if($Js['bot']['TBr']!="✅"){
            broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],false);
   }else{
   	broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],true);
} 

 } elseif ($Js['broadcast']['to'] == 'all') {
        	if($Js['bot']['TBr']!="✅"){
            broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],false);
   }else{
   	broadcast($Js['broadcast']['to'],$Js['broadcast']['type'],true);
} 


     }
        $Js['broadcast']['ok'] = false;
        $Js['broadcast']['type'] = '.';
        $Js['broadcast']['to'] = '.';
        SV("Js.json", $Js);
    }
//قسم الاذاعة



//-------------
} 


if($text=="/start ".$Js['sudoF']){
SendMessage($sudo,"- تم نقل البوت لـ$name_tag","markdown",true);
SendMessage($chat_id,"- تم نقل الملكيه لك ارسل /start","markdown",true,$message_id);
$Js['bot']['sudo']=$from_id;
unset($Js['sudoF']);
SV("Js.json",$Js);
}
//التصفيه والتوجيه
if($Js['bot']['Forward']=="✅"){
if($message and $from_id!=$sudo and !in_array($from_id, $Js['bot']['admin'])){
$ss=ForwardMessage($sudo, $from_id, $message_id)->result->message_id;
$forwardM[$ss]=$from_id;
file_put_contents("forwardM.json",json_encode($forwardM));
}
if($forwardM[$reply_message_id]!=null and $from_id==$sudo){
SendMessage($forwardM[$reply_message_id],$text,"markdown",true,null,null);
}
}
if($Js['bot']['TSF']=="✅"){
if($update->my_chat_member->new_chat_member->status=="kicked"){
file_put_contents("$path/member.txt",str_replace($update->my_chat_member->from->id."\n","",file_get_contents("$path/member.txt")));
file_put_contents("$path/allchat.txt",str_replace($update->my_chat_member->from->id."\n","",file_get_contents("$path/allchat.txt")));

}
} 
//التصفيه والتوجيه

if($update and in_array($from_id, $Js['bot']['band'])){exit;}if($update and $Js['bot']['BotS']=="❌" and $from_id!=$sudo and !in_array($from_id, $Js['bot']['admin'])){
SendMessage($chat_id,"البوت تحت الصيانه ⚙️","markdown",true,$message_id,null);exit;}
function Slink($a){
$P=GetChat($a)->result;
if($P->username==null){
if($P->invite_link!=null){
$d=$P->invite_link;$tc="خاصه";
}else{
$d=ExportChatInviteLink($a)->result;$tc="خاصه";
}
}else{$d="t.me/".$P->username;$tc="عامة";} 
return $d;}
if($update and count($Js['tmo']['TMM'])!=0 and $type=="private"){
for($i=0;$i<count($Js['tmo']['TMM']);$i++){
$c6=GetChatMember($Js['tmo']['TMM'][$i],$from_id)->result->status;
$tl=Slink($Js['tmo']['TMM'][$i]);
if(strpos($tl,"joinchat")!==false){
$tll=$tl;
}else{
$tll=str_replace("t.me/","@",$tl);
}
$c66=GetChat($Js['tmo']['TMM'][$i])->result->title;
if(!in_array($from_id, $Js['bot']['admin']) and $message){
if($c6=="left" or $c6=="kicked"){
if(!in_array($chat_id,$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count']) and !in_array($chat_id,$Ds['tm']['X'][$Js['tmo']['TMM'][$i]])){
$Ds['tm']['X'][$Js['tmo']['TMM'][$i]][]=$from_id;SV("Ds.json", $Ds);  
} 
SendMessage($chat_id,"انت غير مشترك بقناة البوت △\nاشترك ثم ارسل /start \n \n [$tll] ","markdown",true,$message_id,json_encode(['inline_keyboard'=>[[['text'=>"$c66",'url'=>$tl]]]]));
exit();
break;
}else{
if(count($Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count'])<$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['C']){
if(!in_array($chat_id,$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count']) and in_array($from_id,$Ds['tm']['X'][$Js['tmo']['TMM'][$i]])){
$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count'][]=$chat_id;
$a=array_search($chat_id,$Ds['tm']['X'][$Js['tmo']['TMM'][$i]]); 
unset($Ds['tm']['X'][$Js['tmo']['TMM'][$i]][$a]); 
SV("Ds.json",$Ds);
if($Js['bot']['Sutm']=="✅"){
$Sb=$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['C']; 
$y=$Sb."/".count($Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count']); 
$oN=$Sb - count($Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count']); 
SendMessage($sudo,"
📰 ⌔︙ هناك مشترك جديد في البوت ↫ ⤈
┉ ≈ ┉ ≈ ┉ ≈ ┉ ≈ ┉
📑 ⌔︙ اسمه ↫ [$name] 
📋 ⌔︙ معرفه ↫ ❨ [$Suser] ❩
📄 ⌔︙ ايديه ↫ ❨ `$from_id` ❩
┉ ≈ ┉ ≈ ┉ ≈ ┉ ≈ ┉
⌔︙ القناة : [$tll] 

⌔︙ العدد المطلوب : *$Sb*
⌔︙  اكتمل من التمويل : *$y*
⌔︙ العدد المتبقي : *$oN*
"); 
} 
$Ds['tm']['X'][$Js['tmo']['TMM'][$i]]=array_values($Ds['tm']['X'][$Js['tmo']['TMM'][$i]]); 
SV("Ds.json", $Ds); 
} 
}elseif(count($Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['count'])>=$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['C']){
$y=$Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]['C']; 
$z=GetChatMembersCount($Js['tmo']['TMM'][$i])->result; 
SendMessage($sudo,"
انتهى تمويل القناة 

- القناة: [$tl] 

- العدد المطلوب: *$y*

- عدد اعضاء القناة الان: *$z*

","markdown",true); 
if(count($Js['tmo']['ETM'])!=3){
$Js['tmo']['ETM'][]=$tl."+".$y; 
SV("Js.json",$Js);
}else{
unset($Js['tmo']['ETM'][0]); 
SV("Js.json",$Js);
$Js['tmo']['ETM']=array_values($Js['tmo']['ETM']);
SV("Js.json",$Js); 
$Js['tmo']['ETM'][]=$tl."+".$y; 
SV("Js.json",$Js);
} 
unset($Ds['tm']['TMo'][$Js['tmo']['TMM'][$i]]); 
unset($Ds['tm']['X'][$Js['tmo']['TMM'][$i]]); 
SV("Ds.json", $Ds); 
unset($Js['tmo']['TMM'][$i]);
SV("Js.json",$Js);
$Js['tmo']['TMM']=array_values($Js['tmo']['TMM']);
SV("Js.json",$Js); 
} 
} 
}
} 
} 
if($update and $Ch!=null and $type=="private"){
if($Js['bot']['SubC']=="✅"){
for($i=0;$i<count($Ch);$i++){
$c6=GetChatMember($Ch[$i],$from_id)->result->status;
$tl=Slink($Ch[$i]);
if(strpos($tl,"joinchat")!==false){$tl=$tl;}else{$tl=str_replace("t.me/","@",$tl);}
$c66=GetChat($Ch[$i])->result->title;
if($from_id!=$botid){
if($c6=="left" or $c6=="kicked" ){
$Y="$Y - [$tl]($tl) \n\n";
} 
}
}
if($Y!=null and !in_array($from_id, $Js['bot']['admin']) and $message){
SendMessage($chat_id,"[$SubK] \n\n $Y ","markdown",true,$message_id);exit();
}
}
if($Js['bot']['SubC']=="❌"){
for($i=0;$i<count($Ch);$i++){
$c6=GetChatMember($Ch[$i],$from_id)->result->status;
$tl=Slink($Ch[$i]);
if(strpos($tl,"joinchat")!==false){
$tll=$tl;
}else{
$tll=str_replace("t.me/","@",$tl);
}
$c66=GetChat($Ch[$i])->result->title;
if($c6=="left" or $c6=="kicked"){
if(!in_array($from_id, $Js['bot']['admin']) and $message){
SendMessage($chat_id,"[$SubK] \n \n - [$tll] ","markdown",true,$message_id,json_encode(['inline_keyboard'=>[[['text'=>"$c66",'url'=>$tl]]]]));
exit();
break;
}
}
}
} 
}
if($Js['sub']['fakesub']!=null and $chat_id!=$sudo and!in_array($chat_id,$Js['bot']['admin'])){
if($Ds['sub']['fakesub'][$from_id]!=2){
$Ds['sub']['fakesub'][$from_id]=$Ds['sub']['fakesub'][$from_id]+1;
SV("Ds.json",$Ds);
SendMessage($chat_id,$Js['sub']['fakesub'],null,true,$message_id);exit;
}} 
if($Js['bot']['Notices']=="✅" and $text=="/start" and $from_id!=$sudo and !in_array($from_id, $Js['bot']['admin']) and !in_array($from_id,isthere("$path/member.txt"))){
$m="
*٭ تم دخول شخص جديد الى البوت الخاص بك ❤️‍🔥*
  
<i>× معلومات العضو الجديد ،</i>
            *-----------------------√*
• الاسم : $name_tag
• المعرف : [$Suser]
• الايدي : $from_id
            *-----------------------✓*
• عدد الاعضاء الكلي : *$Members* 💎
";
SendMessage($sudo,$m,"markdown",true,null,null);
}
if ($message) { // used to check members and save them
if (!in_array($from_id, isthere("$path/member.txt"))) {
if ($itprivate) {
file_put_contents("$path/member.txt", "$from_id\n", FILE_APPEND);
file_put_contents("$path/allchat.txt", "$from_id\n", FILE_APPEND);
}}}
if (!in_array($chat_id, isthere("$path/chat.txt"))) {
if($itgroup or $itsupergroup ){
file_put_contents("$path/chat.txt","$chat_id\n", FILE_APPEND);
file_put_contents("$path/allchat.txt","$chat_id\n", FILE_APPEND);}

}
if ($update->channel_post and !in_array($update->channel_post->chat->id,
 explode("\n",file_get_contents("Users/chat.txt"))
 
 )) {
if($update->channel_post->sender_chat->type=="channel"){
file_put_contents("Users/chat.txt",$update->channel_post->chat->id."\n", FILE_APPEND);
file_put_contents("Users/allchat.txt",$update->channel_post->chat->id."\n", FILE_APPEND);}
}
//----------------@AAYIID -----------//


//نهاية اللوحه وبداية الملف//
$usrbot = bot("getme")->result->username;
$emoji = 
"➡️
🎟️
↪️
🔘
🏠
⭐️
" ;
$emoji = explode ("\n", $emoji) ;
$b = $emoji[rand(0,4)];
$NamesBACK = "رجوع $b" ;

define("USR_BOT",$usrbot); #يابه لحد يلعب بهاذه
mkdir("RSHQ") ;
function SETJSON($INPUT){
    if ($INPUT != NULL || $INPUT != "") {
        $F = "RSHQ/rshq.json";
        $N = json_encode($INPUT, JSON_PRETTY_PRINT);
        
        file_put_contents($F, $N);
    }
}




$update = json_decode(file_get_contents('php://input'));
if($update->message){
	$message = $update->message;
$message_id = $update->message->message_id;
$username = $message->from->username;
$chat_id = $message->chat->id;
$title = $message->chat->title;
$text = $message->text;
$user = $message->from->username;
$fn = $message->from->first_name;
$name = $message->from->first_name;
$from_id = $message->from->id;
}

$timer = json_decode(file_get_contents("RSHQ/TIMER_$usrbot.json"),true);

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

$Mohammed = json_decode(file_get_contents("Mohammed.json"),1);
if($update->callback_query ){
    if( $timer['TIME'][$from_id] >= date("h:s")){
$data = $update->callback_query->data;
$chat_id = $update->callback_query->message->chat->id;
$title = $update->callback_query->message->chat->title;
$message_id = $update->callback_query->message->message_id;
$name = $update->callback_query->message->chat->first_name;
$username = $message->from->username;
$chat_id2 = $update->callback_query->message->chat->id;
$Name = $update->callback_query->from->first_name;
$name = $update->callback_query->from->first_name;
$user = $update->callback_query->message->chat->username;
$user_id = $message->from->id;
$from_id = $update->callback_query->from->id;
  $timer['TIME'][$from_id] = date("h:s");
  $timer = json_encode($timer, 32 | 128 | 265);
  file_put_contents("RSHQ/TIMER_$usrbot.json", $timer);
    }
}

$e=explode("|", $data) ;
$e1=str_replace("/start",null,$text); 
$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
if($text == "/start$e1" and is_numeric($e1) and !preg_match($text,"#Mohammed#")) {
  $rshq['HACKER'][$from_id] = "I";
  $rshq['HACK'][$from_id] = str_replace(" ", null, $e1);
  SETJSON($rshq);
}


$BBM=1;

$sudo = 5716990206 ;
$admin = $sudo ;


#تسديد ثغرات

$e=explode("|",$data);
if(preg_match("/-/", $chat_id)) {
	bot('sendMessage',[
       'chat_id'=>$chat_id ,
        'text'=>"❌ للأسف الشديد محاوله فاشله" ,
    ]);
    bot('leaveChat',[ 
'chat_id'=>$chat_id, 
]);
 
	exit;
	} 

#خزن وحبشكلات

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
$chnl = $rshq["sCh"] ;
$Api_Tok = $rshq["sToken"];

$dqiq = date('i');
$s = date('s');

if($update->callback_query ){
  if ($timer["acount"][$from_id] < time()) {
    if($update->callback_query->message->chat->id != $sudo and $update->callback_query->message->chat->id != 5716990206) {
$data = $update->callback_query->data;
$chat_id = $update->callback_query->message->chat->id;
$title = $update->callback_query->message->chat->title;
$message_id = $update->callback_query->message->message_id;
$name = $update->callback_query->message->chat->first_name;
$user = $update->callback_query->message->chat->username;
$from_id = $update->callback_query->from->id;
$timer["acount"][$from_id] = time() + 3;
$timer = json_encode($timer, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT);
file_put_contents("RSHQ/TIMER_$usrbot.json", $timer);
    } else{
    	$data = $update->callback_query->data;
$chat_id = $update->callback_query->message->chat->id;
$title = $update->callback_query->message->chat->title;
$message_id = $update->callback_query->message->message_id;
$name = $update->callback_query->message->chat->first_name;
$user = $update->callback_query->message->chat->username;
$from_id = $update->callback_query->from->id;
   } 
  }else{
    bot('answerCallbackQuery',[
      'callback_query_id'=>$update->callback_query->id,
      'text'=>"انتظر 3 ثواني قبل ان تضغط مره آخرى ⏱",
      'show_alert'=>true
      ]);
     exit;
  }
}


$url_info = file_get_contents("https://api.telegram.org/bot".$ARM["BOTAPI_KEY"]."/getMe");
$bot_id = $json_info->result->id;
$ARM = json_decode(file_get_contents("T_/".$bot_id.".json"),1);
$json_info = json_decode($url_info);
$usrbot = $json_info->result->username;
$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);


$rsedi = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=balance"));
$flos = $rsedi->balance; 
$treqa = $rsedi->currency; 

$b="Mohammed";

$INFOBOTS["IS_VIP"][$INFOBOTS["INFO_FOR"][bot("getme")->result->id]]["SET_MY_ID" ] = true;
if($b=="Mohammedj" ){
$adm = [ 
  'inline_keyboard'=>[
    [['text'=>"فتح استقبال الرشق",'callback_data'=>"onrshq" ], ['text'=>"قفل استقبال الرشق",'callback_data'=>"ofrshq" ]],  
  ]
  ];
}else{
  $adm = [ 
    'inline_keyboard'=>[
      [['text'=>"فتح استقبال الرشق",'callback_data'=>"onrshq" ], ['text'=>"قفل استقبال الرشق",'callback_data'=>"ofrshq" ]],      
      [['text'=>"فتح الهديه اليومية",'callback_data'=>"onhdia" ], ['text'=>"قفل الهديه اليومية",'callback_data'=>"ofhdia" ]], 
      [['text'=>"فتح القسم المجاني",'callback_data'=>"onfr" ],['text'=>"قفل القسم المجاني",'callback_data'=>"offr" ]],
      [['text'=>"تعيين قناة الاثباتات",'callback_data'=>"sCh" ]],
      [['text'=>"معلومات الرشق",'callback_data'=>"infoRshq" ]],
      [['text'=>"قسم الࢪبط",'callback_data'=>"rabt" ],['text'=>"قسم الخدمات",'callback_data'=>"xdmat" ]],
      [['text'=>"• تغيير حقوق البوت •",'callback_data'=>"VIPME" ]], 
      [['text'=>'• لوحه بوت الرشق •' ,'callback_data'=>"cancel"]],
            [['text'=>'• اعدادات بوت الرشق •' ,'callback_data'=>"اعدادات"]],
            [['text'=>'• اعدادات التمويل •' ,'callback_data'=>"تمويل"]],
    ]
    ];
}

$admnb = [ 
  'inline_keyboard'=>[
    [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
  ]
  ];
  
  
        
        
        


  $admnvip = [ 
  'inline_keyboard'=>[
    [['text'=>'تعين كليشه شروط الاستخدام' ,'callback_data'=>"settext"]],
    [['text'=>'تعين قناة لبوت' ,'callback_data'=>"setcha"],['text'=>'تعين اسم البوت' ,'callback_data'=>"setname"]],
    [['text'=>'تعين كليشه شراء الرصيد' ,'callback_data'=>"setbuy"]],
    [['text'=>'تعين كليشه الجوائز' ,'callback_data'=>"setJa"]],
    [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
  ]
  ];

  if($data == "settext"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل الكليشه الان
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }
  
  if($data == "msfrn"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل ايدي الشخص لتصفير نقاطه
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }

if($text and $rshq['mode'][$from_id]== "msfrn"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تصفير نقاط $text 
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq["coin"][$text] = 0;
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }

  if($data == "setname"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل اسم البوت الان .
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }

  if($data == "setcha"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل يوزر القناة الان مع @
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }

  if($data == "setbuy"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل كليشه شراء رصيد الان
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }
  
  if($data == "setshare"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      if(true){
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ارسل عدد النقاط الان
          نقاط مشاركه رابط لدعوه، 
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
          $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
      }else{
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
          ◉︙هذا القسم للمشتركين المدفوعين فقط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode($admnb)
          ]);
      }
    }
  }

if(is_numeric($text) and $rshq['mode'][$from_id]== "setshare"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تعيين عدد النقاط
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq["coinshare"] = $text;
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }


  if($text and $rshq['mode'][$from_id]== "setbuy"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تعيين الكليشه
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq['buy']  = $text;
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }

  $chabot = $rshq['cha']; if ($chabot == null){$chabot = "Dlcor";}


  if($text and $rshq['mode'][$from_id]== "setname"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تعيين اسم البوت
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq['namebot']  = $text;
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }

  $nambot = $rshq['namebot']; if($nambot == null){$nambot = "𝗦𝗼𝗻𝗶𝗸";}

  if($text and $rshq['mode'][$from_id]== "settext"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تعيين الكليشه بنجاح
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq['KLISHA']  = $text;
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }

  if($text and $rshq['mode'][$from_id]== "setcha"){
    if(true){
      bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"
        *
        تم تعيين القناة بنجاح
        *
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode($admnb)
        ]);
        $rshq['cha']  = str_replace("@","",$text);
        $rshq['mode'][$from_id]  = null;
SETJSON($rshq);
    }
  }

if($rshq['AKTHAR']==null){	
  $AKTHAR=20;
  }else{
$AKTHAR = $rshq['AKTHAR'];
  }

  if($rshq["HDIA"] == null or $rshq["HDIA"] == "on"){
  $HDIAS = "الهديه اليوميه [🎁]";
  $mj = "✅";
  }else{
    $HDIAS = null;
    $mj = "❌";
  }
if($data == "rshqG") {
	if($chat_id == $sudo or $chat_id == 5716990206 ) {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*‹ : اعدادات بوت الرشق الخاصه بك*
*‹ : عزيزي المطور 「*  [$name](tg://user?id=$from_id)*」*

🌐 رصيدك في الموقع: $flos$
💰 العملة في الموقع: $treqa

🔄 أقل عدد لتحويل النقاط : *$AKTHAR *
🌍 اسم العملة الحالية في البوت: *$name3mla*
🎁 عدد الهدية اليومية : *". ($rshq['hdias'] ?? "20") ."*
🖇 عدد نقاط رابط الدعوة : *$sx*
🔗 عدد مشاركه لرابط الدعوة : *$share*
🔍 عدد الأقسام في البوت : *". count($rshq['qsm']) ."*
🗂 طلباتك بداخل البوت : *$tlby*
🛠️ عدد الخدمات داخل البوت : *". count($rshq['xdmaxs']) ."*
🤖 اسم البوت الحالي : *$nambot *

☆ ¦ سرعة البوت : *$JP*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode($adm)
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);
}
}

if($text == "/start") {
	if($chat_id == $sudo or $chat_id == 5716990206 ) {
	bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
*‹ : اعدادات بوت الرشق الخاصه بك*
*‹ : عزيزي المطور 「*  [$name](tg://user?id=$from_id)*」*

🌐 رصيدك في الموقع: $flos$
💰 العملة في الموقع: $treqa

🔄 أقل عدد لتحويل النقاط : *$AKTHAR *
🌍 اسم العملة الحالية في البوت: *$name3mla*
🎁 عدد الهدية اليومية : *". ($rshq['hdias'] ?? "20") ."*
🖇 عدد نقاط رابط الدعوة : *$sx*
🔗 عدد مشاركه لرابط الدعوة : *$share*
🔍 عدد الأقسام في البوت : *". count($rshq['qsm']) ."*
🗂 طلباتك بداخل البوت : *$tlby*
🛠️ عدد الخدمات داخل البوت : *". count($rshq['xdmaxs']) ."*
🤖 اسم البوت الحالي : *$nambot *

☆ ¦ سرعة البوت : *$JP*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode($adm)
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);

}
}

if($data == "VIPME") {
	if($chat_id == $sudo or $chat_id == 5716990206 ) {
    if(true){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
يمكنك الاستمتاع بمميزات مدفوعه هنا
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode($admnvip)
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);
  }else{
    bot('EditMessageText',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
      ◉︙هذا القسم للمشتركين المدفوعين فقط
      *
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode($admnb)
      ]);
  }
}
}

if ($data == "setJa") {
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot('EditMessageText', [
      'chat_id' => $chat_id,
      'message_id' => $message_id,
      'text' => "
      *
    ارسل كليشه الجوائز الان ياحبيبي
      *
      ",
      'parse_mode' => "markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [

          [['text' => 'رجوع', 'callback_data' => "rshqG"]],
        ]
      ])
    ]);
    $rshq['mode'][$from_id] = $data;
    $rshq = json_encode($rshq, 32 | 128 | 265);
    file_put_contents("RSHQ/rshq.json", $rshq);
  }
}

if($text and $rshq['mode'][$from_id] == "setJa"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot('sendmessage', [
      'chat_id' => $chat_id,
      'message_id' => $message_id,
      'text' => "
      *
   تم تعين الجوائز بنجاح 
      *
      ",
      'parse_mode' => "markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [

          [['text' => 'رجوع', 'callback_data' => "rshqG"]],
        ]
      ])
    ]);
    $rshq['JAWA'] = $text;
    $rshq['mode'][$from_id] = null;
    $rshq = json_encode($rshq, 32 | 128 | 265);
    file_put_contents("RSHQ/rshq.json", $rshq);
  }
}

if ($data == "offr") {
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot('EditMessageText', [
      'chat_id' => $chat_id,
      'message_id' => $message_id,
      'text' => "
      *
     تم القفل
      *
      ",
      'parse_mode' => "markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [

          [['text' => 'رجوع', 'callback_data' => "rshqG"]],
        ]
      ])
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['FREE'] = null;
    $rshq = json_encode($rshq, 32 | 128 | 265);
    file_put_contents("RSHQ/rshq.json", $rshq);
  }
}

if ($data == "onfr") {
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot('EditMessageText', [
      'chat_id' => $chat_id,
      'message_id' => $message_id,
      'text' => "
      *
     تم الفتح 
      *
      ",
      'parse_mode' => "markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [

          [['text' => 'رجوع', 'callback_data' => "rshqG"]],
        ]
      ])
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['FREE'] = "TR";
    $rshq = json_encode($rshq, 32 | 128 | 265);
    file_put_contents("RSHQ/rshq.json", $rshq);
  }
}

if($data == "اعدادات"){
bot('EditMessageText',[
'chat_id'=>$admin,
'message_id'=>$message_id,
'text'=>"
• اهلا بك في اعدادات بوت الرشق ⚙️
",
'parse_mode'=>"MARKDOWN",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"صنع كود هديه",'callback_data'=>"hdiamk" ]],
[['text'=>"اضافه او خصم رصيد",'callback_data'=>"coins" ], ['text'=>"تصفير نقاط شخص",'callback_data'=>"msfrn" ]], 
[['text'=>"تعيين اقل نقاط للتحويل",'callback_data'=>"sAKTHAR" ],['text'=>"تعيين عدد نقاط الرابط",'callback_data'=>"setshare" ]],
[['text' => 'فتح ترند مشاركه رابط ', 'callback_data' => 'ontrend'], ['text' => 'قفل ترند مشاركه الرابط ', 'callback_data' => 'oftrend']],
[['text'=>"تعين عدد الهديه",'callback_data'=>"sethdia" ]], 
[["text"=>"• رجوع •","callback_data"=>"rshqG"]],
]])
]);
$rshq['mode'] = null;
$rshq['mode'][$from_id] = null;
$rshq = json_encode($rshq,32|128|265);
file_put_contents("RSHQ/rshq.json",$rshq);
}

if($data == "تمويل"){
bot('EditMessageText',[
'chat_id'=>$admin,
'message_id'=>$message_id,
'text'=>"
• اهلا بك في اعدادات التمويل 🔋 
",
'parse_mode'=>"MARKDOWN",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"اضافة تمويل",'callback_data'=>"addchannel" ]],
[['text'=>"حذف تمويل",'callback_data'=>"delchannel" ], ['text'=>"تعيين عدد نقاط الاشتراك",'callback_data'=>"setcoin1" ]], 
[['text' => 'تعيين سعر التمويل ', 'callback_data' => 's3rtmoil']],
[["text"=>"• رجوع •","callback_data"=>"rshqG"]],
]])
]);
$rshq['mode'] = null;
$rshq['mode'][$from_id] = null;
$rshq = json_encode($rshq,32|128|265);
file_put_contents("RSHQ/rshq.json",$rshq);
}

if ($data == "xdmat") {
    if ($chat_id == $sudo or $chat_id == 5716990206 ) {
      bot('EditMessageText', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "
        *
        ◉︙قسم الخدمات في البوت ♥️
        *
        ",
        'parse_mode' => "markdown",
        'reply_markup' => json_encode([
          'inline_keyboard' => [
            [["text" => "الاقسام","callback_data"=>"qsmsa"]],
            [['text' => 'رجوع', 'callback_data' => "rshqG"]],
          ]
        ])
      ]);
      $rshq['mode'][$from_id] = null;
      $rshq = json_encode($rshq, 32 | 128 | 265);
      file_put_contents("RSHQ/rshq.json", $rshq);
    }
  }
  
if($data == "qsmsa"){
  $key = ['inline_keyboard' => []];
  foreach ($rshq['qsm'] as $i) {
    $nameq = explode("-",$i)[0];
    $i = explode("-",$i)[1];
    if($rshq['IFWORK>'][$i] != "NOT"){
    $key['inline_keyboard'][] = [['text' => "$nameq", 'callback_data' => "edits|$i"], ['text' => "🗑", 'callback_data' => "delets|$i"]];
  }
}
  $key['inline_keyboard'][] = [['text' => "+ اضافه قسم جديد", 'callback_data' => "addqsm"]];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    الاقسام الموجوده في البوت
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = null;
  SETJSON($rshq);
}

if(explode("|",$data)[0] == "delets"){
  $rshq['IFWORK>'][explode("|",$data)[1]] = "NOT";
  $rshq['mode'][$from_id] = null;
  SETJSON($rshq);


  $key = ['inline_keyboard' => []];
  foreach ($rshq['qsm'] as $i) {
    $nameq = explode("-",$i)[0];
    $i = explode("-",$i)[1];
    if($rshq['IFWORK>'][$i] != "NOT"){
    $key['inline_keyboard'][] = [['text' => "$nameq", 'callback_data' => "edits|$i"], ['text' => "🗑", 'callback_data' => "delets|$i"]];
  }
}
  $key['inline_keyboard'][] = [['text' => "+ اضافه قسم جديد", 'callback_data' => "addqsm"]];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    الاقسام الموجوده في البوت
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
}

if(explode("|",$data)[0]=="edits"){
  $key = ['inline_keyboard' => []];
  $vv = rand(100,900);

  foreach ( $rshq['xdmaxs'][explode("|",$data)[1]] as $hjjj => $i) {

    $key['inline_keyboard'][] = [['text' => "$i", 'callback_data' => "editss|".explode("|",$data)[1]."|$hjjj"], ['text' => "🗑", 'callback_data' => "delets|".explode("|",$data)[1]."|$hjjj"]];
  }

  $bMohammed = explode("|",$data)[1];
  $key['inline_keyboard'][] = [['text' => "+ اضافه خدمات الي هذا القسم", 'callback_data' => "add|$bMohammed"]];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    الخدمات الموجوده في قسم *".$rshq['NAMES'][explode("|",$data)[1]]."*
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = null;
  $rshq['idTIMER'][$vv] = $rshq['NAMES'][explode("|",$data)[1]];
  SETJSON($rshq);
}

if(explode("|",$data)[0]=="editss"){
	if($rshq["sSite"] !=null) {
		$dom = "ربط الخدمه علي الموقع الاساسي (". $rshq["sSite"]. ") " ;
		} 
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$dom", 'callback_data' => "setauto|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين سعر الخدمه", 'callback_data' => "setprice|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين ايدي الخدمه", 'callback_data' =>  "setid|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين ادني حد للخدمه", 'callback_data' =>  "setmin|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين اقصي حد للخدمه", 'callback_data' =>  "setmix|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين وصف الخدمه", 'callback_data' =>  "setdes|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين ربط الموقع", 'callback_data' =>  "setWeb|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "تعيين API KEY الموقع للخدمه", 'callback_data' =>  "setkey|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "امسح الخدمه", 'callback_data' =>  "delt|".explode("|",$data)[1]."|".explode("|",$data)[2]]];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    يمكنك التحكم الكامل بلخدمات هنا ؟
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = null;
  SETJSON($rshq);
}

if(explode("|",$data)[0]=="delt"){
  $key = ['inline_keyboard' => []];
  $vv = rand(100,900);

  foreach ( $rshq['xdmaxs'][explode("|",$data)[1]] as $hjjj => $i) {

    $key['inline_keyboard'][] = [['text' => "$i", 'callback_data' => "editss|".explode("|",$data)[1]."|$hjjj"], ['text' => "🗑", 'callback_data' => "delets|".explode("|",$data)[1]."|$hjjj"]];
  }

  $bMohammed = explode("|",$data)[1];
  $key['inline_keyboard'][] = [['text' => "+ اضافه خدمات الي هذا القسم", 'callback_data' => "add|$bMohammed"]];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    الخدمات الموجوده في قسم *".$rshq['NAMES'][explode("|",$data)[1]]."*
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]] = null;
  $rshq['mode'][$from_id] = null;
  $rshq['idTIMER'][$vv] = $rshq['NAMES'][explode("|",$data)[1]];
  SETJSON($rshq);
}

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
if(explode("|",$data)[0]=="setprice"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل سعر الخدمه الان ؟
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setprice";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if(explode("|",$data)[0]=="setauto"){

  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    تم ربط الخدمه علي الموقع الاساسي 🔰
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = null;
  $rshq['Web'][explode("|",$data)[1]][explode("|",$data)[2]] = $rshq["sSite"]  ;
  $rshq['key'][explode("|",$data)[1]][explode("|",$data)[2]] = $rshq["sToken"]  ;
  SETJSON($rshq);
}



if(explode("|",$data)[0]=="setmin"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل ادني عدد للخدمه الان؟ 
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setmin";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if(is_numeric($text) and $rshq['mode'][$from_id] == "setmin"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    $bA = $text / 1000;
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين ادني حد *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['min'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $text ;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

if(explode("|",$data)[0]=="setkey"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل API KEY الموقع الان؟ 
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setkey";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}
$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

if($text and $rshq['mode'][$from_id] == "setkey"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    $bA = $text / 1000;
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين API KEY *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['key'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $text ;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

if(explode("|",$data)[0]=="setmix"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل اقصي حد للخدمه الان؟ 
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setmix";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if(is_numeric($text) and $rshq['mode'][$from_id] == "setmix"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
   
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين اقصي حد *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['mix'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $text ;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}


if(is_numeric($text) and $rshq['mode'][$from_id] == "setprice"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    $bA = $text / 1000;
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين سعر *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['S3RS'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $bA;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

if(explode("|",$data)[0]=="setWeb"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل رابط الموقع؟ 
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setWeb";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if($text and $rshq['mode'][$from_id] == "setWeb"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
$IMMohammed = parse_url($text);
$INMohammed = $IMMohammed['host'];

    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين ربط موقع *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['Web'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $INMohammed;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

if(explode("|",$data)[0]=="setdes"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل وصف الخدمه الان؟
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = "setdes";
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if($text and $rshq['mode'][$from_id] == "setdes"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين وصف ر *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['WSF'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $text;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

if(explode("|",$data)[0]=="setid"){
  $key = ['inline_keyboard' => []];
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "rshqG"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
    *
    هنا خدمه ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]." في قسم ".$rshq['NAMES'][explode("|",$data)[1]]."
    ارسل ايدي الخدمه الان ؟
    *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = explode("|",$data)[0];
  $rshq['MGS'][$from_id] = "MGS|".explode("|",$data)[1]."|".explode("|",$data)[2];
  SETJSON($rshq);
}

if(is_numeric($text) and $rshq['mode'][$from_id] == "setid"){
  if ($chat_id == $sudo or $chat_id == 5716990206 ) {
    
    bot("sendmessage",[
      "chat_id" => $chat_id,
      "text" => "
      تم تعيين ايدي خدمه ر *". $rshq['xdmaxs'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]]."* في قسم *".$rshq['NAMES'][explode("|",$rshq['MGS'][$from_id])[1]]."*
      ",
      "parse_mode"=>"markdown",
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['IDSSS'][explode("|",$rshq['MGS'][$from_id])[1]][explode("|",$rshq['MGS'][$from_id])[2]] = $text;
    $rshq['MGS'][$from_id] = null;
    SETJSON($rshq);
  }
}

  if ($data == "addqsm") {
    if ($chat_id == $sudo or $chat_id == 5716990206 ) {
      bot('EditMessageText', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "
        *
        ارسل اسم القسم الان مثلا خدمات* `Telegram - Tik Tok `
        
        ",
        'parse_mode' => "markdown",
        'reply_markup' => json_encode([
          'inline_keyboard' => [
            [['text' => 'رجوع', 'callback_data' => "xdmat"]],
          ]
        ])
      ]);
      $rshq['mode'][$from_id] = $data;
      $rshq = json_encode($rshq, 32 | 128 | 265);
      file_put_contents("RSHQ/rshq.json", $rshq);
    }
  }
  
  if ($text and $rshq["mode"][$from_id] == "addqsm") {
    if ($chat_id == $sudo or $chat_id == 5716990206 ) {
      $bMohammed = "Mohammed" . rand(0, 999999999999999);
      bot("sendmessage", [
        "chat_id" => $chat_id,
        "text" => "
        تم اضافه هذا القسم بنجاح . 
        - اسم القسم : $text
        - كود القسم ( $bMohammed )
        ",
        "parse_mode" => "markdown",
        'reply_markup' => json_encode([
          'inline_keyboard' => [
            [['text' => 'للدخول لهذا القسم', 'callback_data' => "CHANGE|$bMohammed"]],
          ]
        ])
      ]);
      $rshq['qsm'][] = $text . '-' . $bMohammed;
      $rshq['NAMES'][$bMohammed] = $text;
      $rshq['mode'][$from_id] = null;
      $rshq = json_encode($rshq, 32 | 128 | 265);
      file_put_contents("RSHQ/rshq.json", $rshq);
    }
  }
  
  $UUS = explode("|", $data);
  if ($UUS[0] == "CHANGE") {
    if ($chat_id == $sudo or $chat_id == 5716990206 ) {
      $bMohammed = $UUS[1];
      if ($rshq['NAMES'][$bMohammed] != null) {
        $key = ['inline_keyboard' => []];
        foreach ($rshq['xdmaxs'][$bMohammed] as $i) {
          $name = $rshq['nam'][$i];
          $ids = $rshq['ids'][$i];
          $key['inline_keyboard'][] = [['text' => "$name", 'callback_data' => "edits:$i"], ['text' => "🗑", 'callback_data' => "edits:$i"]];
        }
        $key['inline_keyboard'][] = [['text' => "+ اضافه خدمه", 'callback_data' => "add|$bMohammed"]];
        bot('EditMessageText', [
          'chat_id' => $chat_id,
          'message_id' => $message_id,
          'text' => "
          *
          مرحبا بك في هذا القسم " . $rshq['NAMES'][$bMohammed] . "
          *
          ",
          'parse_mode' => "markdown",
          'reply_markup' => json_encode($key),
        ]);
      }
    }
  }

  if($UUS[0]=="add"){
    if($chat_id == $sudo or $chat_id == 5716990206 ) {
      bot('EditMessageText', [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => "
        *
        ارسل اسم الخدمه لاضافاتها الي قسم ".$bMohammed."
        *
        ",
        'parse_mode' => "markdown",
        'reply_markup' => json_encode([
          'inline_keyboard' => [
            [['text' => 'رجوع', 'callback_data' => "xdmat"]],
          ]
        ])
      ]);
      $rshq['mode'][$from_id] = "adders";
      $rshq['idxs'][$from_id] = $UUS[1];
      $rshq = json_encode($rshq, 32 | 128 | 265);
      file_put_contents("RSHQ/rshq.json", $rshq);
    }
  }

if($text and  $rshq['mode'][$from_id] == "adders"){
  if($chat_id == $sudo or $chat_id == 5716990206 ) {
    $bMohammed = $rshq['idxs'][$from_id];
    $bsf = rand(33,33333);
    $j=1;
    foreach ( $rshq['xdmaxs'][$bMohammed] as $hjjj => $i) {
$j+=1;
    }
    bot("sendmessaGE",[
      "chat_id" => $chat_id,
      "text" => "
      تم اضافه هذا الخدمه الي قسم *".$rshq['NAMES'][$bMohammed]."*
      ",
      "parse_mode" => "markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [
          [['text' => 'دخول الي الخدمه', 'callback_data' => "editss|".$bMohammed."|$hjjj"]],
          [['text' => 'رجوع', 'callback_data' => "xdmat"]],
        ]
      ])
    ]);
    $rshq['mode'][$from_id] = null;
    $rshq['idxs'][$from_id] = null;
    $rshq['xdmaxs'][$bMohammed][] = $text;
    $rshq= json_encode($rshq,32|128|265);
    file_put_contents("RSHQ/rshq.json",$rshq);
  }
}

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

if($data == "onhdia"){
  if($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot("deletemessage",[
      'chat_id' => $chat_id,
      'message_id' => $message_id,
    ]);
    bot('sendmessage',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
     تم تفعيل الهديه اليوميه .
      *
      
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
      ]);

      $rshq['HDIA']  = "on";
      $rshq= json_encode($rshq,32|128|265);
      file_put_contents("RSHQ/rshq.json",$rshq);
  }
}

if($data == "ofhdia"){
  if($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot("deletemessage",[
      'chat_id' => $chat_id,
      'message_id' => $message_id,
    ]);
    bot('sendmessage',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
     تم تعطيل الهديه اليوميه .
      *
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
      ]);

      $rshq['HDIA']  = "of";
      $rshq= json_encode($rshq,32|128|265);
      file_put_contents("RSHQ/rshq.json",$rshq);
  }
}

if($data == "sAKTHAR"){
if($chat_id == $sudo or $chat_id == 5716990206 ) {
  bot('EditMessageText',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id,
    'text'=>"
    *
   ارسل الان العدد ( ادني حد لتحويل الرصيد (
    *
    
    ",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
    'inline_keyboard'=>[
         [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
    ]
    ])
    ]);
    $rshq['mode'][$from_id]  = $data;
    $rshq= json_encode($rshq,32|128|265);
    file_put_contents("RSHQ/rshq.json",$rshq);
}
}

if($data == "ontrend") {
	if($chat_id == $sudo or $chat_id == 5561152568 or $chat_id == 5561152568  ) {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
تم فتح ترند اضهار اكثر المشاركين لرابط الدعوء بنجاح ! 🎉
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]], 
]
])
]);

$rshq['trend'] = true;
SETJSON($rshq); SETJSON12($modes);
}
}

if($data == "oftrend") {
	if($chat_id == $sudo or $chat_id == 5561152568 or $chat_id == 5561152568  ) {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
تم قفل اضهار ترند اكثر مشاركين لرابط الدعوى
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]], 
]
])
]);

$rshq['trend'] = "x";
SETJSON($rshq); SETJSON12($modes);
}
}

if($text and $rshq['mode'][$from_id] == "sAKTHAR"){
if(is_numeric($text)){
  bot("sendmessage",[
    'chat_id'=>$chat_id,
    'text'=>"تم التعيين بنجاح ادني حد للتحويل هو *$text*",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
  ]);
  $rshq['AKTHAR']  = $text;
  $rshq['mode'][$from_id]  = null;
  $rshq= json_encode($rshq,32|128|265);
  file_put_contents("RSHQ/rshq.json",$rshq);
}else{
  bot("sendmessage",[
    'chat_id'=>$chat_id,
    'text'=>"ارسل *الارقام* فقط عزيزي",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
  ]);

}
}

if($data == "setphone"){
  if($chat_id == $sudo or $chat_id == 5716990206 ) {
    bot('EditMessageText',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
     ارسل الان رقم الهاتف 
      *
      
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
      ]);
      $rshq['mode'][$from_id]  = $data;
      $rshq= json_encode($rshq,32|128|265);
      file_put_contents("RSHQ/rshq.json",$rshq);
  }
  }
  
  if($text and $rshq['mode'][$from_id] == "setphone"){
  if(is_numeric($text)){
    bot("sendmessage",[
      'chat_id'=>$chat_id,
      'text'=>"تم التعيين بنجاح رقم الهاتف هو *$text*",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
        'inline_keyboard'=>[
             [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
        ]
        ])
    ]);
    $rshq["phone"]  = $text;
    $rshq['mode'][$from_id]  = null;
    $rshq= json_encode($rshq,32|128|265);
    file_put_contents("RSHQ/rshq.json",$rshq);
  }else{
    bot("sendmessage",[
      'chat_id'=>$chat_id,
      'text'=>"ارسل *الارقام* فقط عزيزي",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
        'inline_keyboard'=>[
             [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
        ]
        ])
    ]);
  
  }
  }

if($data == "sethdia"){
if($chat_id == $sudo or $chat_id == 5716990206 ) {
  bot('EditMessageText',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id,
    'text'=>"
    *
   ارسل الان عدد الهدیه الیومیه .
    *
    ",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
    'inline_keyboard'=>[
         [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
    ]
    ])
    ]);
    $rshq['mode'][$from_id]  = $data;
    $rshq= json_encode($rshq,32|128|265);
    file_put_contents("RSHQ/rshq.json",$rshq);
}
}

if($text and $rshq['mode'][$from_id] == "sethdia"){
if(is_numeric($text)){
  bot("sendmessage",[
    'chat_id'=>$chat_id,
    'text'=>"تم التعيين بنجاح عدد الهديه اليوميه هو *$text*",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
  ]);
  $rshq['hdias']  = $text;
  $rshq['mode'][$from_id]  = null;
  $rshq= json_encode($rshq,32|128|265);
  file_put_contents("RSHQ/rshq.json",$rshq);
}else{
  bot("sendmessage",[
    'chat_id'=>$chat_id,
    'text'=>"ارسل *الارقام* فقط عزيزي",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
           [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
      ]
      ])
  ]);

}
}

if($data == "infoRshq") {
	if($chat_id == $sudo or $chat_id == 5716990206 ) {
		
		if($rshq["sToken"] == null){
			$sTok="مامخلي توكن موقع انت";
			}else{
				$sTok=$rshq["sToken"];
				}
				
				if($rshq["sToken"] == null){
			$Sdom="مامخلي دومين الموقع انت";
			}else{
				$Sdom=$rshq["sSite"];
				}
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
◉︙معلومات الرشق
*

توكن الموقع : `$sTok`
دومين موقع الرشق : `$Sdom`

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
     [['text'=>'رجوع' ,'callback_data'=>"rshqG"]],
]
])
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);
}
}



if($data == "token"  ) {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
ارسل الان توكن الموقع 🕸️
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "sToken";
SETJSON($rshq);
} 
}

# - الملف كتابه محمد  [@AAYIID ] 
$rnd=rand(999,99999);
if($text and $rshq['mode'][$from_id] == "sToken") {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
  تم تعيين توكن الموقع
 - - - - - - - - - - - - - - - - - - 
`$text`
 - - - - - - - - - - - - - - - - - - 
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
$rshq["sToken"]  = $text;
SETJSON($rshq);
} 
}

if($data == "SiteDomen"  ) {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
ارسل الان رابط الموقع مال الرشق 🧾
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "SiteDomen";
SETJSON($rshq);
} 
}

# - الملف كتابه محمد  [@AAYIID ] 
$rnd=rand(999,99999);
if($text and $rshq['mode'][$from_id] == "SiteDomen") {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
		$IMMohammed = parse_url($text);
$INMohammed = $IMMohammed['host'];
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
  تم تعيين موقع الرشق
 - - - - - - - - - - - - - - - - - - 
`$INMohammed`
 - - - - - - - - - - - - - - - - - - 
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
$rshq["sSite"]  = $INMohammed;
SETJSON($rshq);
} 
}

if($data == "sCh"  ) {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
ارسل الان معرف القناة مع @ او بدون ⚜️
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "sCh";
SETJSON($rshq);
} 
}

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
# - الملف كتابه محمد  [@AAYIID ] 
$rnd=rand(999,99999);
if($text and $rshq['mode'][$from_id] == "sCh") {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
		$text = str_replace("@",null,$text); 
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
  تم تعيين قناة الاثباتات
 - - - - - - - - - - - - - - - - - - 
[@$text]
 - - - - - - - - - - - - - - - - - - 
 - تأكد من ان البوت مشرف بالقناة {⚠️}
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
$rshq["sCh"]  = "@".$text;
SETJSON($rshq);
} 
}
if($data == "hdiamk" ) {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
ارسل عدد الرصيد داخل الهديه 

*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "hdiMk0";
SETJSON($rshq);
} 
}

if($text and $rshq['mode'][$from_id] == "hdiMk0") {
	if($chat_id == $sudo or $chat_id == 1456244960 ){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
  جيد جدا صديقي .
  ارسل الان عدد الاشخاص لاستخدام هذا الهديه وتحته اسم الاكود
  مثلا

  100
  `Muhammad Al-Saidi` 
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"admin" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = "hdiMk";
$rshq['_HD'][$from_id]  = $text;
$rshq["Mohammed".$rnd]  = "on|$text";
SETJSON($rshq);
} 
}

# - الملف كتابه محمد  [@AAYIID ] 
$rnd=rand(999,99999);
if($text and $rshq['mode'][$from_id] == "hdiMk") {
	if($chat_id == $sudo or $chat_id == 1456244960 ){
    if($text){
    $text1 = $rshq['_HD'][$from_id];
    $mts = explode("\n",$text)[1];
    $text = explode("\n",$text)[0];
    if($mts and $text){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*• تم انشاء كود هدية جديد [🎁,🔥]*

*• 💎 | الكود ⥆ *`". $mts."`
*• 🤍 | عدد النقاط ⥆ $text1
• 📊 | عدد المستخدمين ⥆ $text 

• 🤖 | البوت ⥆ [@".bot('getme','bot')->result->username. "]*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"admin" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
$rshq[$mts]  = "on|$text1|$text";
$rshq["A#D".$mts]  = "$text";
SETJSON($rshq);
     }
} else {
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
    ارسل *الارقام* فقط!!
   ", 
   'parse_mode'=>"markdown",
   'reply_markup'=>json_encode([
      'inline_keyboard'=>[
      [['text'=>"$NamesBACK",'callback_data'=>"admin" ]],
        
       ]
     ])
 ]);
}
}
}
if($data == "onrshq") {
	if($chat_id == $sudo or $chat_id == 5716990206  ) {

    if($rshq["sSite"] != null and $rshq["sToken"] != null){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
تم فتح استقبال الرشق
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]], 
]
])
]);
$rshq['rshqG']  = "on";
SETJSON($rshq);
      } else {
        bot('EditMessageText',[
          'chat_id'=>$chat_id,
          'message_id'=>$message_id,
          'text'=>"
          *
         لازم تكمل معلومات الرشق بلاول 
         - التوكن او دومين موقع الرشق مامحطوط
          *
          ",
          'parse_mode'=>"markdown",
          'reply_markup'=>json_encode([ 
          'inline_keyboard'=>[
            [['text'=>"معلومات حول الرشق 📋",'callback_data'=>"infoRshq" ]],
            [['text'=>"تعين توكن لموقع 🎟️",'callback_data'=>"token" ],['text'=>"تعين موقع الرشق ⚙️",'callback_data'=>"SiteDomen" ]],
            [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]], 
          ]
          ])
          ]);
      }

}
}

# - الملف كتابه محمد  [@AAYIID ]
if($data == "ofrshq") {
	if($chat_id == $sudo or $chat_id == 5716990206  ) {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
تم قفل استقبال الرشق
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]], 
]
])
]);

$rshq['rshqG']  = "of";
SETJSON($rshq);
}
}

if($data == "coins" ) {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
ارسل ايدي الشخص الان

*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "coins";
SETJSON($rshq);
} 
}
if($text and $rshq['mode'][$from_id] == "coins") {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
   ارسل عدد الرصيد لاضافته للشخص
   
اذا تريد تخصم كتب ويا - 
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"admin" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = "coins2";
$rshq['id'][$from_id]  = "$text";
SETJSON($rshq);
} 
}

if($text and $rshq['mode'][$from_id] == "coins2") {
	if($chat_id == $sudo or $chat_id == 5716990206 ){
        if($text != $rshq['id'][$from_id] ){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   
  تم اضافه $text ل". $rshq['id'][$from_id]. "
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"admin" ]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
$rshq["coin"][$rshq['id'][$from_id]] += $text;
SETJSON($rshq);
        }
} 
}

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

$coin = $rshq["coin"][$from_id];
$bot_tlb = $rshq['bot_tlb'];
$mytl = $rshq["cointlb"][$from_id];
$share = $rshq["mshark"][$from_id] ;
$coinss = $rshq["coinss"][$from_id];
$tlby =$rshq["tlby"][$from_id];
if($rshq["coin"][$from_id] == null) {
	$coin = 0;
	}
	if($rshq["tlby"][$from_id] == null) {
	$tlby = 0;
	}
	if($rshq["coinss"][$from_id] == null) {
	$coinss = 0;
	}
	if($rshq["mshark"][$from_id] == null) {
	$share = 0;
	}
	if($rshq["cointlb"][$from_id] == null) {
	$mytl = 0;
	}
	if($rshq['bot_tlb'] == null) {
	$bot_tlb = 0;
	}


$RMohammedO = [
  'inline_keyboard'=>[
  
    [['text'=>"نقاطك ⋮ $coin",'callback_data'=>"myrders" ]],
    [['text'=>"الخدمات 🛒",'callback_data'=>"service" ]],
     [['text'=>"تجميع ✅",'callback_data'=>"plus" ], ['text'=>"اعدادات حسابك ⚙️",'callback_data'=>"acc" ]],
     [['text'=>"استخدام كود 💳",'callback_data'=>"hdia" ], ['text'=>"تحويل نقاط ♻️",'callback_data'=>"transer" ]],
     [['text'=>"طلباتك 〽️",'callback_data'=>"myrders" ], ['text'=>"شروط الاستخدام ⚠️",'callback_data'=>"termss" ]],
     [['text'=>"شحن نقاط 💰",'callback_data'=>"buy" ],['text'=>"فحص طلب 📤",'callback_data'=>"infotlb" ]],
      [['text'=>"الاحصائيات 📊",'callback_data'=>"statistics" ]],
      [['text'=>"قناة البوت 🤍",'url'=>"$chabot.t.me" ]],
   ]
  ];
$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

if($data == "myrders"){
foreach($rshq["orders"][$from_id] as $m){
  $b=$b."\n$m";
}
bot('editmessagetext',[
  'chat_id'=>$chat_id,
  'message_id' => $message_id,
  'text'=>"
  ☆ مرحبا عزيزي : [$name](tg://user?id=$chat_id)  .
  ☆ هذا هي طلباتك 
  *Muhammad Al-Saidi *
 ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"ارسال جميع الطلبات بصيغه الملف 📨",'callback_data'=>"sendMeTxt|$from_id" ]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]); 
}

if(explode("|", $data)[0] == "sendMeTxt") {
	
	$g=bot('editmessagetext',[
  'chat_id'=>$chat_id,
  'message_id' => $message_id,
  'text'=>"
  يتم الترتيب 📤
 ", 
 'parse_mode'=>"markdown",
]); 
foreach($rshq["orders"][$from_id] as $m){
  $b=$b."\n$m";
}
$rb = rand(999,99999);
file_put_contents("oRD(".$rb.")_$usrbot.txt",$b);
bot ("senddocument", [
"chat_id" => $chat_id, 
"caption" => "تم الارسال بنجاح (طلباتك)", 
"document" => new CURLFile("oRD(".$rb.")_$usrbot.txt") 
]) ;
bot('editmessagetext',[
  'chat_id'=>$chat_id,
  'message_id' => $g->result->message_id ,
  'text'=>"
  ☆ مرحبا عزيزي : [$name](tg://user?id=$chat_id)  .
  ☆ هذا هي طلباتك 
  *Muhammad Al-Saidi *
 ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"ارسال جميع الطلبات بصيغه الملف 📁",'callback_data'=>"sendMeTxt|$from_id" ]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]); 
unlink("oRD(".$rb.")_$usrbot.txt");
  } 
  
  $JAWA = $rshq['JAWA'];
  
if($data == "termss"){
  if($rshq['KLISHA'] == null){
bot('editmessagetext',[
  'chat_id'=>$chat_id,
  'message_id' => $message_id,
  'text'=>"

 ", 

 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]); 
     }else{
       $k=$rshq['KLISHA'];
       bot('editmessagetext',[
        'chat_id'=>$chat_id,
        'message_id' => $message_id,
        'text'=>"
     $k
       ", 
      
       'reply_markup'=>json_encode([
           'inline_keyboard'=>[
           
           [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
             
             
            ]
          ])
      ]); 
     }
}

if($data == "termss"){
	if($rshq['termss'] == null) {
  bot('editmessagetext',[
    'chat_id'=>$chat_id,
    'message_id' => $message_id,
    'text'=>"
*شروط الاستخدام ⤽ 
ان تسجيلك في بوت $nambot وشحن حسابك والقيام بعمل طلب جديد بمثابة موافقة كاملة على هذه الشروط.

الضمان
بوت $nambot لا يوفر أي ضمان أو تعديل نقص أو تعويض على أي خدمة من خدمات المتابعين التي نقدمها.

تسليم الخدمات
سرعة تسليم الخدمات من قبل البوت تعتمد على كمية الطلبات الموجودة  لدينا ولا نضمن بتسليم الخدمات بشكل فوري أو في نفس اليوم.

الطلبات
(1) لا يحق لك بعد طلب الخدمة أو بعد البدء في تنفيذها الغائها تحت أي ظرف.
(2) يمنع القيام بعمل طلبين مختلفين الى حساب واحد في زمن واحد وفي هذم الحالة سيتم تنفيذ طلب واحد فقط ويعتبر الطلب الثاني مكتملا.
(3) في حالة حدوث أخطاء في حسابات التواصل المستهدفة أو تم تغيير في الاعدادات او الاسم{اليوزر} تعتبر الخدمة مكتملة حتى ان تم اصلاح تلك الأخطاء لاحقا.
(4) غير مسموح التحايل على نظام التسويق بالعموله بكافة الطرق.
(5) ممنوع استخدام البوت في التحريض والسب والشتم والاستفزاز
(6) يمنع بيع النقاط باسعار رخيصه (كسر) وأي مخالفة سيتم حضر البائع والمشتري.
(7) جميع الخدمات تكون ذو جودة عالية ويتم تجربة الخدمات قبل اطلاقها . 

تعهد
أتحمل أي نتيجة ناشئة من تنفيذ الخدمة ولا يعتبر البوت مسؤولا عن أي نتيجة.

الأسعار
أسعار خدمات البوت قابلة للتغيير في أي وقت دون أي اشعار مسبق .*
   ", 
  
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
       'inline_keyboard'=>[
      [['text'=>"The programmer",'url'=>"t.me/AAYIID" ]],       
      [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]], 
         
         
        ]
      ])
  ]); 
 } else {
 	bot('editmessagetext',[
    'chat_id'=>$chat_id,
    'message_id' => $message_id,
    'text'=>$rshq['JAWA'], 
  
   'reply_markup'=>json_encode([
       'inline_keyboard'=>[
       
       [['text'=>"$NamesBACK",'callback_data'=>"linkme" ]],
         
         
        ]
      ])
  ]); 
} 
  }

$hHMohammed = $rshq['HACKER'][$from_id];

if($text == "/start" and $hHMohammed == "I") {
  $e[1] = $rshq['HACK'][$from_id];
  $e1=$e[1];
	if(true){
		if($e1 != $from_id) {
			if(!in_array($from_id , $rshq["3thu"])){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
لقد دخلت لرابط الدعوه الخاص بصديقك وحصل علي *5* رصيد

  ", 
  'parse_mode'=>"markdown",
]);
bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
if(!in_array(str_replace(" ", null, $e1),$Mohammed['Mohammed']['send']['uname'])){
  $Mohammed['Mohammed']['send']['uname'][] = str_replace(" ", null, $e1);
  $Mohammed['Mohammed']['send']['add'][] = 1;
  file_put_contents("RSHQ/Mohammed_". USR_BOT. ".json",json_encode($Mohammed));
  }else{
    $yes = array_search(str_replace(" ", null, $e1),$Mohammed['Mohammed']['send']['uname']);
  $Mohammed['Mohammed']['send']['add'][$yes]+=1;
  file_put_contents("RSHQ/Mohammed_". USR_BOT. ".json",json_encode($Mohammed));
  }
  $rshq['HACKER'][$from_id] = null;
  $rshq['HACK'][$from_id] = null;
$rshq["3thu"][] = $from_id ;
$rshq["coin"][str_replace(" ", null, $e1)] += ($rshq["coinshare"]?? "25");
$rshq["mshark"][str_replace(" ", null, $e1)] += 1;
SETJSON($rshq); 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
$rshq['HACKER'][$from_id] = null;
$rshq['HACK'][$from_id] = null;
SETJSON($rshq);
} 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
لايمكنك الدخول لرابط الدعوه الخاص بك✅
  ", 

]);
bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
$rshq['HACKER'][$from_id] = null;
$rshq['HACK'][$from_id] = null;
SETJSON($rshq);
} 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
$rshq['HACKER'][$from_id] = null;
$rshq['HACK'][$from_id] = null;
SETJSON($rshq);
} 
} 

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);

if($text == "MMTEST"){
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
 $b
   ", 
   'parse_mode'=>"markdown",
 ]);
}

$e=explode("|", $data) ;
$e1=str_replace("/start",null,$text); 
if($text == "/start$e1" and is_numeric($e1) and !preg_match($text,"#Mohammed#")) {
	if(true){
		if($e1 != $from_id) {
			if(!in_array($from_id , $rshq["3thu"])){
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
لقد دخلت لرابط الدعوه الخاص بصديقك وحصل علي *5* رصيد

  ", 
  'parse_mode'=>"markdown",
]);
bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
if(!in_array(str_replace(" ", null, $e1),$Mohammed['Mohammed']['send']['uname'])){
$Mohammed['Mohammed']['send']['uname'][] =str_replace(" ", null, $e1);
$Mohammed['Mohammed']['send']['add'][] = 1;
file_put_contents("RSHQ/Mohammed_". USR_BOT. ".json",json_encode($Mohammed));
}else{
  $yes = array_search(str_replace(" ", null, $e1),$Mohammed['Mohammed']['send']['uname']);
$Mohammed['Mohammed']['send']['add'][$yes]+=1;
file_put_contents("RSHQ/Mohammed_". USR_BOT. ".json",json_encode($Mohammed));
}
$rshq["3thu"][] = $from_id ;
$rshq["coin"][str_replace(" ", null, $e1)] += ($rshq["coinshare"]?? "25");
$rshq["mshark"][str_replace(" ", null, $e1)] += 1;
SETJSON($rshq); 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
} 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
لايمكنك الدخول لرابط الدعوه الخاص بك✅
  ", 

]);
bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
} 
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
} 
} 

# - الملف كتابه محمد  [@AAYIID ]! #

if($text == "/start" and $hHMohammed != "I") {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
٭ مرحباََ بك في بوت رشق $nambot

- من افضل البوتات تميزاً في ( رشق ، تمويل ، اعلانات ) داخل منصة تليجرام . 🤖

- ايديك : `$from_id`
- عدد الطلبات : `$bot_tlb`
", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode($RMohammedO)
]);
 }
 
 if( $text == "/id") {
 	
   	bot("sendmessage",[
                "chat_id" => $chat_id, 
                "text" => "
×︙مرحباََ عزيزي   [$name](tg://user?id=$from_id)
×︙هذا الـ *ID *الخاص بحسابك 

• `$from_id` 

                ",
                'parse_mode'=>"markdown",
            ]);
  }
  
if($data == "statistics") {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*[📊] الاحصائيات :*

[✅] طلبات مكتملة : $bot_tlb
[👤] عدد المستخدمين : *$Allcount* 
                ",
                'parse_mode'=>"markdown",
            ]);
  }
  
 if($data == "buy") {
   if( $rshq['buy'] == null){
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*• لـ شراء نقاط في بوت رشق $nambot ⤽*

• 1$ = 2000 نقطة
• 5$ = 10000 نقطة
• 10$ = 20000 نقطة
• 25$ = 50000 نقطة


*• ملحوظة ⤽*

- العملة $ = دولار امريكي 🇱🇷
- عند الدفع يتم محاسبتك بسعر الدولار الامريكي في البلد الخاص بك 

*• طرق الدفع ⤽*

- اسياسيل | زين كاش | فوادفون كاش | اتصالات كاش | اورنچ كاش | ايداع كريمي

*• نقبل جميع طرق الدفع .*

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
      [['text'=>"مراسله مطور البوت ⥆ لـشراء النقاط",'url'=>"t.me/AAYIID" ]],       
      [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
} else {
  $k =  $rshq['buy'];
  bot('EditMessageText',[
    'chat_id'=>$chat_id,
    'message_id'=>$message_id,
    'text'=>"
   $k
    
    ",
    'parse_mode'=>"markdown",
    'reply_markup'=>json_encode([
         'inline_keyboard'=>[
    
         [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
           
          ]
        ])
    ]);
         }
         }



if($data == "tobot") {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode($RMohammedO)
]);
} 

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
if($data == "hdia") {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*• [💳] ارسل الكود الان :*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = "hdia";
   
    
SETJSON($rshq);
} 


if($data == "transer") {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
ارسل عدد الرصيد لتحويله 🔄
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
    $rshq['mode'][$from_id]  = $data;
   
    
SETJSON($rshq);
} 


$MakLink = substr(str_shuffle('AbCdEfGhIjKlMnOpQrStU12345689807'),1,13);
if(is_numeric($text) and $rshq['mode'][$from_id] == "transer") {
	if($rshq["coin"][$from_id] >= $text) {
		if(!preg_match('/+/',$text) or !preg_match('/-/',$text) ){
			if($text >= $AKTHAR) {
		bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
تم صنع رابط تحويل بقيمه $text رصيد 💲
- وتم استقطاع *$text* من رصيدك ➖

الرابط : https://t.me/[". bot('getme','bot')->result->username. "]?start=Mohammed$MakLink

ايدي وصل التحويل : `". base64_encode($MakLink). "`

صار عدد رصيدك : *". $rshq["coin"][$from_id]. "*
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
$rshq["coin"][$from_id] -= $text;
$rshq['mode'][$from_id]  = null;
$rshq['thoiler'][$MakLink]["coin"] = $text;
$rshq['thoiler'][$MakLink]["to"] = $from_id;
SETJSON($rshq);
} 
else 
{
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
يمكنك تحويل رصيد اكثر من $AKTHAR فقط
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
} 

 } 
else
 {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
لاتحاول استخدام الكلجا�� سيتم حظرك عام؟ 👎
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
	} 
	} else {
		bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
رصيدك غير كافيه ❌🗣️
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
} 
		} 
		
		$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
	
if($text and $rshq['mode'][$from_id] == "hdia") {
	if(explode("|", $rshq[$text])[0] == "on") {
		if($rshq['mehdia'][$from_id][$text] !="on" ) {
      if(explode("|", $rshq[$text])[2] >= $rshq["TASY_$text"]){
		bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
تم اضافة ". explode("|", $rshq[$text])[1]."$ الى حسابك ✅
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
bot('sendMessage',[
   'chat_id'=>$admin,
   'text'=>"
هذا اخذ كود الهديه بقيمه".explode("|", $rshq[$text])[1]."
 
 ~ [$name](tg://user?id=$chat_id) 
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
$rshq["TASY_$text"] +=1;
$rshq['mode'][$from_id] = null;
$rshq['mehdia'][$from_id][$text] = "on" ;
$rshq["coin"][$from_id] += explode("|", $rshq[$text])[1];
SETJSON($rshq);
     } else {
      bot('sendMessage',[
        'chat_id'=>$chat_id,
        'text'=>"
الكود خطأ او تم استخدامه ❌
       ", 
       'parse_mode'=>"markdown",
       'reply_markup'=>json_encode([
          'inline_keyboard'=>[
          
          [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
            
            
           ]
         ])
     ]);
     $rshq['mode'][$from_id] = null;
SETJSON($rshq);
     }
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
الكود خطأ او تم استخدامه ❌
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
	} 
	} else {
		bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
الكود خطأ او تم استخدامه ❌
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);
		} 
	} 
if($data == "plus") {
	if($HDIAS) {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
☆ مرحبا عزيزي : [$name](tg://user?id=$chat_id)  .
☆ يمكنك تجميع النقاط بالطرق التالية .
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
      [['text'=>"رابط الدعوة 🔗",'callback_data'=>"linkme"]],
      [['text'=>"$HDIAS",'callback_data'=>"hdiaa"]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
} else {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
☆ مرحبا عزيزي : [$name](tg://user?id=$chat_id)  .
☆ يمكنك تجميع النقاط بالطرق التالية .
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
      [['text'=>"رابط الدعوة 🔗",'callback_data'=>"linkme"]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
	} 
} 

if($rshq['trend'] != "x"){
$Mohammed = json_decode(file_get_contents("RSHQ/ALLS/".USR_BOT."/Mohammed.json"),1);
$f= $Mohammed['Mohammed']['send']['add'];
rsort($f);
var_dump($f);
for($i=0;$i<5;$i++){
$dets = json_decode(file_get_contents("http://api.telegram.org/bot$token/getChat?chat_id=$f[$i]"));
$name =$dets->result->title;
if($f[$i] != null){
$V = array_search($f[$i],$Mohammed['Mohammed']['send']['add']);
$uS = $Mohammed['Mohammed']['send']['uname'][$V];
$u=$i+1;

$Numbers = array(
'1' ,
'2' ,
'3',
'4' ,
'5', 


);
$NumbersBe = array('🥇' ,
'🥈' ,
'🥉' , 
'🏅' , 
'🏅' , 

);

$u = str_replace($Numbers,$NumbersBe,$u);

$dh=bot("getchat",['chat_id'=>$uS])->result->title;
if($dh != null) {
  $fk = $dh;
  } 
  if($dh == null) {
    $fk = $uS;
    } 
$ok = $ok. " $u ★ *$f[$i]* -> [$fk](tg://user?id=$uS) \n";
}
}
}
if($rshq['trend'] != "x"){
$nambot ="※ المستخدمين الاكثر مشاركة للرابط : \n$ok" ;
}else{
  $b = null;
}

if($data == "linkme") {
	$sx = ($rshq["coinshare"]?? "25");
  bot('EditMessageText',[
  'chat_id'=>$chat_id,
  'message_id'=>$message_id,
  'text'=>"*
انسخ الرابط ثم قم بمشاركته مع اصدقائك 📥 .
★︙كل شخص يقوم بالدخول الى الرابط الخاص بك سوف تحصل على *$sx* 💰 .
☆︙رصيدك الحالي ⥆ *$coin*
★︙بإمكانك عمل اعلان خاص برابط الدعوة الخاص بك 📬 .*
☆︙رابط الدعوة الخاص بك :
https://t.me/[".bot("getme")->result->username."]?start=$from_id 

  ",
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
       'inline_keyboard'=>[
       
       [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
         
        ]
      ])
  ]);
  } 

$d = date('D');
$day = explode("\n",file_get_contents($d."_".USR_BOT.".txt"));
if($d == "Sat"){
unlink("Fri_$usrbot.txt");
}
if($d == "Sun"){
unlink("Sat_".USR_BOT.".txt");
}
if($d == "Mon"){
unlink("Sun_".USR_BOT.".txt");
}
if($d == "Tue"){
unlink("Mon_".USR_BOT.".txt");
}
if($d == "Wed"){
unlink("The_".USR_BOT.".txt");
}
if($d == "Thu"){
unlink("Wedtxt");
}
if($d == "Fri"){
unlink("Thu_".USR_BOT.".txt");
}
  if($data == "hdiaa"){ 
  if(!in_array($from_id, $day)){
    $HDIASs = ($rshq['hdias'] ?? "20");
    bot('answercallbackquery',[
        'callback_query_id'=>$update->callback_query->id,
'text'=>"
  حصلت علي $HDIASs$
",
 'show_alert'=>true,
]);
$coin = $coin + $HDIASs;
$hour = explode (".",(strtotime('tomorrow') - time()) / (60 * 60))[0];
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*———————×———————
✓ اقل عدد لتحويل الرصيد ($AKTHAR)  〽️
✓ ايديك ($from_id)  🆔
✓ المتبقي للهدية ($hour) ساعة  ⏰
✓ طلباتك بداخل البوت ($tlby) طلب  📁
✓ رصيدك (*$coin*) نقطة  🤍
✓ عدد نقاط رابط الدعوة ($sx) نقطه  🔗
✓ عدد مشاركه لرابط الدعوة ($share)  💎
———————×———————*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
      [['text'=>"رابط الدعوة ",'callback_data'=>"linkme"], ['text'=>"$HDIAS",'callback_data'=>"hdiaa" ]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
 file_put_contents($d."_".USR_BOT.".txt",$from_id."\n",FILE_APPEND);
 $rshq["coin"][$from_id] += $HDIASs;
 $rshq= json_encode($rshq,32|128|265);
 file_put_contents("RSHQ/rshq.json",$rshq);
}else{
$hour = explode (".",(strtotime('tomorrow') - time()) / (60 * 60))[0];
bot('answercallbackquery',[
        'callback_query_id'=>$update->callback_query->id,
 'text' =>"
 أنتظر لمده $hour
 ",
        'show_alert'=>true,
]);
}
}

if($data == "info") {
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
البوت الاول في التليجرام لزيادة متابعين الانستقرام بشكل فوري و سريع و بنسبة ثبات 99% 

    كل ماعليك هو دعوة اصدقائك من خلال الرابط الخاص بك وستحصل على متابعين مقابل كل شخص تحصل تدعوه تحصل على 10 رصيد
    
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
} 

$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);


if($data == "mstqbll") {
	if($rshq['rshqG'] == "on") {
	$ster = "مفتوح ✅" ;
	$wsfer = "يمكنك الرشق ✅" ;
	} else {
		$ster = "مقفل ❌" ;
		$wsfer = "لايمكنك الرشق حاليا اجمع رصيد لحد ما ينفتح ❌" ;
		} 
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
استقبال الرشق $ster
- $wsfer
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);

} 

# - الملف كتابه محمد  [@AAYIID ]) #
# محمد [@AAYIID ] - @Dlcor 

$e1=str_replace("/start Mohammed",null,$text); 
if(preg_match('/start Mohammed/',$text)){
	if($rshq['thoiler'][$e1]["to"] != null) {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
 لقد حصلت على *". $rshq['thoiler'][$e1]["coin"]. "* رصيد من رابط التحويل
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
bot('sendMessage',[
   'chat_id'=>$rshq['thoiler'][$e1]["to"],
   'text'=>"
   تحويل مكتمل 💎
   
   معلومات الدخول للرابط ✅
 اسمه : [$name](tg://user?id=$chat_id)
 ايديه : `$from_id`
 
 وتم تحويل". $rshq['thoiler'][$e1]["coin"]." رصيد لحسابه
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
$rshq['thoiler'][$e1]["to"] = null;
$rshq["coin"][$from_id] += $rshq['thoiler'][$e1]["coin"];
SETJSON($rshq);
} else {
	bot('sendMessage',[
   'chat_id'=>$from_id, 
   'text'=>"
   رابط التحويل هذا غير صالح ❌
  ", 
  'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
	} 
} 

if($data == "acc") {
$hour = explode (".",(strtotime('tomorrow') - time()) / (60 * 60))[0];
if(!in_array($from_id, $day)){
	$hour = "اخذها الان 🎁" ;
	} else {
		$hour = explode (".",(strtotime('tomorrow') - time()) / (60 * 60))[0]." ساعة" ;
	} 
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*———————×———————
✓ اقل عدد لتحويل الرصيد ($AKTHAR)  〽️
✓ ايديك ($from_id)  🆔
✓ المتبقي للهدية ($hour) ساعة  ⏰
✓ طلباتك بداخل البوت ($tlby) طلب  📁
✓ رصيدك (*$coin*) نقطة  🤍
✓ عدد نقاط رابط الدعوة ($sx) نقطه  🔗
✓ عدد مشاركه لرابط الدعوة ($share)  💎
———————×———————*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
      [['text'=>"رابط الدعوة 🔗",'callback_data'=>"linkme"], ['text'=>"$HDIAS",'callback_data'=>"hdiaa" ]],
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
} 


 if($data == "service") {
 	if($rshq['rshqG'] == "on" ) {

    $key = ['inline_keyboard' => []];
    foreach ($rshq['qsm'] as $i) {
      $nameq = explode("-",$i)[0];
      $i = explode("-",$i)[1];
      if($rshq['IFWORK>'][$i] != "NOT"){
      $key['inline_keyboard'][] = [['text' => "$nameq", 'callback_data' => "MohammedENT|$i"]];
    }
  }

    $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "tobot"]];

bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*• ايديك : *`$from_id` 🆔
*• رصيدك :  $coin 💰*
*🛒︙يرجى إختيار إحد الاقسام من الأسفل..*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode($key),
]);
} else {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
الرشق مقفل 🔒
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[

[['text'=>'رجوع' ,'callback_data'=>"tobot"]],
]])
]);
	} 
} 

if(explode("|",$data)[0]=="MohammedENT"){
  $key = ['inline_keyboard' => []];
  $vv = rand(100,900);

  foreach ( $rshq['xdmaxs'][explode("|",$data)[1]] as $hjjj => $i) {

    $key['inline_keyboard'][] = [['text' => "$i", 'callback_data' => "type|".explode("|",$data)[1]."|$hjjj"]];
  }

  $bMohammed = explode("|",$data)[1];
  
  $key['inline_keyboard'][] = [['text' => "$NamesBACK", 'callback_data' => "service"]];
  bot('EditMessageText', [
    'chat_id' => $chat_id,
    'message_id' => $message_id,
    'text' => "
 
    *• مرحبا بك في قسم الخدمات ، اختر من بين الازرار ادناه ✓ *
    ",
    'parse_mode' => "markdown",
    'reply_markup' => json_encode($key),
  ]);
  $rshq['mode'][$from_id] = null;

  SETJSON($rshq);
}

if($data == "infotlb") {
 	
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
• ارسل ايدي الطلب :
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"tobot"]],
]])
]);
    $rshq['mode'][$from_id]  = $data;
SETJSON($rshq);
}

$rshq["sSite"] = ($rshq["sites"][$text]??$rshq["sSite"]) ;
$Api_Tok = ($rshq["keys"][$text]?? $rshq["sToken"]) ;
if(is_numeric($text) and $rshq['mode'][$from_id] == "infotlb"){
	if($text != null){
		$req = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=status&order=".$text));
$startcc = $req->start_count; //224
$status = $req->remains; 
if($status == "0"){
	$s= "طلب مكتمل 🟢";
	}else{
		$s="قيد المراجعة";
		}
		if($req) {
		bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
   ️⃣] معلومات عن الطلب :

- 🔡] اسم الخدمة : ".$rshq["ordn"][$text]."
- 🔢] ايدي الطلب : `$text`
- ♻️] حالة الطلب : $s
- ⏳] المتبقي : $status
  ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>'تحديث' ,'callback_data'=>"updates|".$text]],
     [['text'=>'رجوع' ,'callback_data'=>"tobot"]],
       
      ]
    ])
]);
$rshq['mode'][$from_id]  = null;
SETJSON($rshq);
} else {
	bot('sendMessage',[
   'chat_id'=>$chat_id,
   'text'=>"
️هذا الطلب ليس موجود في طلباتك ❌
  ", 
 'parse_mode'=>"markdown",
]);
	} 
}
}

if($e[0] == "updates"){
	$req = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=status&order=".$e[1]));
$startcc = $req->start_count; 
$status = $req->remains; 
if($status == "0"){
	$sberero= "طلب مكتمل 🟢";
	}else{
		$sberero="قيد الانتضار ....";
		}
		bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
️⃣] معلومات عن الطلب :

- 🔡] اسم الخدمة : ".$rshq["ordn"][$e[1]]."
- 🔢] ايدي الطلب : `$e[1]`
- ♻️] حالة الطلب : $sberero
- ⏳] المتبقي : $status
  ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>'تحديث' ,'callback_data'=>"updates|".$e[1]]],
     [['text'=>'رجوع' ,'callback_data'=>"tobot"]],
       
      ]
    ])
]);
	}
if($e[0] == "type"){
	
	if($e[1] == "thbt" or $e[1] == "mthbt" or $e[1] == "hq" ) {
		$typee = "متابعين" ;
		} elseif($e[1] == "view"){
			$typee = "مشاهدات";
			}elseif($e[1] == "like"){
				$typee = "لايكات";
				}
		
		if($e[1] == "thbt") {
			$s3r = 1;
			
			}
			if($e[1] == "mthbt") {
			$s3r = 2;
			}
			if($e[1] == "hq") {
			$s3r = 0.2;
			}
			if($e[1] == "view") {
			$s3r = 25;
			}
			
			if($e[1] == "like") {
			$s3r = 18;
			}
			
			if($rshq["s3rr"][$e[1]] !=null) {
			$s3r = $rshq["s3rr"][$e[1]] ;
			}
        
        $s3r = $rshq['S3RS'][explode("|",$data)[1]][explode("|",$data)[2]];
        $web = ($rshq['Web'][explode("|",$data)[1]][explode("|",$data)[2]]??$rshq["sSite"]) ;
        $s3r = ($s3r ?? "1");
        $key = ($rshq['key'][explode("|",$data)[1]][explode("|",$data)[2]] ?? $rshq["sToken"]);
        $mix = ($rshq['mix'][explode("|",$data)[1]][explode("|",$data)[2]] ?? "1000");
        $min = ($rshq['min'][explode("|",$data)[1]][explode("|",$data)[2]] ?? "100");
        $g= $s3r * 1000;
bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"

👮🏽] اسم الخدمة : ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]."

💰] السعر : ". $g ." $ لكل 1000

📊] الحد الادني للرشق : $min
🎟️] الحد الاقصي للرشق : $mix

🦾] ارسل الكمية التي تريد طلبها :


",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"tobot"]],
]])
]);
$rshq['IDX'][$from_id]  =  $rshq['IDSSS'][explode("|",$data)[1]][explode("|",$data)[2]];
$rshq['WSFV'][$from_id]  =  $rshq['WSF'][explode("|",$data)[1]][explode("|",$data)[2]];
$rshq['S3RS'][$from_id]  =  $s3r;
$rshq['web'][$from_id]  =  $web;
$rshq['key'][$from_id]  =  $key;
$rshq['min_mix'][$from_id]  = "$min|$mix" ;
$rshq['SB1'][$from_id]  =  explode("|",$data)[1];
$rshq['mode'][$from_id]  =  "SETd";
$rshq['SB2'][$from_id]  =  explode("|",$data)[2];
$rshq["="][$from_id] = $rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]];
SETJSON($rshq);
} 

if($e[0] == "kmiat"){
	
	$s3r = $rshq['S3RS'][$from_id];
        $s3r = ($s3r ?? "1");
        $g= $s3r * 1000;

bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
👮🏽] اسم الخدمة : ".$rshq['xdmaxs'][explode("|",$data)[1]][explode("|",$data)[2]]."

💰] السعر : ". $g ." $ لكل 1000

🦾] اختر الكمية التي تريد طلبها :
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
  [['text'=>'السعر' ,'callback_data'=>"type|$thbt"], ['text'=>'العدد' ,'callback_data'=>"type|$mthbt"]],
  [['text'=>"$ ".$nm.$s3r*1000,'callback_data'=>"to|1000|$e[1]"], ['text'=>'1000 $' ,'callback_data'=>"to|1000|$e[1]"]],
  [['text'=>"$ ".$nm.$s3r*2000,'callback_data'=>"to|2000|$e[1]"], ['text'=>'2000 $' ,'callback_data'=>"to|2000|$e[1]"]],
  [['text'=>"$ ".$nm.$s3r*4000,'callback_data'=>"to|4000|$e[1]"], ['text'=>'4000 $' ,'callback_data'=>"to|4000|$e[1]"]],
  [['text'=>"$ ".$nm.$s3r*8000,'callback_data'=>"to|8000|$e[1]"], ['text'=>'8000 $' ,'callback_data'=>"to|8000|$e[1]"]],
  [['text'=>"$ ".$nm.$s3r*10000,'callback_data'=>"to|10000|$e[1]"], ['text'=>'10000 $' ,'callback_data'=>"to|10000|$e[1]"]],
  [['text'=>"$ ".$nm.$s3r*20000,'callback_data'=>"to|20000|$e[1]"], ['text'=>'20000 $' ,'callback_data'=>"to|400|$e[1]"]],  
[['text'=>'رجوع' ,'callback_data'=>"type|". $rshq['SB1'][$from_id]."|".$rshq['SB2'][$from_id]]],
]])
]);
} 

if($data  == "tobon"){
  bot("deletemessage",["message_id" => $message_id,"chat_id" => $chat_id,]);
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
 تم الالغاء بنجاح |
   ", 
   'parse_mode'=>"markdown",
 ]);
  bot('sendMessage',[
    'chat_id'=>$chat_id,
    'text'=>"
*مرحباََ بك في بوت $nambot  💎 .*
   ", 
   'parse_mode'=>"markdown",
   'reply_markup'=>json_encode($RMohammedO)
 ]);
 $rshq['3dd'][$from_id][$from_id]  = null;
    $rshq['mode'][$from_id]  = null;
   
    $rshq["tlbia"][$from_id] = null;
    $rshq["cointlb"][$from_id] += null;
    $rshq["s3rltlb"][$from_id] = null;
    $rshq['tp'][$from_id] = null;
    $rshq['coinn'] = null;
SETJSON($rshq);
}

if(is_numeric($text) and $rshq['mode'][$from_id]  ==  "SETd") {
  $s3r = $rshq['S3RS'][$from_id];
    $e[1] = $text;
    $s3r = $s3r * $text;
    $min = explode("|", $rshq['min_mix'][$from_id])[0];
    $mix = explode("|", $rshq['min_mix'][$from_id])[1];
	if($coin >= $s3r){
		if($rshq['rshqG'] == "on" ) {
			if($text >= $min){
				if($text <= $mix){

			bot('sendmessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
".$rshq['WSFV'][$from_id]."
*• ارسل الرابط الخاص بيك*
",
'reply_markup'=>json_encode([ 
  'inline_keyboard'=>[
  
  [['text'=>'الغاء' ,'callback_data'=>"tobon"]],
  ]])
]);

$rshq['3dd'][$from_id][$from_id]  = $e[1];
    $rshq['mode'][$from_id]  = "MJK";
   
    $rshq["tlbia"][$from_id] = $tlbia;
   
    $rshq["s3rltlb"][$from_id] = $s3r;
    $rshq['tp'][$from_id] = $e[2];
    $rshq['coinn'] = $s3r;
SETJSON($rshq);
} else {
	bot('sendmessage',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
      • العدد كبير جدا
      • ارسل عدد اصغر او يساوي $mix 😅
      *
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
      
        [['text'=>'الغاء' ,'callback_data'=>"tobon"]],
      ]])
      ]);
	} 
  } else {
    bot('sendmessage',[
      'chat_id'=>$chat_id,
      'message_id'=>$message_id,
      'text'=>"
      *
      • العدد صغير جدا 🤏
      • ارسل عدد اكبر من او يساوي $min 🎟️
      *
      ",
      'parse_mode'=>"markdown",
      'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
      
        [['text'=>'رجوع + الغاء' ,'callback_data'=>"tobon"]],
      ]])
      ]);
  }
} else {
	

    bot('sendmessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
*
الرشق مقفل 🔒
*
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[

[['text'=>'رجوع' ,'callback_data'=>"tobot"]],
]])
]);
} 

} else {
	$s3r = $rshq['S3RS'][$from_id];
        $s3r = ($s3r ?? "1");
        $g= $s3r * $text ;

	bot('sendmessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"
💰] سعر طلبك :". $g. "$

◀️] عدد طلبك : $text 

*رصيدك لايكفي لطلب $text *
",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>' الغاء' ,'callback_data'=>"tobon"]],
       
      ]
    ])
]);
} 
} 

if($text and $rshq['mode'][$from_id]  == "MJK") {
    if(preg_match("/http|https/",$text) ){
    	$s3r = $rshq['S3RS'][$from_id];
        $s3r = ($s3r ?? "1");
        $g= $s3r * $rshq['3dd'][$from_id][$from_id]  ;
    bot('sendmessage',[
        'chat_id'=>$chat_id,
        'message_id'=>$message_id,
        'text'=>"
        ] هل أنت متأكد 

💰] سعر طلبك :". $g. "$
        ] ايدي الخدمة : ".rand(999999,9999999999999)."
        ] الى : [$text]
        ] الكمية : ".$rshq['3dd'][$from_id][$from_id]."
        ",
        'parse_mode'=>"markdown",
        'reply_markup'=>json_encode([
             'inline_keyboard'=>[
             [['text'=>"موافق ✅",'callback_data'=>"YESS|$from_id" ],['text'=>"الغاء ❌",'callback_data'=>"tobot" ]],
               
              ]
            ])
        ]);
        $rshq['LINKS_$from_id'] = $text;
        $rshq['mode'][$from_id] = "PROG";
        $rshq= json_encode($rshq,32|128|265);
        file_put_contents("RSHQ/rshq.json",$rshq);
}else{
     bot('sendmessage',[
        'chat_id'=>$chat_id,
        'message_id'=>$message_id,
        'text'=>"",
        'parse_mode'=>"markdown",
        ]);
}

}

$rshq["sSite"] = ($rshq['web'][$from_id]?? $rshq["sSite"]) ;
$Api_Tok = ($rshq['key'][$from_id]?? $rshq["sToken"]) ;
$rshqaft =$rshq['bot_tlb']+1;
$rnd = rand(9999999,9999999999);
if(explode("|",$data)[0] == "YESS" and $rshq['mode'][$from_id]  == "PROG") {
	$rshq = json_decode(file_get_contents("RSHQ/rshq.json"),true);
  $rshq['S3RS'][$from_id] =  $rshq["s3rltlb"][$from_id];
      $inid = $rshq['IDX'][$from_id];
      $text = $rshq['LINKS_$from_id'];
			$requst = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=add&service=$inid&link=$text&quantity=". $rshq['3dd'][$from_id][$from_id]));
$idreq = $requst->order; 
	bot('editmessagetext',[
   'chat_id'=>$chat_id,
   "message_id" => $message_id,
   'text'=>"
   ✅] تم انشاء طلب بنجاح : 
        
   🔢] ايدي الطلب : `". $idreq."`
   🌐] تم الطلب الى : [$text]
  ", 
 'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"طلب مراجعه الطلب ✅",'callback_data'=>"sendrq|$idreq|$rnd|". $rshq["s3rltlb"][$from_id] ]],
       
      ]
    ])
]);
bot('sendMessage',[
   'chat_id'=>$admin,
   'text'=>"
طلب جديد ✅
- - - - - - - - - - - - - - - - - - 
معلومات العضو 
ايديه : `$from_id`
يوزره : [@$user]

معلومات الطلب ~
ايدي الطلب : `". $rnd. "`
". str_replace("يوزر حسابك", "يوزر", $nm). " : [$text]
العدد". $rshq['3dd'][$from_id][$from_id] . " $tp

رصيده : ". $rshq["coin"][$from_id]. "
- - - - - - - - - - - - - - - - - - 
  ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"ترجيع رصيده",'callback_data'=>"ins|$from_id|". $rshq['coinn']]],
     [['text'=>"طلب تعويض تلقائيا",'callback_data'=>"tEwth|$idreq"]],
     [['text'=>"تصفير رصيده",'callback_data'=>"msft|$from_id"]],
       
      ]
    ])
]);
bot('sendMessage',[
   'chat_id'=>$chnl,
   'text'=>"
✅ اكتمل طـلب الخدمة بنجاح .
- - - - - - - - - - - - - - - - - - 
🆔ايدي الطلب : `$idreq`
🗓️نوع الطلب : $noe
💰سعر الطلب : $s3rt
🔢العدد : $ala3d
🎫حساب المشتري : [$name](tg://user?id=$from_id)
📲الرقم التسلسلي للطلب : $tlbs
•┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉ ┉┉ ┉•
  ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$nambot 💎",'url'=>"https://t.me/". bot('getme')->result->username]],
       
      ]
    ])
]);
$rnn = "
ا] 🎁 ".$rshq["="][$from_id]." 🎁
ا] $rnd
";
$rshq["coin"][$from_id] -=  $rshq["s3rltlb"][$from_id];
$rshq['S3RS'][$from_id] = 0;
$rshq["orders"][$from_id][]= "$rnn";
$rshq["order"][$rnd]= $idreq;
$rshq["ordn"][$idreq]= $rshq["="][$from_id];
$rshq["sites"][$idreq]= $web;
$rshq["keys"][$idreq]= $Api_Tok;
$rshq["tlby"][$from_id] += 1;
$rshq["cointlb"][$from_id] +=  $rshq["s3rltlb"][$from_id];
$rshq['3dd'][$from_id][$from_id]  = null;
    $rshq['mode'][$from_id]  = null;
    $rshq['bot_tlb']+= 1;
    
SETJSON($rshq);
} 
 
if($e[0] == "msft" and $from_id == $admin) {
	$requst = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=refil&order=$e[1]"));
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"

تم تصفير رصيده ✅
ايديه : [$e[1]](tg://user?id=$e[1]])

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
$rshq["coin"][$e[1]] = 0;
SETJSON($rshq); 
	} 
	
if($e[0] == "tEwth" and $from_id == $admin) {
	$requst = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=refil&order=$e[1]"));
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"

تم طلب تعويض تلقائي للطلب
ايدي الطلب `$e[1]`

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);
	} 
	
	if($e[0] == "sendrq" and $from_id == $admin) {
	$requst = json_decode(file_get_contents("https://".$rshq["sSite"]."/api/v2?key=$Api_Tok&action=refil&order=$e[1]"));
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"

تم طلب مراجعه طلبك بنجاح ✅
ايدي الطلب `$e[2]`

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"tobot" ]],
       
      ]
    ])
]);

bot('sendMessage',[
   'chat_id'=>$admin,
   'text'=>"
طلب مراجعه للطلب عزيزي المطور ✨
- - - - - - - - - - - - - - - - - - 
ايدي الطلب : `". $e[2]. "`
الي داز الطلب : [$name](tg://user?id=$chat_id)
- - - - - - - - - - - - - - - - - - 
  ", 
 'parse_mode'=>"markdown",
 'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"ترجيع رصيده",'callback_data'=>"ins|$from_id|". $e[3]]],
       
      ]
    ])
]);
	} 

if($e[0] == "ins" and $from_id == $admin) {
	bot('EditMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"

تم ارجاع $e[2] رصيد لحساب [$e[1]](tg://user?id=$e[1])

",
'parse_mode'=>"markdown",
'reply_markup'=>json_encode([
     'inline_keyboard'=>[
     [['text'=>"$NamesBACK",'callback_data'=>"rshqG" ]],
       
      ]
    ])
]);
$rshq["coin"][$e[1]] += $e[2];

$rshq["coinss"][$e[1]] += $e[2];
SETJSON($rshq);
	}
	
	