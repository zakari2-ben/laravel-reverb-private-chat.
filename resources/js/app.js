import './bootstrap';

import Alpine from 'alpinejs';

// Nothing to mount with Alpine yet, but keeping import so existing scaffolding stays intact.

if (window.userId && window.receiverId) {
    const ids = [window.userId, window.receiverId].sort((a, b) => a - b);
    const channelName = `chat.${ids[0]}.${ids[1]}`;

    window.Echo.private(channelName).listen('PrivateMessageSent', (e) => {
        // Ajouter le message entrant (côté autre user) avec avatar
        if (e.senderId !== window.userId) {
            const div = document.getElementById('messages');
            const initial = (e.senderName || 'U').charAt(0).toUpperCase();
            const hue = (e.senderId * 53) % 360;
            div.innerHTML += `
                <div class="flex justify-start items-end gap-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center font-semibold text-white" style="background: hsl(${hue}deg,65%,55%)">
                        ${initial}
                    </div>
                    <div class="bg-white text-gray-700 px-4 py-2 rounded-2xl rounded-tl-sm max-w-xs shadow">
                        <p>${e.message}</p>
                        <p class="text-xs text-gray-400 mt-1">à l'instant</p>
                    </div>
                </div>`;
            div.scrollTop = div.scrollHeight;
        }
    });
}
