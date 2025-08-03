{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-primary">Edit Data Member</h2>

    <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Member</label>
            <input type="text" name="name" id="name" 
                class="form-control @error('name') is-invalid @enderror" 
                value="{{ old('name', $member->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Member</label>
            <input type="email" name="email" id="email" 
                class="form-control @error('email') is-invalid @enderror" 
                value="{{ old('email', $member->email) }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Foto Member (opsional)</label>
            <input type="file" name="photo" id="photo" 
                class="form-control @error('photo') is-invalid @enderror" accept="image/*">
            @if($member->photo)
                <img src="{{ asset('storage/' . $member->photo) }}" alt="Foto Member" class="img-thumbnail mt-2" style="max-width: 150px;">
            @endif
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Member</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
// Validasi client side Bootstrap 5
(() => {
  'use strict';
  const forms = document.querySelectorAll('form');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>

@endsection --}}

@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="h3 text-primary fw-bold mb-4">Edit Anggota</h1>

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $member->email }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ $member->phone }}">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
