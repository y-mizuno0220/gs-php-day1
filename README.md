# 休日の過ごし方アンケート

PHP の授業（Day1）の課題です。フォームで回答を受け取り、テキストファイルに保存して一覧で表示します。

## 動作確認

PHP で動くため、GitHub Pages では動きません。動くものはこちらです。

https://gs-deploy-mizuno.sakura.ne.jp/gs-php-day1/input.php

## ファイル構成

| ファイル | 役割 |
|---|---|
| `input.php` | 入力フォーム（名前・出身地・Email・休日の過ごし方・理想の休日） |
| `write.php` | `$_POST` で受け取り、`data/data.txt` に1行ずつ追記する |
| `read.php` | `data/data.txt` を読み込み、表で一覧表示する |
| `data/data.txt` | 保存先（`日時/名前/出身地/Email/休日の過ごし方/理想の休日`） |

## 使った技術

- 素の PHP（フレームワークなし）
- `file_put_contents`（`FILE_APPEND`）で保存、`file` と `explode` で読み込み
- 表示する値は `htmlspecialchars` を使った `h()` 関数を通して XSS を防いでいる
- ラジオボタンが未選択のときは `??` で「未設定」として保存する
