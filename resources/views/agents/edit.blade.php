@extends('adminlte::page')

@section('title', 'Modifier Agent')

@section('content_header')
    <div class="container-fluid">
        <h4>
            <i class="fas fa-user-edit mr-2"></i>
            Modifier l’Agent
        </h4>
    </div>
@stop

@section('content')

    <div class="container-fluid">
        <div class="card card-warning card-outline shadow">
            <div class="card-body">

                <form method="POST" action="{{ route('agents.update', $agent->id) }}" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    @include('agents._form')

                </form>

            </div>
        </div>
    </div>

@stop
