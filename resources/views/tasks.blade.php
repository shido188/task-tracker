<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8 border border-slate-200">
        
        <!-- Header -->
        <div class="mb-6 border-b border-slate-100 pb-4">
            <h3 class="text-2xl font-bold text-slate-800">My Tasks</h3>
            <p class="text-slate-500 text-sm">Keep track of your daily practice</p>
        </div>

        <!-- Add Task Form -->
        <form action="/tasks" method="POST" class="flex gap-2 mb-6">
            @csrf
            <input 
                type="text" 
                name="title" 
                placeholder="What needs to be done?" 
                required
                class="flex-1 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-700"
            >
            <button 
                type="submit" 
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg transition-colors shadow-sm"
            >
                Add
            </button>
        </form>

        <!-- Task List -->
        <ul class="space-y-3">
            @forelse($tasks as $task)
                <li class="p-0">
                    <form action="/tasks/{{ $task->id }}" method="POST" class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200 text-slate-700 font-medium">
                        @csrf
                        @method('DELETE')

                        <span class="flex-1">{{ $task->title }}</span>

                        <div class="flex items-center gap-2">
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full font-semibold">Active</span>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm px-3 py-1 rounded-lg transition-colors shadow-sm">Done</button>
                        </div>
                    </form>
                </li>
            @empty
                <li class="text-center py-6 text-slate-400 italic">
                    No tasks added yet!
                </li>
            @endforelse
        </ul>

    </div>

</body>
</html>