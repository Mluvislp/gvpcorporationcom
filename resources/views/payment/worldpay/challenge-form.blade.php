<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>3DS Challenge</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .loading {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
<form id="challengeForm" name="challenge" method="POST" action="{{ $url }}">
    <input type="hidden" name="JWT" value="{{ $jwt }}" />
    @if(!empty($reference))
    <input type="hidden" name="reference" value="{{ $reference }}" />
    @endif
    @if(!empty($md))
    <input type="hidden" name="MD" value="{{ $md }}" />
    @endif
</form>

<script>
    window.onload = function() {
        document.getElementById('challengeForm').submit();
    };
</script>
</body>
</html>

