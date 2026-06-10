<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Index</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">
</head>
<body>
    @include('components.header')
    <main class='p-4 mx-auto' style='width:fit-content'>
        <h2>Index | Login</h2>
        <form action="./" method="post">
            @csrf
            <table>
                <tbody>
                    <tr>
                        <td>Username / Email:</td>
                        <td><input type="text" name='identifier'></td>
                    </tr>
                    <tr>
                        <td>Password:</td>
                        <td><input type="password" name='password'></td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-2 d-flex gap-2 justify-content-end">
                <input type="reset" class="btn btn-danger" value='Reset'>
                <input type="submit" class="btn btn-primary" value='Login'>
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
    </main>

</body>
</html>
