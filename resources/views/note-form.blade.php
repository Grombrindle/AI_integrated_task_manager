<!DOCTYPE html>
<html>

<head>
    <title>AI Note Processor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">AI Note Taker</h1>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" class="mb-8">
            @csrf
            <textarea name="note" rows="5" class="w-full border rounded p-2"
                placeholder="Paste your project note here...">{{ old('note') }}</textarea>
            <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded">
                Process with AI
            </button>
        </form>

        @if(session('tasks'))
            <div class="mt-4">
                <h2 class="text-xl font-bold mb-2">Extracted Tasks:</h2>
                <ul class="list-disc pl-5">
                    @foreach(session('tasks') as $task)
                        <li class="mb-1">{{ $task }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</body>

</html>