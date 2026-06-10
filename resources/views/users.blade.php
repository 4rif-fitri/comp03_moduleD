<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Users</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <h2>Users</h2>
        <table class='table table-striped'>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Albums</th>
                    <th>Photos</th>
                    <th>Likes</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <?php
                        $userLikes = 0;
                        foreach($photos as $photo){
                            if($photo->user->id == $user->id){
                                $userLikes += count($photo->likes);
                            }
                        }
                    ?>
                    <tr>
                        <td>{{$user->username}}</td>
                        <td>{{count($user->albums)}}</td>
                        <td>{{count($user->photos)}}</td>
                        <td>{{$userLikes}}</td>
                        <td>
                            <form action="{{url('/users')}}" method='post'>
                                @csrf
                                @method("delete")
                                <input type="text" name='id' value="{{$user->id}}" hidden>
                                <input type="submit" class='btn btn-danger' value='Delete'>
                            </form>
                        </td>
                        <td>
                            <a class="btn btn-primary" href="{{url('/useralbums/'.$user->id)}}">
                                Change Album Status
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
    
</body>
</html>