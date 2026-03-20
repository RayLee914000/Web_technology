<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('public/file.css')}}">
</head>
<body>
    <img src="{{$data['cover']}}" alt="" class="bg-img">
    <h1>{{$data["title"]}}</h1>
    <div class="box">
        <div class="content">
            @foreach($data["body"] as $item)
                @php echo $item @endphp
            @endforeach
        </div>
        <div class="aside">
            <p>Date: {{$data["date"]}}</p>
            <p>tags:
                @foreach($data["tags"]??[] as $tag)
                    <a href="{{asset("tags"). "/" . $tag}}">{{$tag}}</a>
                @endforeach
            </p>
            <p>Draft: false</p>
        </div>
    </div>
</body>
</html>
