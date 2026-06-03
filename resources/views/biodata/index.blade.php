<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata - {{ $biodata->first_name }} {{ $biodata->last_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .biodata-container {
            background: white;
        }
        .resume-card {
            background: white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .section-title {
            color: #667eea;
            border-bottom: 3px solid #667eea;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .profile-photo {
            width: 150px;
            height: 150px;
            border: 5px solid white;
            object-fit: cover;
            background-color: #667eea;
        }
        .info-badge {
            background-color: #f0f4ff;
            color: #667eea;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            margin: 4px;
            display: inline-block;
        }
    </style>
</head>
<body class="biodata-container min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="resume-card rounded-lg overflow-hidden">
            <!-- Header Section -->
            <div class="header-section p-8 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="mr-8">
                        @if($biodata->photo_path)
                            <img src="{{ asset($biodata->photo_path) }}" alt="Profile Photo" class="profile-photo">
                        @else
                            <div class="profile-photo" style="display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: bold;">
                                {{ substr($biodata->first_name, 0, 1) }}{{ substr($biodata->last_name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold mb-2">{{ $biodata->first_name }} {{ $biodata->last_name }}</h1>
                        <p class="text-xl opacity-90 mb-4">{{ $biodata->program }}</p>
                        <div class="space-y-1 text-sm">
                            <p><i class="fas fa-phone mr-2"></i>{{ $biodata->phone }}</p>
                            <p><i class="fas fa-envelope mr-2"></i>{{ $biodata->email }}</p>
                            <p><i class="fas fa-map-marker-alt mr-2"></i>{{ $biodata->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="p-8">
                <!-- About -->
                @if($biodata->about)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold section-title">About</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $biodata->about }}</p>
                </div>
                @endif

                <!-- Personal Information -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold section-title">Personal Information</h2>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-gray-600 text-sm">Date of Birth</p>
                            <p class="text-lg font-semibold">{{ $biodata->date_of_birth->format('F d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Gender</p>
                            <p class="text-lg font-semibold">{{ $biodata->gender }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Nationality</p>
                            <p class="text-lg font-semibold">{{ $biodata->nationality }}</p>
                        </div>
                    </div>
                </div>

                <!-- Education -->
                @if($education && count($education) > 0)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold section-title">Education</h2>
                    <div class="space-y-6">
                        @foreach($education as $edu)
                        <div class="border-l-4 border-blue-500 pl-4">
                            <p class="text-gray-600 text-sm font-semibold">{{ $edu['year'] }}</p>
                            <p class="text-lg font-bold text-gray-800">{{ $edu['school'] }}</p>
                            @if($edu['course'])
                            <p class="text-gray-700">{{ $edu['course'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Skills -->
                @if($skills && count($skills) > 0)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold section-title">Skills</h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach($skills as $skill)
                        <span class="info-badge font-semibold">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
