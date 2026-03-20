<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
@if(session("login"))
    <script>location.href='company'</script>
@endif
@if(session("error"))
    <script>alert("錯誤")</script>
@endif
<form action="login" method="post">
    <h1>登入頁面</h1>
    <input type="text" name="verify">
    <button>登入</button>
</form>
<?php session(["error" => false])?>
</body>
</html>
