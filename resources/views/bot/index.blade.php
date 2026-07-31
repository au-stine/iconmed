<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'IconMed Supplies') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --base:     #1E1E2E;
            --mantle:   #181825;
            --crust:    #11111B;
            --surface0: #313244;
            --surface1: #45475A;
            --surface2: #585B70;
            --text:     #CDD6F4;
            --subtext:  #A6ADC8;
            --mauve:    #CBA6F7;
            --blue:     #89B4FA;
            --green:    #A6E3A1;
            --red:      #F38BA8;
            --yellow:   #F9E2AF;
            --peach:    #FAB387;
            --teal:     #94E2D5;
            --font: 'Inter', system-ui, sans-serif;
        }

        html, body { height: 100%; font-family: var(--font); background: var(--base); color: var(--text); -webkit-font-smoothing: antialiased; }

        /* ── LAYOUT ── */
        .app-layout { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px; flex-shrink: 0;
            background: var(--crust);
            display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; bottom: 0;
            z-index: 50; border-right: 1px solid var(--surface0);
        }

        .sidebar-brand {
            padding: 0;
            background: transparent;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid var(--surface0);
        }
        
        .sidebar-logo {
            width: 100%;
            height: auto;
            max-height: 70px;
            object-fit: contain;
            display: block;
        }

        .sidebar-user {
            padding: 14px 20px;
            border-bottom: 1px solid var(--surface0);
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--mauve), var(--blue));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: var(--crust);
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: var(--text); }
        .user-role { font-size: 11px; color: var(--subtext); margin-top: 2px; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-title {
            font-size: 10px; font-weight: 700; color: var(--surface2);
            letter-spacing: 1.2px; text-transform: uppercase;
            padding: 0 8px; margin-bottom: 8px; margin-top: 16px;
        }
        .nav-section-title:first-child { margin-top: 0; }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            text-decoration: none; color: var(--subtext);
            font-size: 13px; font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--surface0); color: var(--text); }
        .nav-item.active { background: var(--surface0); color: var(--mauve); font-weight: 600; }
        .nav-item.active .nav-icon { color: var(--mauve); }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid var(--surface0);
        }
        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--red); font-size: 13px; font-weight: 500;
            text-decoration: none; width: 100%;
            background: transparent; border: none; cursor: pointer;
            transition: background .15s;
        }
        .logout-btn:hover { background: rgba(243,139,168,.1); }

        /* ── MAIN CONTENT ── */
        .main-content { margin-left: 240px; flex: 1; min-height: 100vh; display: flex; flex-direction: column; }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--mantle);
            border-bottom: 1px solid var(--surface0);
            padding: 0 28px; height: 60px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 40;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .topbar-title { font-size: 16px; font-weight: 700; color: var(--text); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--surface0);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 16px; color: var(--subtext);
            text-decoration: none; transition: background .15s;
        }
        .topbar-icon:hover { background: var(--surface1); color: var(--text); }

        /* ── PAGE CONTENT ── */
        .page-content { padding: 28px; flex: 1; display: flex; flex-direction: column; }

        /* ── CHAT CONTAINER ── */
        .chat-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
            height: calc(100vh - 120px);
            background: var(--mantle);
            border: 1px solid var(--surface0);
            border-radius: 16px;
            overflow: hidden;
        }

        /* ── CHAT HEADER ── */
        .chat-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--surface0);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .chat-header-avatar {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(203, 166, 247, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--mauve);
            border: 1px solid rgba(203, 166, 247, 0.25);
        }
        .chat-header-info h2 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
        }
        .chat-status {
            font-size: 11px;
            color: var(--green);
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
        }
        .chat-status::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: var(--green);
            border-radius: 50%;
        }

        /* ── CHAT BODY / SCROLL AREA ── */
        .chat-messages {
            flex: 1;
            padding: 24px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ── MESSAGE BUBBLES ── */
        .message-block {
            display: flex;
            gap: 12px;
            max-width: 85%;
        }
        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--surface0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .message-content {
            background: var(--surface0);
            color: var(--text);
            padding: 14px 18px;
            border-radius: 16px;
            border-top-left-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
        }
        .message-content p {
            margin-bottom: 8px;
        }
        .message-content p:last-child {
            margin-bottom: 0;
        }

        /* ── FEATURE LIST ── */
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 12px 0 0 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--subtext);
        }
        .feature-icon {
            font-size: 14px;
            width: 20px;
            text-align: center;
        }

        /* ── SUGGESTIONS BAR ── */
        .chat-suggestions {
            padding: 0 24px 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .suggestion-pill {
            background: var(--crust);
            border: 1px solid var(--surface0);
            color: var(--subtext);
            padding: 8px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            outline: none;
        }
        .suggestion-pill:hover {
            background: var(--surface0);
            color: var(--mauve);
            border-color: var(--mauve);
        }

        /* ── INPUT FOOTER AREA ── */
        .chat-footer {
            padding: 16px 24px 24px;
            border-top: 1px solid var(--surface0);
            background: var(--crust);
        }
        .input-group {
            display: flex;
            background: var(--surface0);
            border: 1px solid var(--surface1);
            border-radius: 12px;
            padding: 6px 6px 6px 16px;
            align-items: center;
            transition: border-color 0.15s;
        }
        .input-group:focus-within {
            border-color: var(--mauve);
        }
        .input-group input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text);
            font-size: 13px;
            padding-right: 12px;
        }
        .input-group input::placeholder {
            color: var(--surface2);
        }
        
        /* ── SEND BUTTON ── */
        .send-btn {
            background: var(--mauve);
            color: var(--crust);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.15s;
        }
        .send-btn:hover {
            opacity: 0.9;
        }

        /* ── DISCLAIMER NOTE ── */
        .chat-disclaimer {
            font-size: 11px;
            color: var(--subtext);
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding-left: 4px;
        }
        .disclaimer-icon {
            color: var(--yellow);
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--mantle); }
        ::-webkit-scrollbar-thumb { background: var(--surface1); border-radius: 3px; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <img class="sidebar-logo" src="/images/logo.png" alt="IconMed Supplies Logo">
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role ?? 'user') }}</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="dashboard" /></span> Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="stethoscope" /></span> Products
            </a>
            <a href="{{ route('cart.index') }}" class="nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="cart" /></span> Cart
            </a>
            <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="box" /></span> Orders
            </a>

            <div class="nav-section-title">Tools</div>
            <a href="{{ route('bot.index') }}" class="nav-item {{ request()->routeIs('bot.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="bot" /></span> MediBot AI
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="user" /></span> Profile
            </a>

            @if(auth()->user() && auth()->user()->role === 'admin')
            <div class="nav-section-title">Admin</div>
            <a href="{{ route('products.create') }}" class="nav-item {{ request()->routeIs('products.create') ? 'active' : '' }}">
                <span class="nav-icon"><x-icon name="plus" /></span> Add Product
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <x-icon name="logout" /> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <div class="topbar-title">MediBot — AI Medical Supplies Assistant</div>
            </div>
            <div class="topbar-right">
                <a href="{{ route('cart.index') }}" class="topbar-icon"><x-icon name="cart" /></a>
                <a href="{{ route('bot.index') }}" class="topbar-icon"><x-icon name="bot" /></a>
                <a href="{{ route('profile.edit') }}" class="topbar-icon"><x-icon name="user" /></a>
            </div>
        </div>

        <main class="page-content">
            <div class="chat-wrapper">
                <div class="chat-header">
                    <div class="chat-header-avatar"><x-icon name="bot" size="22" /></div>
                    <div class="chat-header-info">
                        <h2>MediBot</h2>
                        <div class="chat-status">Online</div>
                    </div>
                </div>

                <div class="chat-messages">
                    <div class="message-block">
                        <div class="message-avatar"><x-icon name="bot" size="18" /></div>
                        <div class="message-content">
                            <p><strong>Hello IconMed Admin! I'm MediBot</strong>, your AI assistant for IconMed Supplies. I can help you with:</p>
                            
                            <ul class="feature-list">
                                <li class="feature-item">
                                    <span class="feature-icon"><x-icon name="stethoscope" size="15" /></span> Product information & recommendations
                                </li>
                                <li class="feature-item">
                                    <span class="feature-icon"><x-icon name="wrench" size="15" /></span> Equipment installation & usage guides
                                </li>
                                <li class="feature-item">
                                    <span class="feature-icon"><x-icon name="box" size="15" /></span> Order & delivery questions
                                </li>
                                <li class="feature-item">
                                    <span class="feature-icon"><x-icon name="sparkles" size="15" /></span> Choosing the right medical supplies
                                </li>
                                <li class="feature-item">
                                    <span class="feature-icon"><x-icon name="photo" size="15" /></span> Generate images of medical equipment
                                </li>
                            </ul>
                            
                            <p style="margin-top: 12px; font-weight: 600;">How can I help you today?</p>
                        </div>
                    </div>
                </div>

                <div class="chat-suggestions">
                    <button class="suggestion-pill" onclick="fillInput('How do I use a pulse oximeter?')">How do I use a pulse oximeter?</button>
                    <button class="suggestion-pill" onclick="fillInput('What PPE do I need for surgery?')">What PPE do I need for surgery?</button>
                    <button class="suggestion-pill" onclick="fillInput('Generate image of surgical gloves')"><x-icon name="photo" size="14" /> Generate image of surgical gloves</button>
                    <button class="suggestion-pill" onclick="fillInput('Show image of pulse oximeter')"><x-icon name="photo" size="14" /> Show image of pulse oximeter</button>
                </div>

                <div class="chat-footer">
                    <form action="{{ route('bot.send') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="message" id="chat-input" placeholder="Ask about medical supplies..." required autocomplete="off">
                            <button type="submit" class="send-btn">
                                Send <x-icon name="send" size="15" />
                            </button>
                        </div>
                    </form>
                    <div class="chat-disclaimer">
                        <span class="disclaimer-icon"><x-icon name="warning" size="14" /></span> MediBot provides general guidance only. Always consult a qualified medical professional for clinical decisions.
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

