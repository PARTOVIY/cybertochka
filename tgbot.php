<?php 

$data = file_get_contents('php://input');
$data = json_decode($data, true);

//file_put_contents("testresult.json", json_encode($data));
 
if (empty($data['update_id'])) {
	echo "<pre>";
	print_r(json_decode(file_get_contents('testresult.json'), true));
	echo "</pre>";
	exit();
}
else{
	file_put_contents("testresult.json", json_encode($data));
}
 
$link = new PDO('mysql:host=server178.hosting.reg.ru;charset=UTF8;dbname=u1618216_neonicabot', 'u1618216_admin', 'Cnfkrth_04');
define('TOKEN', '7541483416:AAFlTQfj-OGK7QqXCP_Nvk12o3rRIa18kkI');

// Функция вызова методов API.
function sendTelegram($method, $response)
{
	$ch = curl_init('https://api.telegram.org/bot' . TOKEN . '/' . $method);  
	curl_setopt($ch, CURLOPT_POST, 1);  
	curl_setopt($ch, CURLOPT_POSTFIELDS, $response);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HEADER, false);
	$res = curl_exec($ch);
	curl_close($ch);
 
	return $res;
}
function forwardMessage($response){
	$ch = curl_init('https://api.telegram.org/bot' . TOKEN . '/forwardMessage');  
	curl_setopt($ch, CURLOPT_POST, 1);  
	curl_setopt($ch, CURLOPT_POSTFIELDS, $response);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HEADER, false);
	$res = curl_exec($ch);
	curl_close($ch);
 
	return $res;
}
function copyMessage($response){
	$ch = curl_init('https://api.telegram.org/bot' . TOKEN . '/copyMessage');  
	curl_setopt($ch, CURLOPT_POST, 1);  
	curl_setopt($ch, CURLOPT_POSTFIELDS, $response);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HEADER, false);
	$res = curl_exec($ch);
	curl_close($ch);
 
	return $res;
}
function createTopic($response)
{
	$ch = curl_init('https://api.telegram.org/bot' . TOKEN . '/createForumTopic');  
	curl_setopt($ch, CURLOPT_POST, 1);  
	curl_setopt($ch, CURLOPT_POSTFIELDS, $response);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HEADER, false);
	$res = curl_exec($ch);
	curl_close($ch);
 
	return $res;
}
function nextStep($telegramId){
	global $link;
	$sql = $link->prepare("UPDATE users SET step = step + 1 WHERE telegram_id = ?");
	$sql->execute([$telegramId]);
}


$sql = $link->prepare("SELECT * FROM users WHERE telegram_id = ?");
$sql->execute([$data['message']['from']['id']]);
$regData = $sql->fetch(PDO::FETCH_ASSOC);

if($data['message']['chat']['id'] != -1001960359734){
	// До регистрации пользователя
	//file_put_contents("testresult.txt", $regData);
	if (empty($regData)) {
		//file_put_contents("testresult.json", json_encode($regData));
		// && !empty($data['message']['text'])
		$text = $data['message']['text'];
		if(true){
			sendTelegram(
				'sendMessage', 
				array(
					'chat_id' => $data['message']['chat']['id'],
					'text' => "*Здравствуйте, я онлайн-помощник неоники 🙂*\n\nНаши сотрудники свяжутся с Вами в ближайшее время!",
					'parse_mode' => 'Markdown',
				)
			);
			$sql = $link->prepare("INSERT INTO users VALUES (?, ?, ?)");
			$sql->execute([null, $data['message']['from']['id'], null]);

			$res = json_decode(createTopic(
				array(
					'chat_id' => '-1001960359734',
					'name' => "Чат с {$data['message']['from']['first_name']} {$data['message']['from']['last_name']} [{$data['message']['from']['id']}]",
				)
			), true);

			$sql = $link->prepare("SELECT * FROM users WHERE telegram_id = ?");
			$sql->execute([$data['message']['from']['id']]);
			$regData = $sql->fetch(PDO::FETCH_ASSOC);
			
			$sql = $link->prepare("UPDATE users SET topic_id = ? WHERE telegram_id = ?");
			$sql->execute([$res['result']['message_thread_id'], $regData['telegram_id']]);
			exit();
		}
	}
	else{
		/* sendTelegram(
			'sendMessage', 
			array(
				'chat_id' => '-1001960359734',
				'message_thread_id' => $regData['topic_id'],
				'text' => $data['message']['text'],
			)
		); */
		forwardMessage(
			array(
				'from_chat_id' => $data['message']['chat']['id'],
				'chat_id' => '-1001960359734',
				'message_thread_id' => $regData['topic_id'],
				'message_id' => $data['message']['message_id'],
			)
		);
	
		/* sendTelegram(
			'sendMessage', 
			array(
				'chat_id' => $data['message']['chat']['id'],
				'text' => "Мы передали это сообщение команде. ",
			)
		);  */
		return;
	}

/* 	// Следующий ответ
	if($regData['step'] == 0){
		$sql = $link->prepare("UPDATE users SET given_name = ? WHERE telegram_id = ?");
		$sql->execute([$data['message']['text'], $data['message']['from']['id']]);
		sendTelegram(
			'sendMessage', 
			array(
				'chat_id' => $data['message']['chat']['id'],
				'text' => "Приятно познакомиться 🙂\nНаши сотрудники свяжутся с Вами в ближайшее время!"
			)
		); 
		nextStep($data['message']['from']['id']);
	}
	if($regData['step'] == 4){
		if($regData['topic_id'] == null || $regData['topic_id'] == 0){
			$res = json_decode(createTopic(
				array(
					'chat_id' => '-1001960359734',
					'name' => "Чат с {$regData['given_name']} [{$regData['telegram_id']}]",
				)
			), true);
			
			$sql = $link->prepare("UPDATE users SET topic_id = ? WHERE telegram_id = ?");
			$sql->execute([$res['result']['message_thread_id'], $regData['telegram_id']]);

			$sql = $link->prepare("SELECT * FROM users WHERE telegram_id = ?");
			$sql->execute([$regData['telegram_id']]);
			$regData = $sql->fetch(PDO::FETCH_ASSOC);

			sendTelegram(
				'sendMessage', 
				array(
					'chat_id' => '-1001960359734',
					'message_thread_id' => $regData['topic_id'],
					'parse_mode' => 'Markdown',
					'text' => "*Данные о пользователе*\n\n*ФИО*\n{$regData['given_name']}\n\n*Адрес проживания*\n{$regData['address']}\n\n*Номер телефона*\n{$regData['phone_number']}",
				)
			);
		}
	
	}*/
}
else{
	$sql = $link->prepare("SELECT * FROM users WHERE topic_id = ?");
	$sql->execute([$data['message']['message_thread_id']]);
	$regData = $sql->fetch(PDO::FETCH_ASSOC);

	/* forwardMessage(
		array(
			'chat_id' => $regData['telegram_id'],
			'from_chat_id' => '-1001960359734',
			'message_id' => $data['message']['message_id'],
		)
	);  */
	sendTelegram(
		'copyMessage', 
		array(
			'chat_id' => $regData['telegram_id'],
			'from_chat_id' => '-1001960359734',
			'message_id' => $data['message']['message_id'],
		)
	);

}
?>