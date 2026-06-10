<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name='csrf-token' content="{{csrf_token()}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Slide</title>
    <script src="{{asset('bootstrap.min.js')}}"></script>
    <script src="{{asset('jquery.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">

    <style>
        .head{
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .slide{
            width: 600px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
        }
        .slide-inner{
            display: flex;
            transition: .2s ease-in-out;
        }
        .slide-item{
            min-width: 100%;
            display: grid;
            align-items: center;
            justify-content: center;
        }
        .slide-item *{
            grid-area: 1/1/2/2;
        }
        .slide-controls{
            display: flex;
            gap: 10px;
            align-items: center;
            width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .slide-controls button{
            font-size: 36px;
            background-color: transparent;
            border: none;
        }
        .thumbnails{
            overflow: hidden;
            width: 100%;
            flex:1;
        }
        .thumbnails-inner{
            display: flex;
            transition: .2s ease-in-out;
            gap: 10px;
        }
        .thumbnail{
            min-width: 100px;
            background-position: center;
            background-size:cover;
            height: 100px;
            cursor: pointer;
        }
        .active{
            border:5px solid black;
        }
        .likes{
            background-color:rgba(255,255,255,0.8);
            padding: 5px 10px;
            align-self: end;
            width:fit-content;
            border-radius:10px;
            font-size: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <div class="head">
            <h2>{{$album->title}}</h2>
            <p>by {{$album->user->username}}</p>
        </div>
        <div class="slide mt-3">
            <div class="slide-inner">
                @foreach($album->photos as $photo)
                    <div id="{{$photo->id}}" class="slide-item">
                        <img src="{{$photo->url}}" alt="">
                        <div class="likes">
                            <span class="heart">&hearts;</span>
                            x
                            <span class="count"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="my-3 text-center">
            Photo <span class="idx"></span> of {{count($album->photos)}}
        </div>
        <div class="slide-controls">
            <button onclick='prevSlide()'>&#10094;</button>
            <div class="thumbnails">
                <div class="thumbnails-inner">
                    <?php
                        $i = 0
                    ?>
                    @foreach($album->photos as $photo)
                        <div
                            style="background-image:url('{{$photo->url}}')"
                            class="thumbnail"
                            onclick='showSlide(<?php echo $i?>)'
                        >
                        </div>
                        <?php $i++;?>
                    @endforeach
                </div>
            </div>
            <button onclick='nextSlide()'>&#10095;</button>
        </div>
    </main>


    <script>
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
            }
        })

        const slides = document.querySelectorAll('.slide-item')
        const thumbnails = document.querySelectorAll('.thumbnail')
        const thumbnailsContainer = document.querySelector('.thumbnails')

        const likePhoto = () => {
            const id = slides[currentSlide].getAttribute('id')

            $.ajax({
                url:"{{url('/likes')}}",
                method:"post",
                data:{
                    photo_id:id
                },
                success:res=>{
                    console.log(res)
                    getPhotoLikes()
                },
                error:(xhr,status,err)=>{
                    console.log(xhr.responseText)
                }
            })
        }

        const unlikePhoto = () => {
            const id = slides[currentSlide].getAttribute('id')

            $.ajax({
                url:"{{url('/likes')}}",
                method:"delete",
                data:{
                    photo_id:id
                },
                success:res=>{
                    console.log(res)
                    getPhotoLikes()
                },
                error:(xhr,status,err)=>{
                    console.log(xhr.responseText)
                }
            })
        }

        const getPhotoLikes = () => {
            const id = slides[currentSlide].getAttribute('id')

            $.ajax({
                url:"{{url('/likes')}}",
                method:"get",
                data:{
                    photo_id:id
                },
                success:res=>{
                    console.log(res)

                    slides[currentSlide].querySelector('.likes .count').innerHTML = res.likes

                    if(res.userLiked){
                        slides[currentSlide].querySelector('.likes .heart').classList.add('text-danger')
                        slides[currentSlide].querySelector('.likes').addEventListener('click',unlikePhoto)
                        slides[currentSlide].querySelector('.likes').removeEventListener('click',likePhoto)
                    }else{
                            slides[currentSlide].querySelector('.likes .heart').classList.remove('text-danger')
                            slides[currentSlide].querySelector('.likes').addEventListener('click',likePhoto)
                            slides[currentSlide].querySelector('.likes').removeEventListener('click',unlikePhoto)
                        }
                    },
                    error:(xhr,status,err)=>{
                        console.log(xhr.responseText)
                    }

                })
            }

            const showActiveThumbail = () => {
                const activeRect = thumbnails[currentSlide].getBoundingClientRect()
                const containerRect = thumbnailsContainer.getBoundingClientRect()

                if(activeRect.left < containerRect.left){
                    thumbnailsContainer.scrollLeft += activeRect.left - containerRect.left
                }else if(activeRect.right > containerRect.right){
                    thumbnailsContainer.scrollLeft += activeRect.right - containerRect.right
                }
            }


            let currentSlide = 0
            const showSlide = idx => {
                if(idx >= slides.length){
                    currentSlide = 0
                }else if(idx < 0){
                    currentSlide = slides.length - 1
                }else{
                    currentSlide = idx
                }

                const offset = `${-100 * currentSlide}%`
                document.querySelector('.slide-inner').style.translate = offset
                thumbnails.forEach(t => t.classList.remove('active'))
                thumbnails[currentSlide].classList.add('active')
                document.querySelector('.idx').innerHTML = currentSlide + 1
                showActiveThumbail()
                getPhotoLikes()
            }
            showSlide(currentSlide)
            const nextSlide = () => {
                showSlide(currentSlide + 1)
            }
            const prevSlide = () => {
                showSlide(currentSlide - 1)
            }
        </script>
    </body>
    </html>