@stack('scripts')

<script>
    let chatHistory = [];

    function fillInput(text) {
        const input = document.getElementById('chat-input');
        input.value = text;
        input.focus();
    }

    document.querySelector('.chat-footer form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const input = document.getElementById('chat-input');
        const userMessage = input.value.trim();
        if (!userMessage) return;

        const chatMessages = document.querySelector('.chat-messages');
        input.value = '';

        // Append User Message Bubble
        const userBubble = `
            <div class="message-block" style="align-self: flex-end; flex-direction: row-reverse;">
                <div class="message-avatar" style="background: var(--mauve); color: var(--crust);"><x-icon name="user" size="18" /></div>
                <div class="message-content" style="background: var(--surface1); border-top-left-radius: 16px; border-top-right-radius: 4px;">
                    <p>${escapeHTML(userMessage)}</p>
                </div>
            </div>
        `;
        chatMessages.insertAdjacentHTML('beforeend', userBubble);
        scrollToBottom();

        // Show typing indicator
        const typingId = 'typing-' + Date.now();
        const typingBubble = `
            <div class="message-block" id="${typingId}">
                <div class="message-avatar"><x-icon name="bot" size="18" /></div>
                <div class="message-content">
                    <p><em>MediBot is thinking...</em></p>
                </div>
            </div>
        `;
        chatMessages.insertAdjacentHTML('beforeend', typingBubble);
        scrollToBottom();

        try {
            const response = await fetch("{{ route('bot.send') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    message: userMessage,
                    history: chatHistory
                })
            });

            const data = await response.json();
            document.getElementById(typingId)?.remove();

            if (response.ok) {
                let botReply = data.reply;
                
                if (data.is_image && data.image) {
                    botReply += `<br>${data.image}`;
                }

                const formattedReply = botReply.replace(/\n/g, '<br>');

                const botBubble = `
                    <div class="message-block">
                        <div class="message-avatar"><x-icon name="bot" size="18" /></div>
                        <div class="message-content">
                            <p>${formattedReply}</p>
                        </div>
                    </div>
                `;
                chatMessages.insertAdjacentHTML('beforeend', botBubble);
                
                chatHistory.push({ role: 'user', content: userMessage });
                chatHistory.push({ role: 'assistant', content: data.reply });
            } else {
                throw new Error("Failed response");
            }
        } catch (error) {
            document.getElementById(typingId)?.remove();
            chatMessages.insertAdjacentHTML('beforeend', `
                <div class="message-block">
                    <div class="message-avatar"><x-icon name="warning" size="18" /></div>
                    <div class="message-content" style="border: 1px solid var(--red); color: var(--red);">
                        <p>Something went wrong. Please verify your NVIDIA API key configuration.</p>
                    </div>
                </div>
            `);
        }

        scrollToBottom();
    });

    function scrollToBottom() {
        const chatMessages = document.querySelector('.chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function escapeHTML(str) {
        return str.replace(/[&<>'"]/g, 
            tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
        );
    }
</script>
</body>
</html>