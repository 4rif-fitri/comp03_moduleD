<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Albums</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">

    <style>
        #add_btn{
            width: 200px;
            height: 200px;
            background-color: gray;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 128px;
            cursor: pointer;
        }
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
            align-self: end
        }
        .album form{
            justify-self: end;
        }
    </style>
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <h2>Albums</h2>
        <div id="albums">
            @foreach($albums as $album)
                <div
                    style="background-image:url('{{$album->thumbnail ? $album->thumbnail->url : ''}}')"
                    onclick="window.location = '{{url('/album/'.$album->id)}}'" class='album'
                >
                    <div class="details">
                        {{$album->title}}
                    </div>
                    <form action="{{url('/album')}}" method="post">
                        @csrf
                        @method("delete")
                        <input type="text" name="id" value="{{$album->id}}" hidden>
                        <input type="submit" class="btn btn-danger" value="X">
                    </form>
                </div>
            @endforeach
            <div data-bs-toggle='modal' data-bs-target='#add_modal' id="add_btn">
                <p>+</p>
            </div>
        </div>
    </main>
    <div class="modal fade" id="add_modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Add Album</h3>
                </div>
                <div class="modal-body">
                    <form class="mx-auto" style='width:fit-content' action="{{url('/albums')}}" method="post">
                        @csrf
                        <table>
                            <tbody>
                                <tr>
                                    <td>Title:</td>
                                    <td><input type="text" name='title'></td>
                                </tr>
                                <tr>
                                    <td>Status:</td>
                                    <td>
                                        <select name="status" style='width:100%'>
                                            <option value="0">Public</option>
                                            <option value="1">Private</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end gap-2 mt-2">
                            <input type="reset" class="btn btn-danger" value='Cancel' data-bs-dismiss='modal'>
                            <input type="submit" class="btn btn-success" value='Add'>
                        </div>
                        @if($errors->any())
                            <div class="mt-3 text-center text-danger d-flex flex-column gap-2">
                                @foreach ($errors->all() as $error)
                                    <span>{{$error}}</span>
                                @endforeach
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mt-3 text-center text-danger d-flex flex-column gap-2">
                                {{session('error')}}
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>


    </script>
</body>
</html>
