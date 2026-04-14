<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Chat Reverb</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-initial" content="{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}">
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-100 h-screen flex flex-col">

{{-- Navbar --}}
<nav class="bg-white shadow px-6 py-3 flex justify-between items-center">
    <div class="flex items-center gap-2 font-bold text-blue-600 text-lg">
        💬 Chat Reverb
    </div>
    <div class="flex items-center gap-4">
        <span class="text-gray-600">Bonjour, <strong>{{ auth()->user()->name }}</strong></span>
        <form method="POST" action="/logout">
            @csrf
            <button class="text-red-500 hover:underline">Déconnexion</button>
        </form>
    </div>
</nav>

<div class="flex flex-1 overflow-hidden">

    {{-- Sidebar users --}}
    <div class="w-64 bg-white border-r overflow-y-auto">
        <div class="p-4 font-semibold text-gray-500 border-b">Utilisateurs</div>
        @foreach ($users as $user)
            <a href="/chat/{{ $user->id }}"
               class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 
                      {{ isset($receiver) && $receiver->id == $user->id ? 'bg-blue-100' : '' }}">
                <div class="w-9 h-9 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <span class="text-gray-700">{{ $user->name }}</span>
            </a>
        @endforeach
    </div>

    {{-- Zone chat --}}
    <div class="flex-1 flex flex-col">

        @if(isset($receiver))
            {{-- Header --}}
            <div class="bg-white border-b px-6 py-3 font-semibold text-gray-700">
                Chat avec {{ $receiver->name }}
            </div>

            {{-- Messages --}}
            <div id="messages" class="flex-1 overflow-y-auto p-6 flex flex-col gap-3">
                @foreach ($messages as $msg)
                    @if($msg->sender_id == auth()->id())
                        <div class="flex justify-end items-end gap-2">
                            <div class="bg-blue-500 text-white px-4 py-2 rounded-2xl rounded-tr-sm max-w-xs shadow">
                                <p>{{ $msg->content }}</p>
                                <p class="text-xs text-blue-200 mt-1 text-right">{{ $msg->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-semibold text-white"
                                 style="background: hsl({{ ($msg->sender_id * 53) % 360 }}deg,65%,55%)">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start items-end gap-2">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-semibold text-white"
                                 style="background: hsl({{ ($msg->sender_id * 53) % 360 }}deg,65%,55%)">
                                {{ strtoupper(substr($msg->sender->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="bg-white text-gray-700 px-4 py-2 rounded-2xl rounded-tl-sm max-w-xs shadow">
                                <p>{{ $msg->content }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $msg->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Input --}}
            <div class="bg-white border-t px-4 py-3 flex gap-2">
                <input type="text" id="message" placeholder="Écris ton message..."
                    class="flex-1 border border-gray-300 rounded-full px-4 py-2 focus:outline-none focus:border-blue-400">
                <button onclick="sendMessage()"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-full">
                    Envoyer
                </button>
            </div>

            <script>
                window.userId = {{ auth()->id() }};
                window.receiverId = {{ $receiver->id }};

                function sendMessage() {
                    const content = document.getElementById('message').value;
                    if (!content.trim()) return;

                    fetch('/send', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            content: content,
                            receiver_id: window.receiverId
                        })
                    });

                    // Afficher le message immédiatement côté sender avec l'avatar
                    let div = document.getElementById('messages');
                    const myInitial = document.querySelector('meta[name="user-initial"]').content;
                    div.innerHTML += `
                        <div class="flex justify-end items-end gap-2">
                            <div class="bg-blue-500 text-white px-4 py-2 rounded-2xl rounded-tr-sm max-w-xs shadow">
                                <p>${content}</p>
                                <p class="text-xs text-blue-200 mt-1 text-right">à l'instant</p>
                            </div>
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-semibold text-white" style="background: hsl(${window.userId * 53 % 360}deg,65%,55%)">
                                ${myInitial}
                            </div>
                        </div>`;
                    div.scrollTop = div.scrollHeight;
                    document.getElementById('message').value = '';
                }

                // Enter key
                document.getElementById('message').addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') sendMessage();
                });
            </script>

        @else
            <div class="flex-1 flex items-center justify-center text-gray-400 text-lg">
                👈 Sélectionne un utilisateur pour commencer
            </div>
        @endif

    </div>
</div>
</body>
</html>
