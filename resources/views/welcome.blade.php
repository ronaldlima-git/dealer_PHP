@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 text-center pt-5">
                <h1 class="display-one mt-5">{{ config('app.name') }}</h1>
                <p>Este é um blog criado como exame prático,clique abaixo para acessá-lo.</p>
                <br>
                <a href="/blog" class="btn btn-outline-primary">Acessar Blog</a>
            </div>
        </div>
    </div>
@endsection