<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Task Manager</title>
    @vite('resources/css/app.css')
    <style>
        /* Optional custom gradient */
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-3xl w-full bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient px-6 py-8 text-white">
                <h1 class="text-3xl font-bold">AI Task Manager</h1>
                <p class="text-indigo-100 mt-2">Write a project note and let AI assign tasks to your team</p>
            </div>
            <div class="p-6 md:p-8">
                @if(session('error'))
                    <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded" role="alert">
                        <p class="font-bold">Error</p>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="note" class="block text-sm font-medium text-gray-700 mb-2">Your note</label>
                        <textarea name="note" id="note" rows="8"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-3 text-gray-700"
                            placeholder="E.g., The client wants a revision of the lobby design. Maria should update the 3D renders by Thursday, and then we need to send the new PDFs to John for review. Also, the structural calculations for the west wing need to be double-checked by someone from engineering.">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-6 rounded-lg shadow-md transition duration-200 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Process with AI
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-sm text-gray-500 border-t pt-4">
                    <p class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        The AI will break your note into tasks and suggest who should do them based on team roles.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>