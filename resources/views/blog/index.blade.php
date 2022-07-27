@extends('layouts.app') 
@section('content') 
    <div class="container"> 
        <div class="row"> 
            <div class="col-12 pt-2"> 
                <div class="row"> 
                    <div class="col-8"> 
                    <h1 class="display-one">Blog do Ronald</h1> 
                        <p>Clique em cima de algum post para realizar a leitura!</p> 
                </div> 
                <div class="col-4"> 
                    <p>Criar novo Post:</p> 
                    <a href="/blog/create/post" class="btn btn-primary btn-sm">Adicionar Post</a> 
                </div> 
                </div> 
                    @forelse($posts as $post) 
                <ul> 
                    <li><a href="./blog/{{ $post->id }}">{{ ucfirst($post->title) }}</a></li> 
                </ul> 
                    @empty 
                        <p class="text-warning">Sem Posts Disponíveis</p> 
                    @endforelse 
                </div> 
        </div> 
    </div> 
@endsection 