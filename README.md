# coachtech勤怠管理アプリ

## 概要
coachtech勤怠管理アプリは、スタッフの勤怠の管理ができるアプリです。会員登録、ログイン、出勤時間、休憩入り、休憩戻り、退勤時間の打刻機能や、修正申請を一般ユーザーが行うことができます。<br>
管理者はログイン、勤怠情報、スタッフ情報、修正申請情報の閲覧、承認できる様になっています。メール認証には Mailhog を使用しています。

## 環境構築
**Dockerビルド**
1. `git clone git@github.com:shiori-nampo/coachtech-attendance-management.git`
2. DockerDesktopアプリを立ち上げる
3. `docker-compose up -d --build`

> *MacのM1・M2チップのPCの場合、`no matching manifest for linux/arm64/v8 in the manifest list entries`のメッセージが表示されビルドができないことがあります。
エラーが発生する場合は、docker-compose.ymlファイルの「mysql」内に「platform」の項目を追加で記載してください*
``` bash
mysql:
    platform: linux/x86_64
    image: mysql:8.0.26
    environment:
```

**Laravel環境構築**
1. `docker-compose exec php bash`
2. `composer install`
3. 「.env.example」ファイルを 「.env」ファイルに命名を変更。または、新しく.envファイルを作成
4. .envに以下の環境変数を追加
``` text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=attendance_db
DB_USERNAME=attendance_user
DB_PASSWORD=attendance_pass
```
5. アプリケーションキーの作成
```bash
php artisan key:generate
```

6. マイグレーションの実行
```bash
php artisan migrate
```

## 使用技術(実行環境)
- Docker / Docker Compose
- PHP8.1.33
- Laravel8.83.29
- MySQL8.0.44
- MailHog(メール認証用)

## ER図
![ER図](doc/er_diagram.png)

## URL
- 開発環境:http://localhost:8001/
- phpMyAdmin:http://localhost:8081
- MailHog:http://localhost:8026

## メール認証(MailHog)
.envに以下を追加してください

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=test@example.com
MAIL_FROM_NAME="coachtech-attendance-management"

※ 認証メールは MailHog(http://localhost:8026)で確認できます。



## 管理者ユーザー
email: admin@test.com
password: password

## 一般ユーザー
email: user1@test.com
password: password

email: user2@test.com
password: password

email: user3@test.com
password: password


## 実装機能一覧




## テーブル仕様




## テストアカウント




## PHPUnitを利用したテストに関して