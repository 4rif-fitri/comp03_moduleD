<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Change Album Status</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <h2>Change Album Status</h2>
        <h5>Albums of {{$user->username}}</h5>
        <table class='table table-striped'>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->albums as $album)
                    <tr>
                        <td>{{$album->title}}</td>
                        <td>{{$album->status == 0 ? 'Public' : "Private"}}</td>
                        <form action="{{url('/useralbums')}}" method="post">
                            @csrf
                            @method("PATCH")
                            <input type="text" name='album_id' value='{{$album->id}}' hidden>
                            <td>
                                <select name="status">
                                    <option value="0" {{$album->status == 0 ? "selected" : ''}}>Public</option>
                                    <option value="1" {{$album->status == 1 ? "selected" : ''}}>Private</option>
                                </select>
                            </td>
                            <td>
                                <input type="submit" class="btn btn-success" value='Change'>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
    
</body>
</html>