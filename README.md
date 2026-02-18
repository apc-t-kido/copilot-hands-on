# copilot-hands-on


## 天気予報アプリ仕様

### 概要
Open-Meteo APIを利用し、指定都市（例：大阪）の1週間分の天気予報（天気状態・最高/最低気温・降水量）をWebページで表示します。

### 主な機能
- 都市の緯度・経度を指定し、Open-Meteo APIから週間天気データを取得
- 天気コードを日本語の天気状態に変換
- 取得したデータをテーブル形式でWeb表示
- エラー時はエラーメッセージを表示

### 画面仕様
- /weather にアクセスすると週間天気予報が表示される
- テーブルには日付・天気・最高気温・最低気温・降水量を表示

### 使用API
- [Open-Meteo Weather API](https://open-meteo.com/)

### 主なファイル構成
- app/Http/Controllers/FukuiWeatherController.php … 天気取得・表示ロジック
- resources/views/weather.blade.php … 天気予報表示用ビュー
- routes/web.php … ルーティング設定

### クラス図（UML, mermaid記法）

```mermaid
classDiagram
	class FukuiWeatherController {
		+index()
	}
	class WeatherView
	class OpenMeteoAPI
	FukuiWeatherController --> WeatherView : render
	FukuiWeatherController --> OpenMeteoAPI : fetch
```

## 2026/02/18 変更点

- 都市選択機能を追加し、福井・東京・大阪・札幌の天気予報を切り替え可能にしました。
- 選択した都市が画面上で保持されるようになりました。
- コントローラー・ビューの該当箇所を修正。

### 使い方
- /weather にアクセスし、画面上部のプルダウンから都市を選択してください。
- 都市を切り替えると、その都市の週間天気予報が表示されます。