@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold mb-6">Create Biodata</h1>

        <form action="{{ route('biodata.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- First Name -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">First Name</label>
                    <input type="text" name="first_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('first_name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Last Name</label>
                    <input type="text" name="last_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('last_name') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Middle Name -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Middle Name</label>
                    <input type="text" name="middle_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                </div>

                <!-- Program -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Program/Degree</label>
                    <input type="text" name="program" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('program') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Phone</label>
                    <input type="text" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('phone') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('date_of_birth') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Gender</label>
                    <select name="gender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('gender') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Nationality -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Nationality</label>
                    <input type="text" name="nationality" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" required>
                    @error('nationality') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="mt-6">
                <label class="block text-gray-700 font-semibold mb-2">Address</label>
                <textarea name="address" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" rows="3" required></textarea>
                @error('address') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- About -->
            <div class="mt-6">
                <label class="block text-gray-700 font-semibold mb-2">About</label>
                <textarea name="about" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" rows="4" placeholder="Tell us about yourself"></textarea>
            </div>

            <!-- Photo -->
            <div class="mt-6">
                <label class="block text-gray-700 font-semibold mb-2">Profile Photo</label>
                <input type="file" name="photo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                <p class="text-gray-500 text-sm mt-2">Accepted formats: JPG, PNG, GIF (Max 2MB)</p>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex gap-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 font-semibold">
                    Create Biodata
                </button>
                <a href="{{ route('biodata.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
