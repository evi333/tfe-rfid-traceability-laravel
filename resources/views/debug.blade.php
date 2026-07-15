<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        input, button { padding: 8px; }
        .box { margin-top: 16px; padding: 12px; border: 1px solid #ccc; }
        pre { white-space: pre-wrap; }
    </style>
</head>
<body>
    <h2>Debug tools</h2>

    <div class="box">
        <h3>Test production DB</h3>
        <form method="POST" action="{{ route('debug.testDb') }}">
            @csrf
            <label>Tag:</label>
            <input name="tag" value="YOUR_TAG_HERE" />
            <button type="submit">Test DB</button>
        </form>
    </div>

    <div class="box">
        <h3>Test antenna TCP</h3>
        <form method="POST" action="{{ route('debug.testAntenna') }}">
            @csrf
            <button type="submit">Test antenna</button>
        </form>
    </div>

    @if(session('result'))
        <div class="box">
            <h3>Result</h3>
            <pre>{{ print_r(session('result'), true) }}</pre>
        </div>
    @endif
</body>
</html>
