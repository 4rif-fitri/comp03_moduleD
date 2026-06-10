<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name='csrf-token' content="{{csrf_token()}}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Photo Albums | Manage Album</title>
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
        #photos{
            display: flex;
            flex-wrap:wrap;
            gap: 10px;
        }
        .photo{
            width: 200px;
            height: 200px;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            cursor: pointer;
            display: flex;
            justify-content: end;
        }
        .drop{
            width: 100vw;
            height: 100vh;
            background-color: rgba(0,0,0,0.7);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            display: none;
            pointer-events: none
        }
        .drop *{
            /* pointer-events: none; */
        }
        .deleteBtn{
            height: fit-content;
        }
    </style>
</head>
<body>
    @include('components.header')
    <main class='p-4'>
        <h2>Manage Album</h2>
        <form style='width: -content' action="{{url('/album')}}" method="post">
            @csrf
            @method('PATCH')
            <input type="text" name='id' value='{{$album->id}}' hidden>
            <table>
                <tbody>
                    <tr>
                        <td>Title: </td>
                        <td><input type="text" name='title' value='{{$album->title}}'></td>
                    </tr>
                    <tr>
                        <td>Status: </td>
                        <td>
                            <select name="status" style='width:100%'>
                                <option value="0" {{$album->status == 0 ? 'selected' : ''}}>Public</option>
                                <option value="1" {{$album->status == 1 ? 'selected' : ''}}>Private</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class='d-flex gap-2 mt-2 justify-content-end'>
                <input type="reset" class='btn btn-danger' value='Reset'>
                <input type="submit" class='btn btn-success' value='Update'>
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
        <hr>
        <div id="photos">
            <input class='add_btn' type="file" id="fileInput" accept='image/*' multiple hidden>
            <label class="add_btn" for="fileInput">
                <div class='add_btn' id="add_btn">
                    <p>+</p>
                </div>
            </label>
        </div>
    </main>
    <div class="drop">
        <h1>Drop images to upload</h1>
    </div>
    <div class="modal fade" id="preview">
        <div
            class="modal-dialog modal-dialog-centered"
            style='width:100vw;height:90vh;display:flex;align-items:center;justify-content:center;padding:0;'
        >
            <img id="preview-image" src="" alt="">
        </div>
    </div>


    <script>
        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr("content")
            }
        })

        const previewPhoto = e => {
            let url = e.data.url

            $('#preview').modal('show')
            document.querySelector('#preview-image').src = url
        }

        const deletePhoto = (e) => {
            e.stopPropagation();
            let id = e.data.id

            $.ajax({
                url:"{{url('/photos')}}",
                method:"delete",
                data:{
                    id:id
                },
                success:res=>{
                    console.log(res)
                    getAlbumPhotos()
                },
                error:(xhr,status,err)=>{
                    console.log(xhr.responseText)
                }
            })
        }

        const getAlbumPhotos = () => {
            $.ajax({
                url:"{{url('/photos')}}",
                method:"get",
                data:{
                    album_id:"{{$album->id}}"
                },
                success:res=>{
                    console.log(res)

                    $('#photos').children(":not('.add_btn')").remove()

                    let photos = res.photos

                    photos.forEach(photo => {
                        const div = document.createElement("div")
                        div.classList.add('photo')
                        div.style.backgroundImage = `url('${photo.url}')`
                        $(div).on('click',{url:photo.url},previewPhoto)

                        const deleteBtn = document.createElement('button');
                        deleteBtn.classList.add('btn')
                        deleteBtn.classList.add('btn-danger')
                        deleteBtn.classList.add('deleteBtn')
                        deleteBtn.innerHTML = 'X'
                        $(deleteBtn).on('click',{id:photo.id},deletePhoto)
                        div.appendChild(deleteBtn)

                        $('#photos').prepend(div)
                    })
                },
                error:(xhr,status,err)=>{
                    console.log(xhr.responseText)
                }
            })
        }
        getAlbumPhotos()


        const uploadPhotos = (e) => {
            const selectedFiles = e.type == 'drop' ? e.dataTransfer.files : e.target.files

            for(let i = 0;i<selectedFiles.length;i++){
                const file = selectedFiles[i]
                const url = URL.createObjectURL(file)
                const img = new Image()
                img.src = url
                img.onload = () => {
                    let width = img.width
                    let height = img.height
                    const maxWidth = 600
                    const maxHeight = 600

                    let scalingFactor = Math.min(maxHeight/height,maxWidth/width)

                    if(scalingFactor < 1){
                        width *= scalingFactor
                        height *= scalingFactor
                    }

                    img.width = width
                    img.height = height

                    const canvas = document.createElement('canvas')
                    const ctx = canvas.getContext('2d')

                    canvas.width = width
                    canvas.height = height

                    ctx.drawImage(img,0,0,img.width,img.height)

                    const dataURL = canvas.toDataURL()

                    $.ajax({
                        url:"{{url('/photos')}}",
                        method:"post",
                        data:{
                            url:dataURL,
                            album_id:"{{$album->id}}"
                        },
                        success:res=>{
                            console.log(res)
                            getAlbumPhotos()
                        },
                        error:(xhr,status,err)=>{
                            console.log(xhr.responseText)
                        }
                    })

                }
            }

            //document.querySelector('#fileInput').value = ''
        }



        document.querySelector('#fileInput').addEventListener('change',uploadPhotos)

        const preventDefaults = (e) => {
            e.preventDefault()
        }
        const highlight = () => {
            document.querySelector('.drop').style.display = 'flex'
        }
        const unhighlight = () => {
            document.querySelector('.drop').style.display = 'none'
        }

        ["dragover","dragenter","dragleave",'drop'].forEach(eventName => {
            document.addEventListener(eventName,preventDefaults)
        });
        ["dragover","dragenter"].forEach(eventName => {
            document.addEventListener(eventName,highlight)
        });
        ["dragleave",'drop'].forEach(eventName => {
            document.addEventListener(eventName,unhighlight)
        });
        document.addEventListener('drop',uploadPhotos)
    </script>
</body>
</html>
