<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Doc</title>
</head>
<body>
    @if(session("login"))
        <script>location="company"</script>
    @endif
    @if(session("error"))
        <script>alert("error")</script>
    @endif
    <h1>登入</h1>
    <form action="login" method="post">
        @csrf
        <p>驗證碼</p>
        <input type="text" name="password">
        <button>登入</button>
    </form>
       <?php session(["error" => false])?>
</body>
</html>
