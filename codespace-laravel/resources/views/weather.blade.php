<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>福井の週間天気予報</title>
    <style>
        body { font-family: sans-serif; }
        table { border-collapse: collapse; margin: 1em 0; }
        th, td { border: 1px solid #ccc; padding: 0.5em 1em; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>{{ $city ?? '天気' }}の週間天気予報</h1>
    <form method="GET" action="{{ url()->current() }}">
        <label for="city">都市を選択:</label>
        <select name="city" id="city" onchange="this.form.submit()">
            <option value="fukui" {{ ($city ?? '') == '福井' ? 'selected' : '' }}>福井</option>
            <option value="tokyo" {{ ($city ?? '') == '東京' ? 'selected' : '' }}>東京</option>
            <option value="osaka" {{ ($city ?? '') == '大阪' ? 'selected' : '' }}>大阪</option>
            <option value="sapporo" {{ ($city ?? '') == '札幌' ? 'selected' : '' }}>札幌</option>
        </select>
    </form>
    @isset($error)
        <p style="color:red;">{{ $error }}</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>日付</th>
                    <th>天気</th>
                    <th>最高気温 (℃)</th>
                    <th>最低気温 (℃)</th>
                    <th>降水量 (mm)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($forecasts as $f)
                    <tr>
                        <td>{{ $f['date'] }}</td>
                        <td>{{ $f['desc'] }}</td>
                        <td>{{ $f['max'] }}</td>
                        <td>{{ $f['min'] }}</td>
                        <td>{{ $f['rain'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endisset
    <p><a href="/">トップへ戻る</a></p>
</body>
</html>
