<div x-data="{ open: false }" class="fixed bottom-6 right-6 z-50">
    <button @click="open = !open" class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-full shadow-2xl transition transform hover:scale-105 flex items-center justify-center focus:outline-none">
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 1.66-4 3-9 3s-9-1.34-9-3 4-3 9-3 9 1.34 9 3z"></path></svg>
        <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-20 right-0 w-[420px] h-[520px] bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 flex flex-col overflow-hidden">
        
        <div class="bg-gray-850 p-4 border-b border-gray-700 flex items-center space-x-3">
            <div class="bg-indigo-500/10 text-indigo-400 p-2 rounded-xl text-lg border border-indigo-500/20">🤖</div>
            <div>
                <h4 class="text-sm font-bold text-white">MediBot</h4>
                <div class="flex items-center space-x-1.5">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-[11px] text-gray-400">AI Medical Supplies Assistant</span>
                </div>
            </div>
        </div>

        <div class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-900/40">
            <div class="flex items-start space-x-2.5">
                <div class="bg-gray-800 p-1.5 rounded-lg text-sm border border-gray-700">🤖</div>
                <div class="bg-gray-800 text-gray-200 p-3 rounded-xl rounded-tl-none max-w-[85%] text-sm border border-gray-700 leading-relaxed">
                    Hello <span class="text-indigo-400 font-bold capitalize">{{ auth()->user()->role }}</span>! 👋 I'm MediBot, your AI Assistant for IconMed Supplies. How can I assist you today?
                </div>
            </div>

            <div class="flex items-start space-x-2.5">
                <div class="bg-gray-800 p-1.5 rounded-lg text-sm border border-gray-700">🤖</div>
                <div class="bg-gray-800 text-gray-200 p-3 rounded-xl rounded-tl-none max-w-[85%] text-sm border border-gray-700 whitespace-pre-line leading-relaxed">
                    🔥 Use a steam sterilizer for 20 minutes at 121°C.
                    💡 Ensure all instruments are clean and free of debris.
                    🩹 Verify the sterilization process with a biological indicator.
                    
                    <span class="text-indigo-400 font-medium block mt-2">How can I ensure my sterilization process is effective?</span>
                </div>
            </div>
        </div>

        <div class="p-3 bg-gray-850 border-t border-gray-700">
            <form class="flex items-center space-x-2">
                <input type="text" 
                       placeholder="Ask about medical supplies, installation, usage..." 
                       class="flex-1 bg-gray-900 text-sm border border-gray-700 rounded-xl px-3 py-2.5 text-gray-100 placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl font-medium text-sm transition">
                    Send
                </button>
            </form>
            <p class="text-[10px] text-gray-500 text-center mt-2">⚠️ MediBot provides structural system reference parameters. Always consult qualified clinical documentation.</p>
        </div>

    </div>
</div>