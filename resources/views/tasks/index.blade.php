<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Task Management') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-100">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">My Tasks</h3>
                            <p class="text-gray-500 mt-1">Manage and track your daily activities</p>
                        </div>
                        <div class="flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-2xl text-blue-700 font-semibold">
                            <span class="text-sm uppercase tracking-wider">Total:</span>
                            <span class="text-xl">{{ Auth::user()->tasks->count() }}</span>
                        </div>
                    </div>

                    <!-- Quick Add Form -->
                    <form action="{{ route('tasks.store') }}" method="POST" class="mb-10 flex flex-col gap-4 bg-gray-50 p-6 rounded-3xl border border-dashed border-gray-200">
                        @csrf
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <input type="text" name="title" placeholder="Titre de la tâche..." required 
                                    class="w-full rounded-2xl border-transparent focus:border-blue-500 focus:ring-blue-500 bg-white shadow-sm transition placeholder-gray-400 text-gray-900 px-6 py-3">
                            </div>
                            <button type="submit" 
                                class="px-8 py-3 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition active:scale-95 flex items-center gap-2 shadow-lg shadow-blue-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Ajouter
                            </button>
                        </div>
                        <div>
                            <textarea name="description" placeholder="Ajouter une description (optionnel)..." 
                                class="w-full rounded-2xl border-transparent focus:border-blue-500 focus:ring-blue-500 bg-white shadow-sm transition placeholder-gray-400 text-gray-900 px-6 py-3 resize-none" rows="2"></textarea>
                        </div>
                    </form>

                    <!-- Tasks List -->
                    <div class="grid grid-cols-1 gap-4">
                        @forelse(Auth::user()->tasks->sortByDesc('created_at') as $task)
                            <div x-data="{ editing: false, title: '{{ addslashes($task->title) }}' }" 
                                class="group flex items-center justify-between p-6 rounded-3xl border border-gray-100 bg-white hover:border-blue-200 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300">
                                <div class="flex items-center space-x-6 flex-1">
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="transition transform hover:scale-110">
                                            @if($task->is_completed)
                                                <div class="w-8 h-8 bg-emerald-500 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200 rotate-3 group-hover:rotate-0 transition">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                </div>
                                            @else
                                                <div class="w-8 h-8 border-2 border-gray-200 rounded-2xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-200"></div>
                                            @endif
                                        </button>
                                    </form>
                                    
                                    <div class="flex-1">
                                        <!-- View Mode -->
                                        <div x-show="!editing" class="flex flex-col">
                                            <span class="text-xl font-semibold {{ $task->is_completed ? 'text-gray-400 line-through' : 'text-gray-900' }}">
                                                {{ $task->title }}
                                            </span>
                                            @if($task->description)
                                                <p class="text-sm text-gray-500 mt-1 {{ $task->is_completed ? 'line-through opacity-50' : '' }}">
                                                    {{ $task->description }}
                                                </p>
                                            @endif
                                            <div class="flex items-center space-x-3 mt-1">
                                                <span class="text-xs text-gray-400 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $task->created_at->diffForHumans() }}
                                                </span>
                                                @if($task->is_completed)
                                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase tracking-widest rounded-lg">Done</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Edit Mode -->
                                        <form x-show="editing" action="{{ route('tasks.update', $task) }}" method="POST" @click.away="editing = false" class="flex flex-col gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="title" x-model="title" 
                                                class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2 text-gray-900 font-semibold"
                                                @keydown.escape="editing = false">
                                            <textarea name="description" 
                                                class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 py-2 text-sm text-gray-500 resize-none" rows="2"
                                                @keydown.escape="editing = false">{{ $task->description }}</textarea>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" @click="editing = false" class="text-xs text-gray-500 hover:text-gray-700">Annuler</button>
                                                <button type="submit" class="text-xs bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-3 opacity-0 group-hover:opacity-100 transition-all duration-200 transform translate-x-4 group-hover:translate-x-0">
                                    <button @click="editing = !editing" class="p-3 text-gray-400 hover:text-blue-500 hover:bg-blue-50 rounded-2xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-3 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-20 bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                                <div class="inline-flex p-6 bg-white shadow-sm rounded-3xl mb-4">
                                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">Your list is empty</h4>
                                <p class="text-gray-500 max-w-xs mx-auto mt-2">Time to plan your next big thing! Use the form above to add your first task.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
