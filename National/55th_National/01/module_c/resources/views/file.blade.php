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
    <img class="back" src="{{$data['cover']}}" alt="picture">
    <p class="title">{{$data['title']}}</p>
    <div>
        <div class="content">
            @foreach($data['body'] as $key => $item)
                @php
                    echo $item
                @endphp
            @endforeach
        </div>
        <div class="data">
            <p>Date:{{$data['date']}}</p>
            <p>
                tags:
                @foreach($data['tags']??[] as $item)
                    <a href="{{asset('tags/' . $item)}}">{{$item}}</a>
                @endforeach
            </p>
            <p>Draft: false</p>
        </div>
    </div>

</body>
</html>
