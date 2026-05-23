<header>
    <div class="flex w-full ">
        <div class="w-full mx-auto bg-blue-500">
            <nav class="relative">
                <div
                    class="flex items-center justify-end mx-auto p-2 md:p-2.5 fixed w-full bg-white border-b border-blue-400/30 z-40 gap-2 sm:gap-2">
                    <div>
                        <div class=" flex gap-4 justify-center items-center">

                            <div class="relative inline-block">
                                <!-- Notification Bell -->
                                <button id="notifTrigger" onclick="toggleNotifPanel()" class="flex cursor-pointer items-center focus:outline-none">
                                    <div class="relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7 fill-blue-500">
                                            <path d="M20 17H22V19H2V17H4V10C4 5.58172 7.58172 2 12 2C16.4183 2 20 5.58172 20 10V17ZM18 17V10C18 6.68629 15.3137 4 12 4C8.68629 4 6 6.68629 6 10V17H18ZM9 21H15V23H9V21Z"/>
                                        </svg>
                                        <span id="notif-badge" class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full min-w-[16px] h-4 flex items-center justify-center px-0.5">0</span>
                                    </div>
                                </button>

                                <!-- Notification Popup -->
                                <div id="notifPanel" class="hidden absolute top-10 right-0 w-80 bg-white shadow-xl rounded-lg border border-gray-200 z-50">
                                    <div class="px-4 py-3 border-b border-gray-100 bg-blue-500 rounded-t-lg flex justify-between items-center">
                                        <h4 class="font-bold text-white text-sm">Notifications</h4>
                                        <button onclick="markAllNotifRead()" class="text-xs text-white/80 hover:text-white font-medium">Mark all as read</button>
                                    </div>
                                    <ul id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                                        <li class="px-4 py-4 text-center text-xs text-gray-400" id="notif-empty">Loading...</li>
                                    </ul>
                                </div>
                            </div>

                            <style>
                                @keyframes bellShake {
                                    0%,100%{transform:rotate(0)}
                                    20%{transform:rotate(-20deg)}
                                    40%{transform:rotate(20deg)}
                                    60%{transform:rotate(-15deg)}
                                    80%{transform:rotate(15deg)}
                                }
                                .bell-shake { animation: bellShake 0.6s ease; }
                            </style>
                            <script>
                                let notifLoaded    = false;
                                let prevUnreadCount = 0;
                                let audioCtx       = null;
                                let notifBuffer    = null;

                                /* ── Audio Setup ──────────────────────────────────────────
                                   Web Audio API: once the AudioContext is created inside a
                                   user-gesture, it stays unlocked and can play from timers.
                                ───────────────────────────────────────────────────────── */
                                async function initAudio() {
                                    if (audioCtx) return;
                                    try {
                                        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                                        const res  = await fetch('/dashboard/assets/sound/notification.mp3');
                                        const buf  = await res.arrayBuffer();
                                        notifBuffer = await audioCtx.decodeAudioData(buf);
                                    } catch(e) { audioCtx = null; }
                                }

                                ['click','keydown','touchstart'].forEach(t =>
                                    document.addEventListener(t, initAudio, { once: true })
                                );

                                function playNotifSound() {
                                    if (!audioCtx || !notifBuffer) return;
                                    if (audioCtx.state === 'suspended') audioCtx.resume();
                                    const src  = audioCtx.createBufferSource();
                                    src.buffer = notifBuffer;
                                    const gain = audioCtx.createGain();
                                    gain.gain.value = 0.8;
                                    src.connect(gain);
                                    gain.connect(audioCtx.destination);
                                    src.start(0);
                                }

                                function shakeBell() {
                                    const bell = document.getElementById('notifTrigger');
                                    bell.classList.remove('bell-shake');
                                    void bell.offsetWidth;
                                    bell.classList.add('bell-shake');
                                    setTimeout(() => bell.classList.remove('bell-shake'), 700);
                                }

                                /* ── Panel toggle ──────────────────────────────────────── */
                                function toggleNotifPanel() {
                                    const panel = document.getElementById('notifPanel');
                                    panel.classList.toggle('hidden');
                                    if (!panel.classList.contains('hidden') && !notifLoaded) {
                                        loadNotifications();
                                    }
                                }

                                document.addEventListener('click', function(e) {
                                    const trigger = document.getElementById('notifTrigger');
                                    const panel   = document.getElementById('notifPanel');
                                    if (panel && !panel.classList.contains('hidden') &&
                                        !trigger.contains(e.target) && !panel.contains(e.target)) {
                                        panel.classList.add('hidden');
                                    }
                                });

                                /* ── Load & render ─────────────────────────────────────── */
                                function loadNotifications() {
                                    fetch('/notifications', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                                        .then(r => r.json())
                                        .then(data => { notifLoaded = true; renderNotifications(data.notifications, data.unread); });
                                }

                                function renderNotifications(items, unread) {
                                    const badge = document.getElementById('notif-badge');
                                    const list  = document.getElementById('notif-list');
                                    if (unread > 0) {
                                        badge.textContent = unread > 99 ? '99+' : unread;
                                        badge.classList.remove('hidden');
                                    } else {
                                        badge.classList.add('hidden');
                                    }
                                    if (!items || items.length === 0) {
                                        list.innerHTML = '<li class="px-4 py-6 text-center text-xs text-gray-400">No notifications yet</li>';
                                        return;
                                    }
                                    const icon = { feed:'📢', task:'✅', default:'🔔' };
                                    list.innerHTML = items.map(n => `
                                        <li onclick="handleNotifClick(${n.id},'${n.url}')"
                                            class="flex gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer transition-colors ${n.is_read?'':'bg-blue-50/60'}">
                                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-sm">
                                                ${icon[n.type]||icon.default}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-xs font-semibold text-gray-800 truncate">${n.title}</p>
                                                <p class="text-xs text-gray-500 mt-0.5 truncate">${n.message||''}</p>
                                                <p class="text-[10px] text-gray-400 mt-1">${n.created_at}</p>
                                            </div>
                                            ${!n.is_read?'<div class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-1.5"></div>':''}
                                        </li>`).join('');
                                }

                                function handleNotifClick(id, url) {
                                    fetch(`/notifications/${id}/read`, {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                                    }).then(() => { notifLoaded = false; if (url && url !== 'null') window.location.href = url; else loadNotifications(); });
                                }

                                function markAllNotifRead() {
                                    fetch('/notifications/read-all', {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                                    }).then(() => { notifLoaded = false; loadNotifications(); });
                                }

                                /* ── Polling every 10 seconds ──────────────────────────── */
                                function pollNotifications() {
                                    fetch('/notifications', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                                        .then(r => r.json())
                                        .then(data => {
                                            const badge = document.getElementById('notif-badge');
                                            if (data.unread > 0) {
                                                badge.textContent = data.unread > 99 ? '99+' : data.unread;
                                                badge.classList.remove('hidden');
                                            } else {
                                                badge.classList.add('hidden');
                                            }
                                            if (data.unread > prevUnreadCount) {
                                                playNotifSound();
                                                shakeBell();
                                            }
                                            prevUnreadCount = data.unread;
                                            if (notifLoaded) renderNotifications(data.notifications, data.unread);
                                        });
                                }

                                /* ── Init on page load ─────────────────────────────────── */
                                document.addEventListener('DOMContentLoaded', function() {
                                    fetch('/notifications', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                                        .then(r => r.json())
                                        .then(data => {
                                            prevUnreadCount = data.unread;
                                            const badge = document.getElementById('notif-badge');
                                            if (data.unread > 0) {
                                                badge.textContent = data.unread > 99 ? '99+' : data.unread;
                                                badge.classList.remove('hidden');
                                            }
                                        });
                                    setInterval(pollNotifications, 10000);
                                });
                            </script>

                            {{-- <div class="h-7 w-7 relative group">

                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="rgba(37,211,102,1)">
                                        <path
                                            d="M7.25361 18.4944L7.97834 18.917C9.18909 19.623 10.5651 20 12.001 20C16.4193 20 20.001 16.4183 20.001 12C20.001 7.58172 16.4193 4 12.001 4C7.5827 4 4.00098 7.58172 4.00098 12C4.00098 13.4363 4.37821 14.8128 5.08466 16.0238L5.50704 16.7478L4.85355 19.1494L7.25361 18.4944ZM2.00516 22L3.35712 17.0315C2.49494 15.5536 2.00098 13.8345 2.00098 12C2.00098 6.47715 6.47813 2 12.001 2C17.5238 2 22.001 6.47715 22.001 12C22.001 17.5228 17.5238 22 12.001 22C10.1671 22 8.44851 21.5064 6.97086 20.6447L2.00516 22ZM8.39232 7.30833C8.5262 7.29892 8.66053 7.29748 8.79459 7.30402C8.84875 7.30758 8.90265 7.31384 8.95659 7.32007C9.11585 7.33846 9.29098 7.43545 9.34986 7.56894C9.64818 8.24536 9.93764 8.92565 10.2182 9.60963C10.2801 9.76062 10.2428 9.95633 10.125 10.1457C10.0652 10.2428 9.97128 10.379 9.86248 10.5183C9.74939 10.663 9.50599 10.9291 9.50599 10.9291C9.50599 10.9291 9.40738 11.0473 9.44455 11.1944C9.45903 11.25 9.50521 11.331 9.54708 11.3991C9.57027 11.4368 9.5918 11.4705 9.60577 11.4938C9.86169 11.9211 10.2057 12.3543 10.6259 12.7616C10.7463 12.8783 10.8631 12.9974 10.9887 13.108C11.457 13.5209 11.9868 13.8583 12.559 14.1082L12.5641 14.1105C12.6486 14.1469 12.692 14.1668 12.8157 14.2193C12.8781 14.2457 12.9419 14.2685 13.0074 14.2858C13.0311 14.292 13.0554 14.2955 13.0798 14.2972C13.2415 14.3069 13.335 14.2032 13.3749 14.1555C14.0984 13.279 14.1646 13.2218 14.1696 13.2222V13.2238C14.2647 13.1236 14.4142 13.0888 14.5476 13.097C14.6085 13.1007 14.6691 13.1124 14.7245 13.1377C15.2563 13.3803 16.1258 13.7587 16.1258 13.7587L16.7073 14.0201C16.8047 14.0671 16.8936 14.1778 16.8979 14.2854C16.9005 14.3523 16.9077 14.4603 16.8838 14.6579C16.8525 14.9166 16.7738 15.2281 16.6956 15.3913C16.6406 15.5058 16.5694 15.6074 16.4866 15.6934C16.3743 15.81 16.2909 15.8808 16.1559 15.9814C16.0737 16.0426 16.0311 16.0714 16.0311 16.0714C15.8922 16.159 15.8139 16.2028 15.6484 16.2909C15.391 16.428 15.1066 16.5068 14.8153 16.5218C14.6296 16.5313 14.4444 16.5447 14.2589 16.5347C14.2507 16.5342 13.6907 16.4482 13.6907 16.4482C12.2688 16.0742 10.9538 15.3736 9.85034 14.402C9.62473 14.2034 9.4155 13.9885 9.20194 13.7759C8.31288 12.8908 7.63982 11.9364 7.23169 11.0336C7.03043 10.5884 6.90299 10.1116 6.90098 9.62098C6.89729 9.01405 7.09599 8.4232 7.46569 7.94186C7.53857 7.84697 7.60774 7.74855 7.72709 7.63586C7.85348 7.51651 7.93392 7.45244 8.02057 7.40811C8.13607 7.34902 8.26293 7.31742 8.39232 7.30833Z">
                                        </path>
                                    </svg>
                                    
                                    <div
                                        class="absolute left-full top-1/2 transform -translate-y-1/2 ml-2  flex-col items-start hidden group-hover:flex">
                                        <span
                                            class="relative rounded-md z-10 p-2 text-xs leading-none text-white whitespace-no-wrap bg-green-500 shadow-lg w-20 -mt-6">
                                            <p>Connect on Whatsapp</p>
                                        </span>
                                        <div class="w-3 h-3 -ml-1 -mt-6 rotate-45 bg-green-500"></div>
                                    </div>
                                </a>
                            </div> --}}


                            <a href="#">
                            <div id="taskTrigger" class="flex cursor-pointer items-center">
                                
                                <div class="relative flex size-3 z-1">
                                    <span
                                        class="absolute inline-flex h-full w-full rounded-full bg-[#25d366] opacity-75 left-6 -top-3 p-2"></span>
                                    <span
                                        class="relative inline-flex size-3 rounded-full text-white text-[10px] font-semibold left-7 -top-3">10</span>
                                </div>
                                <div class="w-7 h-7 relative ">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="rgba(37,211,102,1)">
                                    <path
                                        d="M7.25361 18.4944L7.97834 18.917C9.18909 19.623 10.5651 20 12.001 20C16.4193 20 20.001 16.4183 20.001 12C20.001 7.58172 16.4193 4 12.001 4C7.5827 4 4.00098 7.58172 4.00098 12C4.00098 13.4363 4.37821 14.8128 5.08466 16.0238L5.50704 16.7478L4.85355 19.1494L7.25361 18.4944ZM2.00516 22L3.35712 17.0315C2.49494 15.5536 2.00098 13.8345 2.00098 12C2.00098 6.47715 6.47813 2 12.001 2C17.5238 2 22.001 6.47715 22.001 12C22.001 17.5228 17.5238 22 12.001 22C10.1671 22 8.44851 21.5064 6.97086 20.6447L2.00516 22ZM8.39232 7.30833C8.5262 7.29892 8.66053 7.29748 8.79459 7.30402C8.84875 7.30758 8.90265 7.31384 8.95659 7.32007C9.11585 7.33846 9.29098 7.43545 9.34986 7.56894C9.64818 8.24536 9.93764 8.92565 10.2182 9.60963C10.2801 9.76062 10.2428 9.95633 10.125 10.1457C10.0652 10.2428 9.97128 10.379 9.86248 10.5183C9.74939 10.663 9.50599 10.9291 9.50599 10.9291C9.50599 10.9291 9.40738 11.0473 9.44455 11.1944C9.45903 11.25 9.50521 11.331 9.54708 11.3991C9.57027 11.4368 9.5918 11.4705 9.60577 11.4938C9.86169 11.9211 10.2057 12.3543 10.6259 12.7616C10.7463 12.8783 10.8631 12.9974 10.9887 13.108C11.457 13.5209 11.9868 13.8583 12.559 14.1082L12.5641 14.1105C12.6486 14.1469 12.692 14.1668 12.8157 14.2193C12.8781 14.2457 12.9419 14.2685 13.0074 14.2858C13.0311 14.292 13.0554 14.2955 13.0798 14.2972C13.2415 14.3069 13.335 14.2032 13.3749 14.1555C14.0984 13.279 14.1646 13.2218 14.1696 13.2222V13.2238C14.2647 13.1236 14.4142 13.0888 14.5476 13.097C14.6085 13.1007 14.6691 13.1124 14.7245 13.1377C15.2563 13.3803 16.1258 13.7587 16.1258 13.7587L16.7073 14.0201C16.8047 14.0671 16.8936 14.1778 16.8979 14.2854C16.9005 14.3523 16.9077 14.4603 16.8838 14.6579C16.8525 14.9166 16.7738 15.2281 16.6956 15.3913C16.6406 15.5058 16.5694 15.6074 16.4866 15.6934C16.3743 15.81 16.2909 15.8808 16.1559 15.9814C16.0737 16.0426 16.0311 16.0714 16.0311 16.0714C15.8922 16.159 15.8139 16.2028 15.6484 16.2909C15.391 16.428 15.1066 16.5068 14.8153 16.5218C14.6296 16.5313 14.4444 16.5447 14.2589 16.5347C14.2507 16.5342 13.6907 16.4482 13.6907 16.4482C12.2688 16.0742 10.9538 15.3736 9.85034 14.402C9.62473 14.2034 9.4155 13.9885 9.20194 13.7759C8.31288 12.8908 7.63982 11.9364 7.23169 11.0336C7.03043 10.5884 6.90299 10.1116 6.90098 9.62098C6.89729 9.01405 7.09599 8.4232 7.46569 7.94186C7.53857 7.84697 7.60774 7.74855 7.72709 7.63586C7.85348 7.51651 7.93392 7.45244 8.02057 7.40811C8.13607 7.34902 8.26293 7.31742 8.39232 7.30833Z">
                                    </path>
                                </svg>
                                </div>
                            </div>
                            </a>


                            @if (auth()->user()->role_id == 3) 

                            <div class="flex -space-x-3 rtl:space-x-reverse" id="avatarGroup">

                                <img class="w-8 h-8 border-1 border-blue-500/50 rounded-full bg-[#f9f9f9] "
                                    src="{{ asset('storage/employees/1744196251_20-0886395618hrishika.jpeg') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full bg-[#f9f9f9] "
                                    src="{{ asset('storage/employees/1744197365_jpeg') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full bg-[#f9f9f9] "
                                    src="{{ asset('storage/employees/1744198396_jpeg') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full bg-[#f9f9f9] "
                                    src="{{ asset('storage/employees/1744198154_jpg') }}" alt="">
                                
                                <svg class="w-8 h-8 border-1 border-white color-[red] rounded-full fill-orange-500 bg-[#f9f9f9] " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z"/></svg>
                        
                            </div>

                            @endif

                            <!-- invite model -->

                            
                            <!-- Modal (Hidden Initially) -->
                            <div id="inviteModal"
                                class="fixed inset-0 bg-gray-900/50 items-center justify-center hidden z-50">
                                <div class="bg-white w-full max-w-lg p-4 rounded-lg shadow-lg transform transition-all scale-95 opacity-0 fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
                                    id="inviteForm">
                                    <button id="closeModal"
                                    class="absolute top-1 right-2 text-gray-600 hover:text-gray-800 text-3xl font-bold leading-none focus:outline-none">&times;</button>
                                    <div class="py-3 px-2 ">
                                        <div
                                            class="bg-white w-full m-0 p-2 border border-gray-400/20 font-semibold text-lg text-gray-800">
                                            Invite Employee
                                        </div>
                                        <form
                                            class="space-y-3 border border-gray-200/50 bg-white p-3 rounded-sm shadow-[5px]"
                                            action="#">
                                            <div class="grid md:grid-cols-2 gap-3">
                                                <div>
                                                    <label for="Email Id"
                                                        class="block mb-2 text-sm font-medium text-gray-900 ">
                                                        Your Email</label>
                                                    <input type="text" name="Email" id="Email"
                                                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                        placeholder="Email Id" required="">
                                                </div>
                                                <div>
                                                    <label for="countries"
                                                        class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                                        Role</label>
                                                    <select id="countries"
                                                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                                        <option>United States</option>
                                                        <option>Canada</option>
                                                        <option>France</option>
                                                        <option>Germany</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="grid md:grid-cols-2 gap-3">
                                                <div>
                                                    <label for="countries"
                                                        class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                                        Department</label>
                                                    <select id="countries"
                                                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                                        <option>United States</option>
                                                        <option>Canada</option>
                                                        <option>France</option>
                                                        <option>Germany</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="countries"
                                                        class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                                        Role</label>
                                                    <select id="countries"
                                                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                                        <option>United States</option>
                                                        <option>Canada</option>
                                                        <option>France</option>
                                                        <option>Germany</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <button type="submit"
                                                class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center  mx-auto flex justify-center items-center">Send
                                                Invitation</button>

                                        </form>
                                    </div>
                                    <button id="closeModal"
                                        class="absolute top-1 right-1 text-gray-600 hover:text-gray-800 text-xl"></button>
                                </div>
                            </div>



                            
                            </section>
                        </div>
                    </div>
                    <!-- Icons & Profile Section -->
                    <div class="relative inline-block">
                        <div id="profileTrigger"
                            class="flex cursor-pointer items-center rounded-full  border-2 border-blue-600/60 bg-gray-200/10 h-10 sm:px-2 gap-2 sm:gap-3 ml-5">
                            <h6 class="text-blue-900 text-sm truncate max-w-[100px] sm:max-w-none">{{ auth()->user()->name }}
                            </h6>
                            @if (auth()->user()->profile_picture)
                            <img class="w-8 h-8 rounded-full" src="{{ asset('storage/employees/'.auth()->user()->profile_picture) }}" alt="user_pro">
                            @else
                            <img class="w-8 sm:w-8 rounded-full" src="{{ asset('dashboard/assets/img/profile/profile-11.png') }}" alt="user_pro">
                            @endif
                        </div>
                        <!-- Profile Popup -->
                        <div id="profilePopup"
                            class="hidden absolute top-13 -left-8 w-52 bg-white shadow-lg rounded-sm border border-gray-300 z-50">
                            <div class="p-2 flex items-center gap-3">
                                @if (auth()->user()->profile_picture)
                                <img class="w-8 h-8 rounded-full " src="{{ asset('storage/employees/'.auth()->user()->profile_picture) }}" alt="user_pro">
                                @else
                                <img class="w-8 sm:w-8 rounded-full" src="{{ asset('dashboard/assets/img/profile/profile-11.png') }}" alt="user_pro">
                                @endif


                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ auth()->user()->name }}</h4>
                                    <p class="text-sm text-gray-500 font-semibold"> {{ auth()->user()->designation->name ?? 'Owner' }}</p>
                                </div>
                            </div>
                            <ul class="border-t border-gray-200">
                                @if (auth()->user()->role_id != 1)
                                <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm font-semibold">
                                    <a href="{{ route('employee.details', auth()->user()->id) }}">
                                    <div class="flex gap-3">
                                        <div class="h-5 w-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="rgba(0,0,0,0.7294117647058823)">
                                                <path
                                                    d="M20 22H18V20C18 18.3431 16.6569 17 15 17H9C7.34315 17 6 18.3431 6 20V22H4V20C4 17.2386 6.23858 15 9 15H15C17.7614 15 20 17.2386 20 20V22ZM12 13C8.68629 13 6 10.3137 6 7C6 3.68629 8.68629 1 12 1C15.3137 1 18 3.68629 18 7C18 10.3137 15.3137 13 12 13ZM12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span>Profile</span>
                                    </div>
                                    </a>
                                </li>
                                @endif
                              
                                <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm font-semibold">
                                    <a href="{{ route('all.members') }}">
                                    <div class="flex gap-3">
                                       
                                        <div class="h-5 w-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="rgba(0,0,0,0.7294117647058823)">
                                                <path
                                                    d="M8.5 7C8.5 8.10457 7.60457 9 6.5 9C5.39543 9 4.5 8.10457 4.5 7C4.5 5.89543 5.39543 5 6.5 5C7.60457 5 8.5 5.89543 8.5 7ZM2.5 7C2.5 9.20914 4.29086 11 6.5 11C8.70914 11 10.5 9.20914 10.5 7C10.5 4.79086 8.70914 3 6.5 3C4.29086 3 2.5 4.79086 2.5 7ZM9 16.5C9 15.1193 7.88071 14 6.5 14C5.11929 14 4 15.1193 4 16.5V19H9V16.5ZM11 21H2V16.5C2 14.0147 4.01472 12 6.5 12C8.98528 12 11 14.0147 11 16.5V21ZM19.5 7C19.5 8.10457 18.6046 9 17.5 9C16.3954 9 15.5 8.10457 15.5 7C15.5 5.89543 16.3954 5 17.5 5C18.6046 5 19.5 5.89543 19.5 7ZM13.5 7C13.5 9.20914 15.2909 11 17.5 11C19.7091 11 21.5 9.20914 21.5 7C21.5 4.79086 19.7091 3 17.5 3C15.2909 3 13.5 4.79086 13.5 7ZM20 16.5C20 15.1193 18.8807 14 17.5 14C16.1193 14 15 15.1193 15 16.5V19H20V16.5ZM13 19V16.5C13 14.0147 15.0147 12 17.5 12C19.9853 12 22 14.0147 22 16.5V21H13V19Z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span>All Members</span>
                                       
                                    </div>
                                </a>
                                </li>
                                <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm font-semibold">
                                    <a href="{{ route('all.feeds') }}">
                                    <div class="flex gap-3">
                                 
                                        <div class="h-5 w-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="rgba(0,0,0,0.73)">
                                                <path
                                                    d="M18.0049 6.99979H21.0049C21.5572 6.99979 22.0049 7.4475 22.0049 7.99979V19.9998C22.0049 20.5521 21.5572 20.9998 21.0049 20.9998H3.00488C2.4526 20.9998 2.00488 20.5521 2.00488 19.9998V3.99979C2.00488 3.4475 2.4526 2.99979 3.00488 2.99979H18.0049V6.99979ZM4.00488 8.99979V18.9998H20.0049V8.99979H4.00488ZM4.00488 4.99979V6.99979H16.0049V4.99979H4.00488ZM15.0049 12.9998H18.0049V14.9998H15.0049V12.9998Z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span>Feeds</span>
                                   
                                  </div>
                                </a>

                                </li>
                                <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm font-semibold">
                                    <a href="{{ route('tasks') }}">
                                    <div class="flex gap-3">
                                      
                                        <div class="h-5 w-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="rgba(0,0,0,0.73)">
                                                <path
                                                    d="M19 4H5V20H19V4ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H19.9997C20.5519 2 20.9996 2.44772 20.9997 3L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11.2929 13.1213L15.5355 8.87868L16.9497 10.2929L11.2929 15.9497L7.40381 12.0607L8.81802 10.6464L11.2929 13.1213Z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span>Add New Task</span>
                                        
                                    </div>
                                </a>

                                </li>
                               
                                <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm font-semibold">

                                    <div class="flex gap-3">
                                        <div class="h-5 w-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="rgba(0,0,0,0.73)">
                                                <path
                                                    d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C15.2713 2 18.1757 3.57078 20.0002 5.99923L17.2909 5.99931C15.8807 4.75499 14.0285 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C14.029 20 15.8816 19.2446 17.2919 17.9998L20.0009 17.9998C18.1765 20.4288 15.2717 22 12 22ZM19 16V13H11V11H19V8L24 12L19 16Z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit">Logout</button>
                                            </form>
                                        </span>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <!-- Menu Icon (on the left) -->
                    <button id="toggleButton" class=" cursor-pointer sm:hidden text-blue-500 focus:outline-none">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </nav>
        </div>
    </div>
</header>



       
<script>

// //     // profile menu
  const profileTrigger = document.getElementById("profileTrigger");
  const profilePopup = document.getElementById("profilePopup");

  profileTrigger.addEventListener("click", function (event) {
      event.stopPropagation();
      profilePopup.classList.toggle("hidden");
  });

  document.addEventListener("click", function (event) {
      if (!profileTrigger.contains(event.target) && !profilePopup.contains(event.target)) {
          profilePopup.classList.add("hidden");
      }
  });

</script>

