<?php
$required = ['name' => 'お名前', 'email' => 'メールアドレス', 'body' => 'お問い合わせ内容'];
$input = [];
$errors = [];
foreach ($required as $key => $label) {
    $value = $_POST[$key] ?? '';
    $input[$key] = is_string($value) ? trim($value) : '';
    if ($input[$key] === '') {
        $errors[] = $label . 'を入力してください。';
    }
}
if ($input['email'] !== '' && filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'メールアドレスの形式が正しくありません。';
}
if ($errors) {
    echo implode("\n", $errors), "\n";
} else {
    $headers = ['From' => 'form@example.com', 'Reply-To' => $input['email']];
    echo 'OK: ', htmlspecialchars($input['name'], ENT_QUOTES, 'UTF-8'), "\n";
}
