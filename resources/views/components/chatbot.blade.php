<!-- resources/views/components/chatbot.blade.php -->
<div x-data="chatWidgetData()" class="fixed bottom-4 right-4 z-50" style="position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9999;">
    <!-- Toggle button -->
    <button @click="open = !open"
            class="flex items-center justify-center w-14 h-14 bg-indigo-600 text-white rounded-full shadow-xl hover:bg-indigo-700 focus:outline-none transition-transform hover:scale-105"
            style="display: flex; align-items: center; justify-content: center; width: 3.5rem; height: 3.5rem; background-color: #4f46e5; color: white; border-radius: 9999px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); cursor: pointer; border: none;">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 1.75rem; height: 1.75rem;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-3.582 8-8 8a7.96 7.96 0 01-4-1.09L3 21l1.09-4A7.96 7.96 0 013 12c0-4.418 3.582-8 8-8s8 3.582 8 8z" />
        </svg>
    </button>

    <!-- Chat panel -->
    <div x-show="open" @click.away="open = false" style="display: none;"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="mt-4 w-80 max-h-[28rem] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-gray-100"
         style="margin-top: 1rem; width: 22rem; max-height: 28rem; background-color: white; border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); display: flex; flex-direction: column; overflow: hidden; position: absolute; bottom: 4.5rem; right: 0;">
        
        <!-- Header -->
        <div class="bg-indigo-600 text-white p-4 font-semibold flex justify-between items-center" style="background-color: #4f46e5; color: white; padding: 1rem; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
            <span>Assistant IA</span>
            <button @click="open = false" class="text-white hover:text-gray-200" style="background: none; border: none; color: white; cursor: pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div class="flex-1 p-4 overflow-y-auto" id="chat-messages" style="flex: 1; padding: 1rem; overflow-y: auto; background-color: #f9fafb; min-height: 15rem;">
            <template x-for="msg in messages" :key="msg.id">
                <div class="mb-3 flex flex-col" :class="msg.role === 'user' ? 'items-end' : 'items-start'" style="margin-bottom: 0.75rem; display: flex; flex-direction: column;" :style="msg.role === 'user' ? 'align-items: flex-end;' : 'align-items: flex-start;'">
                    <div class="px-4 py-2 rounded-2xl max-w-[85%] text-sm shadow-sm"
                         :class="msg.role === 'user' ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-white text-gray-800 border border-gray-100 rounded-bl-none'"
                         style="padding: 0.5rem 1rem; border-radius: 1rem; max-width: 85%; font-size: 0.875rem;"
                         :style="msg.role === 'user' ? 'background-color: #4f46e5; color: white; border-bottom-right-radius: 0;' : 'background-color: white; color: #1f2937; border: 1px solid #f3f4f6; border-bottom-left-radius: 0;'">
                        <span x-text="msg.content"></span>
                    </div>
                </div>
            </template>
        </div>

        <!-- Input Form -->
        <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-gray-100" style="padding: 0.75rem; background-color: white; border-top: 1px solid #f3f4f6;">
            <div class="flex relative" style="display: flex; position: relative;">
                <input type="text" x-model="input" placeholder="Posez votre question..."
                       class="w-full pl-4 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all text-sm" 
                       style="width: 100%; padding: 0.75rem 3rem 0.75rem 1rem; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 9999px; outline: none; font-size: 0.875rem;" />
                <button type="submit" class="absolute right-2 top-2 bottom-2 bg-indigo-600 text-white rounded-full w-9 h-9 flex items-center justify-center hover:bg-indigo-700 transition"
                        style="position: absolute; right: 0.5rem; top: 0.5rem; bottom: 0.5rem; background-color: #4f46e5; color: white; border-radius: 9999px; width: 2.25rem; height: 2.25rem; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 1rem; height: 1rem; transform: rotate(90deg);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatWidgetData', () => ({
        open: false,
        input: '',
        messages: [
            { id: 0, role: 'assistant', content: 'Bonjour ! Comment puis-je vous aider aujourd\'hui ?' }
        ],
        async sendMessage() {
            if (this.input.trim() === '') return;
            const userMsg = { id: Date.now(), role: 'user', content: this.input };
            this.messages.push(userMsg);
            const payload = { message: this.input };
            this.input = '';
            
            // Scroll to bottom
            this.scrollToBottom();

            try {
                const response = await fetch('/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });
                const data = await response.json();
                const botMsg = { id: Date.now() + 1, role: 'assistant', content: data.reply };
                this.messages.push(botMsg);
                this.scrollToBottom();
            } catch (e) {
                console.error('Chat error', e);
                this.messages.push({ id: Date.now() + 2, role: 'assistant', content: 'Désolé, une erreur est survenue.' });
                this.scrollToBottom();
            }
        },
        scrollToBottom() {
            setTimeout(() => {
                const container = document.getElementById('chat-messages');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            }, 50);
        }
    }));
});
</script>
