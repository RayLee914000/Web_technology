<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('public/folder.css')}}">
</head>
<body>
    <header></header>
    <h1>Listing Page Layout</h1>
    <div>
        <ul>
            @foreach($data['folder']??[] as $item)
                <li><a href="{{$item['path']}}">{{$item['name']}}</a></li>
            @endforeach
            @foreach($data['file']??[] as $item)
                @if(!$item['draft'] && strcmp($item['date'], date('Y-m-d')) < 0)
{{--                    @dd($_SERVER['REQUEST_URI'])--}}
                    <li><a href="{{asset("heritages") . $item['url']}}">{{$item['name']}}</a></li>
                    @isset($item['summary'])
                        <p>{{$item['summary']}}</p>
                    @endisset
                @endif
            @endforeach
        </ul>

        <form class="search" action="{{asset("search")}}">
            <p style="margin-right: 4px">Search </p>
            <input type="text" placeholder="KEYWORD" name="search">
            <button >Search</button>
        </form>
    </div>
</body>
</html>
