# TemplateApp Laravel

ZackeyLabにおけるLaravelアプリケーションの開発・運用テンプレート。

## 主な機能

- Laravel Fortifyによる認証
- 初期管理者アカウントの作成
- DatabaseServerとの連携
- StorageServerとの連携
- 共通レイアウト・UIコンポーネント
- レスポンシブ・ダークモード対応
- 日本語・日本時間対応

## 使用技術

| 項目 | 技術 |
|:-|:-|
| 言語 | PHP 8.5 / JavaScript |
| フレームワーク | Laravel 13 |
| フロントエンド | Blade / Alpine.js |
| CSS | Tailwind CSS v4 |
| ビルドツール | Vite |
| 認証 | Laravel Fortify |
| アイコン | Lucide |
| データベース | MySQL |
| ストレージ | RustFS（S3互換） |
| Webサーバー | Apache |
| 実行環境 | Docker / Docker Compose |

## ディレクトリ構成

```text
template-app-laravel/
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── docker/
│   └── php/
│       └── uploads.ini
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       └── components/
│           ├── form/
│           ├── layouts/
│           └── ui/
├── routes/
├── storage/
├── Dockerfile
├── compose.yaml
└── .env.example
```

## コンテナ構成

### Dockerfile

| 項目 | 設定値 |
|:-|:-|
| PHP | 8.5 |
| Webサーバー | Apache |
| Composer | 2系 |
| Node.js | 24系 |
| HTTPポート | 80 |
| Viteポート | 5173 |
| 作業ディレクトリ | /var/www/html |
| 公開ディレクトリ | /var/www/html/public |

### Docker Compose

| 項目 | 設定値 |
|:-|:-|
| サービス名 | app |
| バインドIPアドレス | BIND_IP |
| 公開ポート番号 | APP_PORT |
| マウント方式 | バインドマウント |
| 環境変数ファイル | .env |
| 再起動ポリシー | RESTART_POLICY |
| タイムゾーン | Asia/Tokyo |
| ホスト接続 | host.docker.internal |

## ポート構成

| サービス | 内部ポート | 公開ポート |
|:-|:-|:-|
| app | 80 | 8001 |

公開ポートは環境変数ファイルで変更可能。

## 環境構築

共通の環境構築手順に従い、
以下のプロジェクト固有の設定を行う。

### 1. プロジェクト設定

新規アプリケーションの作成時に、
`.env` 及び `.env.example` の以下の項目を変更する。

| 設定項目 | 初期値 |
|:-|:-|
| COMPOSE_PROJECT_NAME | template-app-laravel |
| APP_NAME | TemplateApp |
| APP_PORT | 8001 |

データベース名及びバケット名は、
標準で `COMPOSE_PROJECT_NAME` を使用する。

### 2. 初期管理者アカウントの設定

| 設定項目 | 設定値 |
|:-|:-|
| ADMIN_NAME | 管理者名 |
| ADMIN_EMAIL | メールアドレス |
| ADMIN_PASSWORD | パスワード |

### 3. データベースの設定

DatabaseServerでデータベース及び接続ユーザーを作成する。

| 設定項目 | 開発環境 | 本番環境（例） |
|:-|:-|:-|
| DB_CONNECTION | mysql | mysql |
| DB_HOST | host.docker.internal | 192.168.1.101 |
| DB_PORT | 3306 | 3306 |
| DB_DATABASE | プロジェクト名 | プロジェクト名 |
| DB_USERNAME | 接続ユーザー名 | 接続ユーザー名 |
| DB_PASSWORD | 接続パスワード | 接続パスワード |

### 4. ストレージの設定

StorageServerでバケットを作成し、
接続用のアクセスキーを発行する。

| 設定項目 | 開発環境 | 本番環境（例） |
|:-|:-|:-|
| FILESYSTEM_DISK | s3 | s3 |
| AWS_ENDPOINT | http://host.docker.internal:3307 | http://192.168.1.101:3307 |
| AWS_DEFAULT_REGION | us-east-1 | us-east-1 |
| AWS_BUCKET | プロジェクト名 | プロジェクト名 |
| AWS_USE_PATH_STYLE_ENDPOINT | true | true |
| AWS_ACCESS_KEY_ID | アクセスキー | アクセスキー |
| AWS_SECRET_ACCESS_KEY | シークレットキー | シークレットキー |

