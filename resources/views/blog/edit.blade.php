@extends('layouts.app') 
@section('content') 
 
 <div class="container"> 
 <div class="row"> 
 <div class="col-12 pt-2"> 
 <a href="/blog" class="btn btn-outline-primary btn-sm">Go back</a> 
 <div class="border rounded mt-5 pl-4 pr-4 pt-4 pb-4"> 
 <h1 class="display-4">Edit Post</h1> 
 <p>Editar e enviar Post para Atualização</p> 
 
 <hr> 
 
 <form action="" method="POST"> 
    @csrf 
    @method('PUT') 
    <div class="row"> 
    <div class="control-group col-12"> 
        <label for="title">Título do Post</label> 
        <input type="text" id="title" class="form-control" name="title" placeholder="Enter Post Title" value="{{ $post->title }}" required> 
    </div> 
    <div class="control-group col-12 mt-2"> 
        <label for="body">Conteúdo do Post</label> 
        <textarea id="body" class="form-control" name="body" placeholder="Enter Post Body" rows="5" required>{{ $post->body }}</textarea> 
    </div> 
    </div> 
    <div class="row mt-2"> 
        <div class="control-group col-12 text-center"> 
        <button id="btn-submit" class="btn btn-primary"> 
            Atualizar Post
        </button> 
    </div> 
    </div> 
 </form> 
 </div> 
 
 </div> 
 </div> 
 </div> 
 
@endsection 