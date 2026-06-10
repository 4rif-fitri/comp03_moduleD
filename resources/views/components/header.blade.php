<?php
    use Illuminate\Support\Facades\Auth;
?>
<header>
    <h2 class='p-4'>Photo Albums</h2>
    <nav class='px-4 py-2'>
        <div class='d-flex gap-3'>
            @if(!Auth::check())
                <a href="./">Index</a>
                <a href="{{url('/register')}}">Register</a>
            @endif
            @if(Auth::check() && Auth::user()->role == 1)
                <a href="{{url('/users')}}">Users</a>
            @endif
            @if(Auth::check())
                <a href="{{url('/gallery')}}">Gallery</a>
                <a href="{{url('/albums')}}">Albums</a>
                <a href="{{url('/logout')}}">Logout</a>
            @endif
        </div>
        @if(Auth::check())
            <div>
                {{Auth::user()->username}}
            </div>
        @endif
    </nav>
</header>