<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Stats Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $total = Auth::user()->tasks->count();
                    $completed = Auth::user()->tasks->where('is_completed', true)->count();
                    $pending = $total - $completed;
                @endphp
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4 transition hover:shadow-md">
                    <div class="p-3 bg-blue-50 rounded-xl">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Tasks</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $total }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4 transition hover:shadow-md">
                    <div class="p-3 bg-amber-50 rounded-xl">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pending }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4 transition hover:shadow-md">
                    <div class="p-3 bg-emerald-50 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Completed</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $completed }}</p>
                    </div>
                </div>
            </div>

            <!-- Task Management Section -->
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-100">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-gray-900">My Tasks</h3>
                    </div>

                    <!-- Quick Add Form -->
                    <form action="{{ route('tasks.store') }}" method="POST" class="mb-8 flex flex-col gap-4">
                        @csrf
                        <div class="flex gap-4">
                            <input type="text" name="title" placeholder="Titre de la tâche..." required 
                                class="flex-1 rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 bg-gray-50 transition placeholder-gray-400 text-gray-900">
                            <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-2xl hover:bg-blue-700 transition active:scale-95 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Ajouter
                            </button>
                        </div>
                        <textarea name="description" placeholder="Description (optionnel)..." 
                            class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 bg-gray-50 transition placeholder-gray-400 text-gray-900 resize-none" rows="2"></textarea>
                    </form>

                    <!-- Tasks List -->
                    <div class="space-y-4">
                        @forelse(Auth::user()->tasks->sortByDesc('created_at') as $task)
                            <div x-data="{ editing: false, title: '{{ addslashes($task->title) }}' }" 
                                class="group flex items-center justify-between p-4 rounded-2xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50/30 transition-all duration-200">
                                <div class="flex items-center space-x-4 flex-1">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="transition transform hover:scale-110">
                                            @if($task->is_completed)
                                                <div class="w-6 h-6 bg-emerald-500 rounded-full flex items-center justify-center">
                                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                </div>
                                            @else
                                                <div class="w-6 h-6 border-2 border-gray-300 rounded-full hover:border-blue-500 transition"></div>
                                            @endif
                                        </button>
                                    </form>
                                    
                                    <div class="flex-1">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex flex-col">
                                            <span class="text-lg font-medium {{ $task->is_completed ? 'text-gray-400 line-through' : 'text-gray-900' }}">
                                                {{ $task->title }}
                                            </span>
                                            @if($task->description)
                                                <p class="text-sm text-gray-500 mt-0.5 {{ $task->is_completed ? 'line-through opacity-50' : '' }}">
                                                    {{ $task->description }}
                                                </p>
                                            @endif
                                            <span class="text-[10px] text-gray-400 mt-1">Créé {{ $task->created_at->diffForHumans() }}</span>
                                        </div>

                                        <!-- Edit Mode -->
                                        <form x-show="editing" action="{{ route('tasks.update', $task) }}" method="POST" @click.away="editing = false" class="flex flex-col gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="title" x-model="title" 
                                                class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-1 text-gray-900 font-medium"
                                                @keydown.escape="editing = false">
                                            <textarea name="description" 
                                                class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-1 text-xs text-gray-500 resize-none" rows="2"
                                                @keydown.escape="editing = false">{{ $task->description }}</textarea>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" @click="editing = false" class="text-[10px] text-gray-500 hover:text-gray-700 uppercase font-bold">Annuler</button>
                                                <button type="submit" class="text-[10px] bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 uppercase font-bold">Sauvegarder</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button @click="editing = !editing" class="p-2 text-gray-400 hover:text-blue-500 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="inline-flex p-4 bg-gray-50 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <p class="text-gray-500 font-medium">No tasks found. Relax or add a new one!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
