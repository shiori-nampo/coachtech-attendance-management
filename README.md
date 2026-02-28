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
php artisan migrate:fresh --seed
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


## テストアカウント
## 管理者ユーザー
email: admin@test.com
password: coachtech

## 一般ユーザー
email: user1@test.com
password: coachtech

email: user2@test.com
password: coachtech

email: user3@test.com
password: coachtech

email: user4@test.com
password: coachtech

email: user5@test.com
password: coachtech

email: user6@test.com
password: coachtech

email: user7@test.com
password: coachtech


## 実装機能一覧
- ユーザー登録・ログイン機能・管理者ログイン機能（Laravel Fortify）
  - バリデーションはフォームリクエストで管理しています。
- メール認証機能（MailHogを使用）
  - 開発環境では MailHog にて認証メールを確認できます。
- 打刻機能（出勤・休憩・休憩戻り・退勤）
  - 出勤・退勤は1日１回、休憩は1日に何回でも打刻可能です。
- 勤怠一覧・詳細表示（一般ユーザー）
  - 勤怠情報を一覧表示、詳細ボタンから詳細情報を表示できます。
- 勤怠情報修正申請機能
  - 勤怠詳細画面から勤怠情報を修正申請できます。
- 勤怠一覧・詳細表示機能（管理者）
  - その日付の全一般ユーザーの勤怠情報とその詳細が表示できます。
- 勤怠詳細情報修正機能（管理者）
  - 勤怠情報の修正ができ、修正された内容は全一般ユーザーにも反映されます。
- ユーザー情報取得機能(管理者)
  - 全一般ユーザーの氏名、メールアドレス、勤怠情報が表示されます。
- 勤怠情報修正申請承認機能（管理者）
  - 一般ユーザーから修正申請された内容を承認することができます。



## テーブル仕様
### usersテーブル
| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | unisigned bigint | ◯ |  | ◯ |  |
| name | varchar(100) |  |  | ◯ |  |
| email | varchar(100) |  | ◯ | ◯ |  |
| password | varchar(255) |  |  | ◯ |  |
| email_verified_at | timestamp |  |  |  |  |
| is_admin | boolean |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### attendancesテーブル
| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | unisigned bigint | ◯ |  | ◯ |  |
| user_id | unisigned bigint |  |  | ◯ | users(id) |
| work_date| date |  |  | ◯ |  |
| clock_in | datetime |  |  | ◯ |  |
| clock_out | datetime |  |  |  |  |
| remarks | text |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### break_timesテーブル
| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | unisigned bigint | ◯ |  | ◯ |  |
| attendance_id | unisigned bigint |  |  | ◯ | attendances(id) |
| start_time| datetime |  |  |  |  |
| finish_time | datetime |  |  |  |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |

### applicationsテーブル
| カラム名 | 型 | primary key | unique key | not null | foreign key |
| --- | --- | --- | --- | --- | --- |
| id | unisigned bigint | ◯ |  | ◯ |  |
|attendance_id | unisigned bigint |  |  | ◯ | attendances(id) |
| user_id | unisigned bigint |  |  | ◯ | users(id) |
| status | varchar(100) |  |  | ◯ |  |
| requested_data | json |  |  | ◯ |  |
| created_at | timestamp |  |  |  |  |
| updated_at | timestamp |  |  |  |  |


## PHPUnitを利用したテストに関して
* PHPUnit実行時は testing 環境が使用されます。
以下のコマンド:  
```
//テスト用データベースの作成
docker-compose exec mysql bash
mysql -u root -p
//パスワードはrootと入力
create database attendance_test_db;
exit

docker-compose exec php bash
php artisan test
```
