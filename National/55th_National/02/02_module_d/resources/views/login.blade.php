<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>登入</title>
</head>
<body>
    @if(session('error'))
        <script>alert("錯誤")</script>
    @endif
    @if(session('login'))
        <script>location.href='control'</script>
    @endif
    <h1>登入</h1>
    <form action="login" method="post">
        @csrf
        <p>通行碼：</p>
        <input type="text" name="password">
        <button>登入</button>
    </form>
</body>
</html>
