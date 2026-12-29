<?php
const REMOVED = [
    'each' => ['8.0', 'foreach に置き換え'], 'create_function' => ['8.0', '無名関数に置き換え'],
    'get_magic_quotes_gpc' => ['8.0', '処理ごと削除'], 'get_magic_quotes_runtime' => ['8.0', '処理ごと削除'],
    'money_format' => ['8.0', 'NumberFormatter に置き換え'], 'ereg' => ['7.0', 'preg_match に置き換え'],
    'eregi' => ['7.0', 'preg_match（i 修飾子）に置き換え'], 'ereg_replace' => ['7.0', 'preg_replace に置き換え'],
    'split' => ['7.0', 'explode または preg_split に置き換え'], 'mysql_connect' => ['7.0', 'mysqli または PDO に置き換え'],
    'mysql_query' => ['7.0', 'mysqli または PDO に置き換え'], 'mysql_real_escape_string' => ['7.0', 'プリペアドステートメントに置き換え'],
];

function findings(string $code): array
{
    $skip = [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT];
    $tokens = array_values(array_filter(token_get_all($code), fn($t) => !is_array($t) || !in_array($t[0], $skip, true)));
    $found = [];
    $line = 1;
    foreach ($tokens as $i => $token) {
        $line = is_array($token) ? $token[2] : $line;
        $before = $tokens[$i - 1] ?? null;
        $after = $tokens[$i + 1] ?? null;
        $kind = is_array($before) ? $before[0] : $before;
        if (is_array($token) && in_array($token[0], [T_STRING, T_NAME_FULLY_QUALIFIED], true) && $after === '('
            && !in_array($kind, [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW], true)) {
            $name = ltrim(strtolower($token[1]), '\\');
            if (isset(REMOVED[$name])) {
                $found[] = [$line, $name . '()', ...REMOVED[$name]];
            }
        }
        if ($token === '{' && ($before === ']' || $kind === T_VARIABLE)) {
            $found[] = [$line, '$x{0} 形式の文字アクセス', '8.0', '$x[0] に置き換え'];
        }
    }
    return $found;
}

if (realpath($argv[0] ?? '') === __FILE__) {
    $total = 0;
    foreach (array_slice($argv, 1) as $path) {
        $files = is_dir($path) ? new RegexIterator(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)), '/\.php$/') : [$path];
        foreach ($files as $file) {
            foreach (findings(file_get_contents((string) $file)) as [$line, $what, $since, $fix]) {
                echo "$file:$line\t$what\tPHP $since で削除\t$fix\n";
                $total++;
            }
        }
    }
    echo "合計 $total 件\n";
    exit($total ? 1 : 0);
}
