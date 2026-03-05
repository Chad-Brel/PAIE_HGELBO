@extends('adminlte::page')

@section('title', 'Modifier Agent')

@section('content_header')
    <h3>
        <i class="fas fa-user-edit"></i> Modifier Agent
    </h3>
@stop

@section('content')

    <div class="card card-warning card-outline">

        <div class="card-body">

            <form action="{{ route('agents.update', $agent->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('agents._form')

                <button class="btn btn-warning mt-3">
                    Modifier
                </button>

            </form>

        </div>

    </div>

@stop
