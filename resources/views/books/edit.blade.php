{{-- @extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6 text-blue-600">Edit Buku</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-300 rounded text-red-700">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="title">Judul Buku</label>
            <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="author">Penulis</label>
            <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="category">Kategori</label>
            <input type="text" name="category" id="category" value="{{ old('category', $book->category) }}"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2" for="cover">Upload Cover (Opsional)</label>
            <input type="file" name="cover" id="cover" class="block w-full text-gray-700 border rounded py-2 px-3">
            @if ($book->cover)
                <p class="mt-2 text-sm text-gray-500">Cover saat ini:</p>
                <img src="{{ asset('storage/'.$book->cover) }}" alt="Cover Buku" class="mt-2 w-32 h-40 object-cover border rounded">
            @endif
        </div>

        <div class="flex items-center justify-between">
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Update Buku
            </button>
            <a href="{{ route('books.index') }}" 
               class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                Kembali
            </a>
        </div>
    </form>
@endsection --}}

@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="h3 text-primary fw-bold mb-4">Edit Buku</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" value="{{ $book->category }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover (opsional)</label>
            <input type="file" name="cover" class="form-control">
            @if($book->cover)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="Cover" width="80">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
