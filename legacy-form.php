<?php
$required = array('name' => 'お名前', 'email' => 'メールアドレス', 'body' => 'お問い合わせ内容');
$errors = array();
if (get_magic_quotes_gpc()) {
    $_POST = array_map('stripslashes', $_POST);
}
while (list($key, $label) = each($required)) {
    if (!isset($_POST[$key]) || trim($_POST[$key]) == '') {
        $errors[] = $label . 'を入力してください。';
    }
}
if (!ereg('^[^@ ]+@[^@ ]+$', $_POST['email'])) {
    $errors[] = 'メールアドレスの形式が正しくありません。';
}
if ($_POST['name']{0} == ' ') {
    $_POST['name'] = ltrim($_POST['name']);
}
$escape = create_function('$v', 'return htmlspecialchars($v);');
if ($errors) {
    echo implode("\n", $errors), "\n";
} else {
    $headers = 'From: ' . $_POST['email'];
    echo 'OK: ', $escape($_POST['name']), "\n";
}
