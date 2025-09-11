@extends('layouts.app')

@section('title', 'Usuario - Información')

@section('content')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header bg-light border-bottom font-weight-bold">
        <i class="fas fa-database"></i> Datos del Registro
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Minimizar">
            <i class="fas fa-minus"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <p><strong>Nombre:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Estado:</strong> {!! $user->state_html !!}</p>
        <p><strong>Foto:</strong>
@if($user->photo)
  <img src="{{ asset('storage/photos/' . $user->photo) }}"
       class="img-circle elevation-2"
       alt="Foto del usuario"
       width="100">
@else
  <img src="{{ asset('adminlte/img/user2-160x160.jpg') }}"
       class="img-circle elevation-2"
       alt="Foto por defecto"
       width="100">
@endif
    
        </p>
      </div>
      <div class="card-footer text-center">
        <a href="{{ route('auth_management.users.index') }}" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Regresar
        </a>
      </div>
    </div>
  </div>
</div>
@endsection