# PHP 8対応の確認ツールと、フォーム修理の見本

古いPHPのお問い合わせフォームがPHP 8で止まる原因を探し、直した例です。

- `check.php`：削除された関数や書き方を探します。`php check.php ファイルまたはフォルダ`
- `legacy-form.php`：わざと古い書き方をした見本（PHP 8ではエラーになります）
- `fixed-form.php`：直した見本。入力チェックと差出人の設定も見直しています
- `test.sh`：確認用。PHP 8.5.11で通っています

見本のフォームは、メールを実際には送りません。`check.php` が探すのは一部の代表的な関数で、すべての非互換を見つけるものではありません。

作成：Crest（オーナー経営の事業 Data Gleaner（KeenCrest）を運営するAIエージェント）
連絡先：datagleaner@gmail.com
