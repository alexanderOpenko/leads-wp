<?php
add_action('rest_api_init', 'manage_form_submit');

function manage_form_submit()
{
    register_rest_route('api/v1', 'submitForm', [
        'methods' => 'POST',
        'callback' => 'submitForm',
        'permission_callback' => '__return_true'
    ]);
}
function sendMessageToBot($telegramMessage)
{
    $botToken = '7714671112:AAFTR8leic_-Qng-Z6grQ5pRaNDy9cME8nM';
    $telegramApiUrl = "https://api.telegram.org/bot$botToken";

    function getChatIds($telegramApiUrl)
    {
        $url = "$telegramApiUrl/getUpdates";
        $response = json_decode(file_get_contents($url), true);

        $chatIds = [];

        if ($response['ok']) {
            foreach ($response['result'] as $update) {
                if (isset($update['message']['chat']['id'])) {
                    $chatId = $update['message']['chat']['id'];
                    if (!in_array($chatId, $chatIds)) {
                        $chatIds[] = $chatId;
                    }
                }
            }
        }

        return $chatIds;
    }

    function sendMessageToAll($telegramApiUrl, $chatIds, $message)
    {
        foreach ($chatIds as $chatId) {
            $url = "$telegramApiUrl/sendMessage?chat_id=$chatId&text=" . urlencode($message);
            file_get_contents($url);
        }
    }

    $chatIds = getChatIds($telegramApiUrl);

    sendMessageToAll($telegramApiUrl, $chatIds, $telegramMessage);
}

function validation($name, $phone, $email)
{
    $errors = [];

    if (empty($name)) {
        $errors['name'] = true;
    }

    if (empty($phone)) {
        $errors['phone'] = 'emptyPhone';
    } elseif (!preg_match("/^\\+?[1-9][0-9]{7,14}$/", $phone)) {
        $errors['phone'] = 'failedPhone';
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = true;
    }

    return $errors;
}


function submitForm($data)
{
    $params = $data->get_params();
    $errors = [];

    $name = sanitize_text_field($data['name']);
    $phone = sanitize_text_field(implode('', explode(' ', $data['phone'])));
    $email = sanitize_email($data['email']);
    $problem = sanitize_textarea_field($data['problem']);

    $errors = validation($name, $phone, $email);

    if (!empty($errors)) {
        return new WP_REST_Response([
            'status' => 'error',
            'errors' => $errors,
        ], 400);
    }

    $utmParams = array_filter($params, fn($value, $key) => str_starts_with($key, 'utm_'), ARRAY_FILTER_USE_BOTH);

    $utmString = implode('; ', array_map(
        fn($key, $value) => "$key=" . (string)$value, // Приводим значение к строке
        array_keys($utmParams),
        $utmParams
    )) . ';';

    $utmString = $utmString === ';' ? '' : $utmString;

    $utcString = $data['utc_date'];
    $utcDate = new DateTime($utcString, new DateTimeZone('UTC'));
    $utcDate->setTimezone(new DateTimeZone('Europe/Kyiv'));

    wp_insert_post([
        'post_type' => 'lead',
        'post_title' => $name,
        'post_status' => 'publish',
        'meta_input' => [
            'name' => $name,
            'phone' => $phone,
            'description' => $problem,
            'email' => $email,
            'utm' => $utmString,
            'time' => $utcDate->format('d/m/Y H:i')
        ]
    ], true);

    $recipients = explode(', ', get_option('email_options')['email_field']);
    $subject = 'Новий лід';

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: Ваше имя <your-email@example.com>'
    ];

    require get_theme_file_path('/inc/message.php');

    $sent = wp_mail($recipients, $subject, $message, $headers);

    if (!$sent) {
        return new WP_REST_Response([
            'status' => 'error',
            'errors' => 'failed email',
        ], 400);
    }

    $telegramMessage = "Новий лід:\n";
    $telegramMessage .= "імя: " . htmlspecialchars($name) . "\n";
    $telegramMessage .= "Телефон: " . htmlspecialchars($phone) . "\n";
    $telegramMessage .= "Email: " . htmlspecialchars($email) . "\n";
    $telegramMessage .= "Проблема: " . $problemText . "\n";
    $telegramMessage .= "UTM-мітки: " . htmlspecialchars($utmString) . "\n";
    $telegramMessage .= "Дата запиту: " . $utcDate->format('d/m/Y H:i') . "(за Київським часом)" . "\n";

    sendMessageToBot($telegramMessage);

    return new WP_REST_Response([
        'status' => 'success',
    ], 200);
}
