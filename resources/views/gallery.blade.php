<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Gallery</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">

    <?php
        if(isset($_GET['date'])){
            $albums = $albums->orderBy("created_at",$_GET['date']);
        }
        if(isset($_GET['name'])){
            $albums = $albums->orderBy("title",$_GET['name']);
        }
        if(isset($_GET['creator'])){
            $albums = $albums->orderBy("user_id",$_GET['creator']);
        }

        $albums = $albums->get();
    ?>

    <style>
        #albums{
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .album{
            width: 200px;
            height: 200px;
            background-color: gray;
            cursor: pointer;
            display: grid;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .album *{
            grid-area: 1/1/2/2;
        }
        .album .details{
            padding: 10px;
            background-color:rgba(255,255,255,0.8);
            align-self: end;
            display: flex;
            flex-direction: column;
        }
        .details .creator{
            font-size: 14px;
        }
        .active{
            background-color: rgba(0,0,0,0.2) !important;
            border:none;
            text-decoration: none !important;
        }
        a.btn{
            text-decoration: underline;
        }
    </style>
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <h2>Gallery</h2>
        <div class="mb-3 d-flex gap-2 align-items-center">
            <span>Sort by: </span>
            <a href="{{url('/gallery'."?date=desc")}}" class="btn {{isset($_GET['date']) ? 'active' : ''}}">
                Date created
            </a>
            <a href="{{url('/gallery'."?name=asc")}}" class="btn {{isset($_GET['name']) ? 'active' : ''}}">
                Album Name
            </a>
            <a href="{{url('/gallery?creator=desc')}}" class="btn {{isset($_GET['creator']) ? 'active' : ''}}">
                Album Creator
            </a>
        </div>
        <div id="albums">
            @foreach($albums as $album)
                <div
                    style="background-image:url('{{$album->thumbnail ? $album->thumbnail->url : ''}}')"
                    onclick="window.location = '{{url('/slide/'.$album->id)}}'" class='album'
                >
                    <div class="details">
                        <span class="title fw-semibold">{{$album->title}}</span>
                        <span class="creator">{{$album->user->username}}</span>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if(count($albums) <= 0)
            <div class='p-4'>
                No albums made yet.
            </div>
        @endif
    </main>

</body>
</html>
