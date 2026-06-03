@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <a href="{{ route('biodata.index') }}" class="text-blue-500 hover:text-blue-700 mb-4 inline-block">← Back</a>

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-8">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold">{{ $biodata->first_name }} {{ $biodata->last_name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('biodata.edit', $biodata) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Edit</a>
                <form action="{{ route('biodata.destroy', $biodata) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Delete</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <p class="text-gray-600">Program</p>
                <p class="text-lg font-semibold">{{ $biodata->program }}</p>
            </div>
            <div>
                <p class="text-gray-600">Email</p>
                <p class="text-lg font-semibold">{{ $biodata->email }}</p>
            </div>
            <div>
                <p class="text-gray-600">Phone</p>
                <p class="text-lg font-semibold">{{ $biodata->phone }}</p>
            </div>
            <div>
                <p class="text-gray-600">Gender</p>
                <p class="text-lg font-semibold">{{ $biodata->gender }}</p>
            </div>
            <div>
                <p class="text-gray-600">Date of Birth</p>
                <p class="text-lg font-semibold">{{ $biodata->date_of_birth->format('F d, Y') }}</p>
            </div>
            <div>
                <p class="text-gray-600">Nationality</p>
                <p class="text-lg font-semibold">{{ $biodata->nationality }}</p>
            </div>
        </div>

        <div>
            <p class="text-gray-600">Address</p>
            <p class="text-lg">{{ $biodata->address }}</p>
        </div>
    </div>
</div>
@endsection
