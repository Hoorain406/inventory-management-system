@extends('layouts.app')

@section('title', 'Edit category')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Edit {{ $category->name }}</h1>

<form method="POST" action="{{ route('categories.update', $category) }}" class="bg-white border border-ink/10 rounded-lg p-6 space-y-4 max-w-lg">
    @csrf @method('PUT')
    <div>
        <label class="block text-sm font-medium mb-1">Name</label>
        <input name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded border border-ink/20 px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full rounded border border-ink/20 px-3 py-2 text-sm">{{ old('description', $category->description) }}</textarea>
    </div>
    <button type="submit" class="bg-ink text-white text-sm px-4 py-2 rounded">Save changes</button>
</form>
@endsection