外部ストレージを使用しない場合は、
`FILESYSTEM_DISK=local` を設定する。

### 5. マネージャーの設定

マネージャーと連携する場合のみ設定する。

| 設定項目 | 設定値 |
|:-|:-|
| MANAGER_URL | マネージャーの接続先URL |
| MANAGER_API_KEY | API認証キー |

### 6. 動作確認

共通の環境構築手順を完了後、
ブラウザから `APP_URL` に設定したURLへアクセスする。

初期管理者アカウントでログインできることを確認する。

## 共通設定

### アプリケーション設定

`config/app.php` に以下の初期値を設定する。

| 項目 | 設定値 |
|:-|:-|
| timezone | Asia/Tokyo |
| locale | ja |
| fallback_locale | ja |
| faker_locale | ja_JP |

### ファイルアップロード設定

`docker/php/uploads.ini` でアップロード容量を設定する。

| 設定項目 | 設定値 |
|:-|:-|
| upload_max_filesize | 10M |
| post_max_size | 12M |

### セッション・キャッシュ設定

| 設定項目 | 初期値 |
|:-|:-|
| SESSION_DRIVER | database |
| SESSION_LIFETIME | 120 |
| CACHE_STORE | database |

## 共通コンポーネント

`resources/views/components/` に共通コンポーネントを配置する。

| ディレクトリ | 用途 |
|:-|:-|
| layouts | 共通レイアウト |
| ui | 表示用コンポーネント |
| form | 入力用コンポーネント |

### レイアウト

- ヘッダー
- メインコンテンツ
- サイドバー
- ナビゲーション
- レスポンシブ対応

### スタイル

`resources/css/` に共通スタイルを配置する。

| ファイル | 用途 |
|:-|:-|
| app.css | 共通スタイル・ユーティリティ |
| theme.css | カラーテーマ |

### カラーバリエーション

| variant | 用途 |
|:-|:-|
| primary | 基本 |
| surface | 背景 |
| safe | 成功・安全 |
| caution | 注意・警告 |
| danger | 危険・エラー |

| type | 用途 |
|:-|:-|
| fill | 塗りつぶし |
| soft | 薄い背景 |
| line | 枠線 |

## 認証・権限

Laravel Fortifyによるセッション認証を使用する。

- 標準のログイン・ログアウト機能を使用する。
- 初期管理者アカウントは環境変数から生成する。
- 認証が必要なルートには `auth` ミドルウェアを使用する。
- 未認証ユーザー専用のルートには `guest` ミドルウェアを使用する。

## ストレージ

ファイル操作にはLaravelのStorageファサードを使用する。

保存先は環境変数 `FILESYSTEM_DISK` で指定する。

| ディスク | 保存先 |
|:-|:-|
| local | ローカルストレージ |
| public | 公開用ローカルストレージ |
| s3 | StorageServer（RustFS） |

保存先の切り替えに対応するため、
原則としてアプリケーション内でディスク名を固定しない。

## 注意事項

- プロジェクト名及び公開ポート番号の重複を避ける。
- データベース及びバケットは事前に作成する。
- 管理者用の接続情報をアプリケーションから使用しない。
- 認証情報は `.env` に設定し、Gitの管理対象外とする。
- 環境変数の変更後は必要に応じてコンテナを再作成する。
- アプリケーション固有の機能は各プロジェクトで実装する。

## 関連システム

- [DatabaseServer](https://github.com/ZackeyLab/database-server)
- [StorageServer](https://github.com/ZackeyLab/storage-server)

## 関連ドキュメント

環境構築、開発及びコンテナ操作については、
以下の共通ドキュメントを参照する。

- [初回構築手順](https://github.com/ZackeyLab/.github/blob/main/docs/setup.md)
- [開発手順](https://github.com/ZackeyLab/.github/blob/main/docs/development.md)
- [コンテナ操作](https://github.com/ZackeyLab/.github/blob/main/docs/operation.md)
- [Laravel固有手順](https://github.com/ZackeyLab/.github/blob/main/docs/laravel.md)