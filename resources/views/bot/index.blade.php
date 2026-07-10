<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            🤖 MediBot — AI Medical Supplies Assistant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden flex flex-col" style="height: 70vh;">

                <!-- Chat Header -->
                <div class="bg-indigo-600 p-4 flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-xl">
                        🤖
                    </div>
                    <div>
                        <p class="text-white font-semibold">MediBot</p>
                        <p class="text-indigo-200 text-xs">AI Medical Supplies Assistant • Online</p>
                    </div>
                </div>

                <!-- Messages -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4" id="chat-messages">

                    <!-- Welcome Message -->
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-sm flex-shrink-0">
                            🤖
                        </div>
                        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg rounded-tl-none p-3 max-w-lg">
                            <p class="text-gray-800 dark:text-gray-200 text-sm">
                                Hello {{ auth()->user()->name }}! 👋 I'm <strong>MediBot</strong>, your AI assistant for IconMed Supplies.
                            </p>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">
                                I can help you with:
                            </p>
                            <ul class="text-gray-600 dark:text-gray-400 text-sm mt-1 space-y-1">
                                <li>🩺 Product information & recommendations</li>
                                <li>🔧 Equipment installation & usage guides</li>
                                <li>📦 Order & delivery questions</li>
                                <li>💊 Choosing the right medical supplies</li>
                            </ul>
                            <p class="text-gray-500 text-xs mt-2">How can I help you today?</p>
                        </div>
                    </div>

                </div>

                <!-- Suggested Questions -->
                <div class="px-4 pb-2 flex gap-2 flex-wrap" id="suggestions">
                    <button onclick="sendSuggestion('How do I use a pulse oximeter?')"
                        class="text-xs bg-indigo-50 dark:bg-gray-700 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full hover:bg-indigo-100 border border-indigo-200 dark:border-gray-600">
                        How do I use a pulse oximeter?
                    </button>
                    <button onclick="sendSuggestion('What PPE do I need for surgery?')"
                        class="text-xs bg-indigo-50 dark:bg-gray-700 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full hover:bg-indigo-100 border border-indigo-200 dark:border-gray-600">
                        What PPE do I need for surgery?
                    </button>
                    <button onclick="sendSuggestion('How do I sterilize surgical instruments?')"
                        class="text-xs bg-indigo-50 dark:bg-gray-700 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full hover:bg-indigo-100 border border-indigo-200 dark:border-gray-600">
                        How do I sterilize surgical instruments?
                    </button>
                </div>

                <!-- Input -->
                <div class="border-t dark:border-gray-700 p-4">
                    <div class="flex gap-3">
                        <input type="text" id="chat-input"
                            placeholder="Ask about medical supplies, usage, installation..."
                            class="flex-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-lg shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            onkeypress="handleKeyPress(event)">
                        <button onclick="sendMessage()"
                            id="send-btn"
                            class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium flex items-center gap-2">
                            <span>Send</span>
                            <span>➤</span>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        ⚠️ MediBot provides general guidance only. Always consult a qualified medical professional for clinical decisions.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let chatHistory = [];

        function handleKeyPress(event) {
            if (event.key === 'Enter') sendMessage();
        }

        function sendSuggestion(text) {
            document.getElementById('chat-input').value = text;
            document.getElementById('suggestions').style.display = 'none';
            sendMessage();
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            if (!message) return;

            // Add user message to UI
            appendMessage('user', message);
            input.value = '';

            // Show typing indicator
            const typingId = showTyping();

            // Disable send button
            const btn = document.getElementById('send-btn');
            btn.disabled = true;
            btn.classList.add('opacity-50');

            // Send to server
            fetch('{{ route('bot.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: message,
                    history: chatHistory
                })
            })
            .then(res => res.json())
            .then(data => {
                removeTyping(typingId);
                appendMessage('assistant', data.reply);
                chatHistory.push(
                    { role: 'user', content: message },
                    { role: 'assistant', content: data.reply }
                );
            })
            .catch(() => {
                removeTyping(typingId);
                appendMessage('assistant', 'Sorry, something went wrong. Please try again.');
            })
            .finally(() => {
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            });
        }

        function appendMessage(role, content) {
            const container = document.getElementById('chat-messages');
            const isUser = role === 'user';

            const div = document.createElement('div');
            div.className = `flex gap-3 ${isUser ? 'justify-end' : ''}`;

            div.innerHTML = isUser ? `
                <div class="bg-indigo-600 text-white rounded-lg rounded-tr-none p-3 max-w-lg">
                    <p class="text-sm">${escapeHtml(content)}</p>
                </div>
                <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white text-sm flex-shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            ` : `
                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-sm flex-shrink-0">
                    🤖
                </div>
                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg rounded-tl-none p-3 max-w-lg">
                    <p class="text-gray-800 dark:text-gray-200 text-sm whitespace-pre-wrap">${escapeHtml(content)}</p>
                </div>
            `;

            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        function showTyping() {
            const container = document.getElementById('chat-messages');
            const id = 'typing-' + Date.now();
            const div = document.createElement('div');
            div.id = id;
            div.className = 'flex gap-3';
            div.innerHTML = `
                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-sm flex-shrink-0">
                    🤖
                </div>
                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg rounded-tl-none p-3">
                    <div class="flex gap-1 items-center">
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:.15s"></div>
                        <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:.3s"></div>
                    </div>
                </div>
            `;
            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
            return id;
        }

        function removeTyping(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(text));
            return div.innerHTML;
        }
    </script>
</x-app-layout>