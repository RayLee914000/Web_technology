<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>02_module_c</title>
    <link rel="stylesheet" href="{{asset("public/style.css")}}">
</head>
<body>
    <header></header>
    <h1>Listing Page Layout</h1>
    <div class="box">
        <ul>
            @foreach($data['folder']?? [] as $item)
                <li><a href="{{$item["url"]}}">{{$item["name"]}}</a></li>
            @endforeach
            @foreach($data["file"]??[] as $item)
                @if(!$item["draft"] && strcmp($item["date"], date("Y-m-d")) < 0)
                    <li>
                        <a href="{{asset("heritages") . $item["url"]}}">{{$item['name']}}</a>
                        <p>{{$item["summary"]??""}}</p>
                    </li>
                @endif
            @endforeach
        </ul>
        <form class="search" action="{{asset('search')}}">
            <p>Search</p>
            <div>
                <input type="text" name="search" placeholder="KEYWORD">
                <button>Search</button>
            </div>
        </form>
    </div>
</body>
</html>
