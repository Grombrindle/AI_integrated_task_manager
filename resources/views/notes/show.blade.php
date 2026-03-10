<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks generated</title>
    @vite('resources/css/app.css')
    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen p-6">
        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
                <div class="bg-gradient px-6 py-8 text-white flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold">Tasks Generated</h1>
                        <p class="text-indigo-100 mt-2">Based on your note, here are the AI-suggested tasks</p>
                    </div>
                    <a href="{{ route('notes.create') }}" class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition">
                        &larr; New Note
                    </a>
                </div>

                @if(session('success'))
                    <div class="m-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="p-6">
                    <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-700 mb-2">Original Note</h2>
                        <p class="text-gray-600">{{ $note->content }}</p>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Tasks</h2>

                    @if($note->tasks->count())
                        <div class="space-y-4">
                            @foreach($note->tasks as $task)
                                <div class="border border-gray-200 rounded-lg p-5 hover:shadow-md transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold text-gray-800">{{ $task->title }}</h3>
                                            <p class="text-gray-600 mt-1">{{ $task->description }}</p>
                                            <div class="mt-3 flex items-center text-sm">
                                                <span class="text-gray-500 mr-2">Assigned to:</span>
                                                @if($task->assignedUser)
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-medium">
                                                        {{ $task->assignedUser->name }} ({{ $task->assignedUser->role }})
                                                    </span>
                                                @else
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-medium">
                                                        Unassigned – no matching user
                                                    </span>
                                                @endif
                                                <span class="ml-4 text-gray-400">Status:</span>
                                                <span class="ml-1 capitalize px-2 py-0.5 rounded-full text-xs 
                                                    @if($task->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800
                                                    @else bg-green-100 text-green-800
                                                    @endif">
                                                    {{ $task->status }}
                                                </span>
                                            </div>
                                        </div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-4 text-gray-500">No tasks were created. The AI might have had trouble processing the note.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>