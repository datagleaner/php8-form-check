#!/bin/sh
cd "$(dirname "$0")" || exit 1
fail() { echo "FAIL: $1"; exit 1; }
clean=$(mktemp)
send() { php -d display_errors=1 -r '$_POST = json_decode($argv[1], true); require $argv[2];' "$1" "$2" 2>&1; }
[ "$(php check.php legacy-form.php | grep -c 'で削除')" = 5 ] || fail "legacy findings"
php check.php fixed-form.php check.php > /dev/null || fail "false alarm"
printf '<?php $o->each($f); A::split(1); function ereg() {} // each($x)\n$s = "each(1)"; if ($a) { b(); }\n' > "$clean"
php check.php "$clean" > /dev/null || fail "false alarm on methods, comments or text"
rm -f "$clean"
send '{"name":"山田","email":"a@example.com","body":"x"}' legacy-form.php | grep -q "error" || fail "legacy runs"
[ "$(send '{"name":"<b>","email":"a@example.com","body":"x"}' fixed-form.php)" = "OK: &lt;b&gt;" ] || fail "good input"
[ "$(send '{}' fixed-form.php | wc -l | tr -d ' ')" = 3 ] || fail "empty input"
send '{"name":["x"],"email":"a@b.jp\nBcc: c@d.jp","body":"x"}' fixed-form.php | grep -q "形式が正しく" || fail "header injection"
echo "OK on $(php -r 'echo PHP_VERSION;')"
