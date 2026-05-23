@extends('dashboard.layouts.app')
@section('title','Chat Application')
@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
        .chat_meassage {
        bottom: 0px !important;
        }

        .file-preview-container {
            /* display: flex; */
            flex-wrap: wrap;
            gap: 10px;
            z-index: 9;
            position: absolute;
            bottom: 158px;
            left: 5px;
            right: 5px;
            background: #1bbfa68c;
            justify-content: center;
            padding: 5px 5px;
        }

        .file-preview-item {
            max-width: auto;
            border: 1px solid #ccc;
            background: white;
            padding: 10px;
            border-radius: 5px;
        
        }

        .preview-image {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .preview-video, .preview-audio {
            max-width: 100%;
            border-radius: 5px;
        }


        .image-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .image-thumbnail {
            cursor: pointer;
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .image-preview-modal img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
        }

        .image-preview-modal button {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: white;
            border: none;
            padding: 10px;
            font-size: 16px;
            cursor: pointer;
        }
         body {
           
            overflow-y: hidden;
          
        }

</style>

<div id="toast-container" class="fixed top-10 right-4 z-50 space-y-2"></div>
<div id="error-toast-container" class="fixed top-10 right-4 z-50 space-y-2"></div>

<main class="sm:ml-10 md:ml-10 lg:ml-20 xl:ml-20 mt-16 overflow-y-hidden ">
    <section>
        <div>

            <div class="flex ">
                <!-- chat tabs screen -->
                <div class="w-[30%] rounded-l-md relative " >
                    
                    <div class="pl-6 fixed pb-1 bg-white shadow shadow-gray-200 z-2 w-[27%]" >
                    <!-- chat header -->
                    <div class="flex justify-between w-full p-3 items-center bg-gradient-to-l from-blue-200 to-blue-600">
                        <div>
                            <h3 class="text-lg font-bold text-white ">Chats</h3>
                        </div>
                        <div>
                            <div class="flex gap-2 justify-center items-center">

                        <!-- Button to Open New Chat Popup -->
                        <span id="openCreateChatPopup" class="h-5 w-5 rounded-full bg-blue-500 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white">
                                <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                            </svg>
                        </span>

                        <!-- Create Chat Popup -->
                        <div id="createNewChatPopup" class="fixed inset-0 bg-gray-900/50 z-50 items-center justify-center hidden">
                            <div class="bg-white w-full max-w-lg p-4 rounded-lg shadow-lg transform transition-all scale-95 opacity-0 relative">
                                <div class="py-2">
                                    <div class="bg-white p-2 border border-gray-400/20 font-semibold text-lg text-gray-800">
                                        New Chat
                                    </div>

                                    <form id="createChatForm" class="space-y-3 border border-gray-200/50 bg-white p-3 rounded-sm shadow-lg">
                                        <!-- Group Name Input (Enabled when more than one participant is selected) -->
                                        @csrf
                                        <div>
                                            <label for="groupName" class="block text-sm font-medium text-gray-700">Group Name (optional)</label>
                                            <input type="text" id="groupName" name="group_name" class="border block h-11 w-full px-3 text-sm text-gray-700 bg-white rounded-md focus:outline-none focus:ring-0" placeholder="Enter group name" disabled>
                                        </div>

                                        <!-- Select Participants -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Select Participants</label>
                                            <div class="border border-gray-200 rounded-md p-2 max-h-40 overflow-y-auto">
                                                @foreach($user as $users_details)
                                                <label class="flex items-center space-x-2 py-1">
                                                    <input type="checkbox" name="participants[]" value="{{ $users_details->id }}" class="chat-user-checkbox">
                                                    <span>{{ $users_details->name }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="flex justify-between w-full gap-4">
                                            <button type="button" id="closeCreateChatPopup" class="w-full text-gray-600 border border-gray-400 hover:bg-gray-300 focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5">Cancel</button>
                                            <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none font-medium rounded-lg text-sm px-5 py-2.5">Start Chat</button>
                                        </div>
                                    </form>
                                </div>
                                <button id="closeCreateChatPopupBtn" class="absolute top-2 right-2 text-gray-600 hover:text-gray-800 text-xl"></button>
                            </div>
                        </div> 
                        
                        
                            </div>
                        </div>
                    </div>
                    <!-- search  -->
                    <div class="relative pl-2 pr-2 ">
                        {{-- <label for="search-navbar" class="sr-only">Search</label> --}}
                        <input type="text" id="search-navbar"
                            class="block h-11 w-full pl-10 text-sm text-blue-400 bg-white rounded-md focus:outline-none focus:ring-0 border border-blue-500 mt-3 placeholder-blue-600"
                            placeholder="Search For Contacts or Messages">

                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 fill-blue-500"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256">
                            <g fill="" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt"
                                stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0"
                                font-family="none" font-weight="none" font-size="none" text-anchor="none"
                                style="mix-blend-mode: normal">
                                <g transform="scale(8.53333,8.53333)">
                                    <path
                                        d="M13,3c-5.511,0 -10,4.489 -10,10c0,5.511 4.489,10 10,10c2.39651,0 4.59738,-0.85101 6.32227,-2.26367l5.9707,5.9707c0.25082,0.26124 0.62327,0.36648 0.97371,0.27512c0.35044,-0.09136 0.62411,-0.36503 0.71547,-0.71547c0.09136,-0.35044 -0.01388,-0.72289 -0.27512,-0.97371l-5.9707,-5.9707c1.41266,-1.72488 2.26367,-3.92576 2.26367,-6.32227c0,-5.511 -4.489,-10 -10,-10zM13,5c4.43012,0 8,3.56988 8,8c0,4.43012 -3.56988,8 -8,8c-4.43012,0 -8,-3.56988 -8,-8c0,-4.43012 3.56988,-8 8,-8z">
                                    </path>
                                </g>
                            </g>
                        </svg>
                    </div>
                </div>


                <div class="h-screen ">
                    <div class="pl-5 pr-2 overflow-y-scroll h-[100%] pb-[70px]">
                        <!-- recent Chats -->
                        <div class="mt-34">
                            <div class="flex justify-between items-center pl-1">
                                <h3 class="text-md font-bold text-blue-500">Favorites Chats </h3>
                               

                               <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="h-5 w-5 fill-blue-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12 3C11.175 3 10.5 3.675 10.5 4.5C10.5 5.325 11.175 6 12 6C12.825 6 13.5 5.325 13.5 4.5C13.5 3.675 12.825 3 12 3ZM12 18C11.175 18 10.5 18.675 10.5 19.5C10.5 20.325 11.175 21 12 21C12.825 21 13.5 20.325 13.5 19.5C13.5 18.675 12.825 18 12 18ZM12 10.5C11.175 10.5 10.5 11.175 10.5 12C10.5 12.825 11.175 13.5 12 13.5C12.825 13.5 13.5 12.825 13.5 12C13.5 11.175 12.825 10.5 12 10.5Z">
                                            </path>
                                        </svg>
                                    </button>

                                    <!-- Dropdown -->
                                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-40 bg-white shadow-lg rounded-md z-50">
                                        <button onclick="openFavoritesModal()" class="block px-4 py-2 text-sm hover:bg-blue-300 w-full text-left rounded-md">
                                            Manage Favorites
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="max-w-screen-xl mx-auto flex items-center justify-center overflow-hidden -z-1 ">
                                <!-- Slider Container -->
                                <div class="swiper w-[358px]">
                                    <!-- Slides Wrapper -->
                                    <div class="swiper-wrapper py-3 ">
                                    
                                    
                                    </div>
                                </div>
                            </div>

                        </div>


                        <!-- Favorite Modal -->
                            <div id="favoritesModal" class="fixed inset-0 bg-black/50 bg-opacity-50 z-50 flex items-center justify-center hidden">
                                <div class="bg-white rounded-lg p-6 max-w-lg w-full" x-data="{ selected: [] }">
                                    <h2 class="text-xl font-bold text-gray-800 mb-4">Manage Favorite Chats</h2>

                                    <div class="max-h-60 overflow-y-auto space-y-2" id="favoriteChatList">
                                        <!-- Loaded via JS -->
                                    </div>

                                    <div class="flex justify-end mt-4 space-x-2">
                                        <button onclick="document.getElementById('favoritesModal').classList.add('hidden')" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</button>
                                        <button onclick="deleteSelectedFavorites()" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete Selected</button>
                                    </div>
                                </div>
                            </div>


                        <!-- all chats -->
                        <div>
                            <div class="">
                                <div class="pb-3 flex justify-between items-center">
                                    <h3 class="text-md font-bold text-blue-500">All Chats</h3>
                                    <span class="h-5 w-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-blue-500" viewBox="0 0 24 24"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path
                                                d="M14 14V20L10 22V14L4 5V3H20V5L14 14ZM6.4037 5L12 13.3944L17.5963 5H6.4037Z">
                                            </path>
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <!-- tabs screen -->
                            <!-- chat tab -->
                            <div id="chats" class="chat-list-container chat-tabs tab-content flex flex-col gap-3 ">
                                
                            
                            </div>
                        </div>
                    </div>
            
                </div>

            </div>

            
        <div class="w-3/4 min-w-[600px] ">
            <div class="md:block relative  text-white bg-blue-900">
                <div class="relative">
                    <div
                        class="flex md:relative w-full top-0 flex-col bg-[url({{ asset('dashboard/assets/img/chat-bg-img-2.png') }})] bg-no-repeat bg-cover bg-fixed border border-gray-300/50 rounded-r-3xl">

                        <div class="transition-opacity duration-300 ease-in-out h-[calc(100vh - 56px)] md:h-screen"
                            id="chatScreen-default">
                            <div class="absolute inset-0 bg-black opacity-80 -z-9"></div>
                            <div
                                class="h-full chat-container scroll-container-chat-screen flex items-center justify-center bg-[#f7f8f9]">
                                <div class="text-center space-y-2">
                                    <div>
                                        <img src="{{ asset('dashboard/assets/img/chat.png') }}" alt="Chat Image"
                                            class="mx-auto">
                                    </div>
                                    <span class="block text-lg font-medium text-gray-600">No message
                                        yet...</span>
                                    <span class="block text-sm text-gray-400">Message will be collected right
                                        here.</span>
                                    <span class="block text-sm text-blue-500 underline cursor-pointer">Learn
                                        about</span>
                                </div>
                            </div>
                        </div>

                    <div class="transition-opacity duration-300 ease-in-out hidden overflow-y-scroll"
                            id="chatScreen">
                            <div class="absolute inset-0 bg-white -z-9"></div>

                            <header class="z-1 bg-gray-200 shadow-sm w-full border-b border-gray-400/30 sticky top-0">
                                <div class="flex justify-between items-center px-3 pt-1 pb-1">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-white text-white w-10 h-10 text-center rounded-full">
                                            <img id="profileImage"
                                                src="{{ asset('dashboard/assets/img/profile/profile-9.png') }}"
                                                class="w-full h-full object-cover rounded-full border-2 border-green-500">
                                        </div>
                                        <div class="space-y-1" id="participantsContainer">
                                            <span class="font-medium text-gray-800 text-md">Test Username</span>
                                            <p class="text-sm text-gray-400">Designation</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-4 justify-center">
                                        <input type="text" id="chatSearchInput" placeholder="Search..."
                                            class="transition-all duration-300 bg-white text-black px-3 py-2 border rounded-lg text-sm w-24 focus:w-72 focus:outline-none">

                                        <div class="relative">
                                            <button id="chatHeaderButton"
                                                class="text-gray-600 hover:text-gray-800 focus:outline-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 12h12M6 6h12M6 18h12"></path>
                                                </svg>
                                            </button>
                                            <div id="chatDropdownMenu"
                                                class="absolute right-0 hidden mt-2 w-48 bg-white shadow-lg rounded-md border border-gray-200">
                                                <ul class="py-2 text-sm text-gray-700">
                                                    <li>
                                                        <a href="javascript:void(0)" id="addToFavorites"
                                                            class="block px-4 py-2 hover:bg-gray-100"
                                                            data-action="add-favorite">Add chat to favorites</a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)" id="clearChatButton" class="block px-4 py-2 hover:bg-gray-100">Clear all chat</a>
                                                    </li>

                                                    <li>
                                                        <a href="javascript:void(0)" id="deleteChatButton" class="block px-4 py-2 hover:bg-gray-100 text-red-600">Delete chat</a>
                                                    </li>

                                                
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </header>

                            <div class="relative">
                                
                                <div class="max-w-full overflow-y-auto mt-0 h-[100%]" >
                                    <div
                                        class=" h-screen pb-2 flex flex-col bg-[url(https://wallpapers.com/images/hd/whatsapp-chat-doodle-patterns-jyd5uvep2fdwjl97.jpg)] bg-contain overflow-y-auto w-full relative bg-fixed">
                                        <div id="chatMessagesContainer"
                                            class="overflow-y-auto pt-2 pb-[22%] px-6 w-full h-screen"
                                            >   
                                        </div>
                                    </div>
                                </div>
            
                                <div class=""> 
                                    <div class="relative w-full bottom-8 bg-white">


                                    
        
                                   <div class="flex justify-center">
                                     <div class="flex items-end gap-2 chat_message justify-center p-4 bottom-0 fixed w-full max-w-3xl min-h-16 max-h-24">

                                                    <div class="relative py-2">
                                                        <button
                                                            class="chatOptionsBtn-js p-2 bg-[hsl(0,8%,85%)] hover:text-blue-600 rounded-full w-10 h-10 flex items-center justify-center cursor-pointer">➕</button>
                                                        <div
                                                            class="chatOptionsMenu-js absolute z-10 left-0 bottom-full mb-2 w-52 bg-[#ffffff] rounded-lg shadow-lg hidden">
                                                            <div class="space-y-1">
                                                                <div
                                                                    class="flex items-center justify-start px-3 rounded-md py-1 text-gray-950 hover:bg-gray-200">
                                                                    📷
                                                                    <a href="javascript:void(0);"
                                                                        class="block px-4 py-2 text-sm rounded-md"
                                                                        onclick="document.getElementById('cameraInput').click();">Camera</a>
                                                                    <input id="cameraInput" type="file" style="display: none;"
                                                                        accept="image/*" multiple onchange="handleFileSelect(event)">
                                                                </div>
                                                                <div
                                                                    class="flex items-center justify-start px-3 rounded-md py-1 text-gray-950 hover:bg-gray-200">
                                                                    🖼️
                                                                    <a href="javascript:void(0);"
                                                                        class="block px-4 py-2 text-sm rounded-md"
                                                                        onclick="document.getElementById('photoInput').click();">Photo &
                                                                        Media</a>
                                                                    <input id="photoInput" type="file" style="display: none;"
                                                                        accept="image/*, video/*" multiple
                                                                        onchange="handleFileSelect(event)">
                                                                </div>
                                                                <div
                                                                    class="flex items-center justify-start px-3 rounded-md py-1 text-gray-950 hover:bg-gray-200">
                                                                    📄
                                                                    <a href="javascript:void(0);"
                                                                        class="block px-4 py-2 text-sm rounded-md"
                                                                        onclick="document.getElementById('documentInput').click();">Document</a>
                                                                    <input id="documentInput" type="file" style="display: none;"
                                                                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" multiple
                                                                        onchange="handleFileSelect(event)">
                                                                </div>
                                                                <div
                                                                    class="flex items-center justify-start px-3 rounded-md py-1 text-gray-950 hover:bg-gray-200">
                                                                    🎧
                                                                    <a href="javascript:void(0);"
                                                                        class="block px-4 py-2 text-sm rounded-md"
                                                                        onclick="document.getElementById('audioInput').click();">Audio</a>
                                                                    <input id="audioInput" type="file" style="display: none;"
                                                                        accept="audio/*" multiple onchange="handleFileSelect(event)">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- Emoji & Options Button Column -->
                                                    <div class="relative">
                                                        <button id="emoji-toggle"
                                                        class="p-2 bg-[hsl(0,8%,85%)] hover:text-blue-600 rounded-full mb-2 w-10 h-10 flex items-center justify-center cursor-pointer">😊</button>

                                                        <!-- Emoji Picker -->
                                                        <emoji-picker id="emoji-picker"
                                                        class="absolute bottom-14 left-0 z-50 hidden bg-white shadow-lg border rounded-lg max-h-64 overflow-auto"></emoji-picker>
                                                    </div>

                                                    <!-- Textarea & Send Button -->
                                                    <form id="chat-form" class="flex flex-1 items-end gap-2" action="javascript:void(0)">
                                                        <!-- Textarea Container (for relative positioning) -->
                                                        <div class="flex-1 relative">
                                                        <textarea id="message-input"
                                                                rows="1"
                                                                placeholder="Type a message"
                                                                class="w-full resize-none p-2 px-4 pr-10 rounded-3xl focus:outline-none text-gray-700 bg-white border border-gray-200 max-h-24 overflow-y-auto"></textarea>

                                                        </div>

                                                        <!-- Send Button -->
                                                        <button type="submit"
                                                        class="items-center mb-2 cursor-pointer flex px-3 py-2 bg-indigo-600 rounded-full shadow h-10">
                                                        <h3 class="text-white text-xs font-semibold leading-4 px-2">Send</h3>
                                                        </button>
                                                    </form>
                                            




                                            </div>
                                        </div>

                                       
                                        <div id="file-preview-container" class="file-preview-container hidden">
                                            </div>
                                       
                                        <div id="imagePreviewModal"
                                            class="hidden fixed inset-0 bg-[#a99c9cb7] bg-opacity-75 flex justify-center items-center z-50">
                                            <div class="relative bg-white p-2 rounded-lg">
                                                <button onclick="closePreview()"
                                                    class="absolute -top-4 -right-4 rounded-full bg-gray-300 text-gray-500 px-2 border">✖</button>
                                                <img id="previewImage" class="max-w-60 max-h-40 rounded-lg z-40" />
                                                <a id="downloadImage" download class="block mt-2 text-blue-500 text-center">⬇
                                                    Download</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            


                            </div>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
            
        </div>


    </section>
</main>




<script src="//unpkg.com/alpinejs" defer></script>


<script>
    
let currentChatId = null; // Declare a global variable to store the current chat ID
 
let originalMessagesHTML = [];

     const EMPLOYEE_IMAGE_BASE_URL = "{{ asset('storage/employees') }}";
    const DEFAULT_IMAGE_URL = "{{ asset('dashboard/assets/img/chat.png') }}";


    function showChatScreen(chatId) {
        currentChatId = chatId;
        window.selectedChatId = currentChatId;

        const chatScreen = document.getElementById('chatScreen');
        chatScreen.classList.remove('hidden', 'opacity-0');
        chatScreen.classList.add('opacity-100');

        const chatScreendefault = document.getElementById('chatScreen-default');
        chatScreendefault.classList.add('hidden');

        document.getElementById("participantsContainer").setAttribute("data-chat-id", chatId);

        fetch(`/chat/${chatId}`)
            .then(response => response.json())
            .then(data => {
                let previousSenderId = null;
                const chatMessagesContainer = document.getElementById('chatMessagesContainer');
                chatMessagesContainer.innerHTML = ''; // Clear previous messages

                data.messages.forEach(msg => {
                    const senderName = msg.sender ? msg.sender.name : "Unknown";
                    const messageTime = msg.message_time || "N/A";
                    const isSentByUser = msg.sender_id == data.logged_in_user_id;
                    const alignmentClass = isSentByUser ? "justify-end" : "justify-start";
                    const bgColorClass = isSentByUser ? "bg-[#d9fdd3] text-black" : "bg-gray-100 text-gray-900";
                    const textAlign = "text-left";
                    const maxWidth = isSentByUser ? "max-w-lg" : "max-w-[80%]";

                    // Display sender name only if sender changed and it's not the user
                    let displayName = '';
                    if (!isSentByUser && msg.sender_id !== previousSenderId) {
                        displayName = `<h5 class="text-gray-900 px-4 py-2 text-sm font-semibold leading-snug pb-1">${senderName}</h5>`;
                    }
                    previousSenderId = msg.sender_id;

                    // Determine deletion message
                    let messageDisplay = '';
                    if (msg.deleted_message_type === 'everyone') {
                        messageDisplay = '<i class="text-gray-500 italic">This message was deleted</i>';
                    } else if (msg.deleted_message_type === 'me') {
                        messageDisplay = '<i class="text-gray-500 italic">You deleted this message</i>';
                    } else {
                        // messageDisplay = msg.message || '';
                        messageDisplay = msg.message ? convertLinks(msg.message) : '';

                    }

                    // Delete options
                    let deleteOptionsHTML = '';
                    const deletedForEveryone = msg.deleted_messages?.some(dm => dm.deletion_type === 'everyone');

                    if (!deletedForEveryone) {
                        if (isSentByUser) {
                            deleteOptionsHTML = `
                                <div class="absolute top-1 right-1">
                                    <div class="relative inline-block">
                                        <button onclick="toggleDropdown(this)" class="text-gray-300 hover:text-gray-700 focus:outline-none">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 27 27">
                                                <path d="M6 10a2 2 0 114.001-.001A2 2 0 016 10zm4 0a2 2 0 114.001-.001A2 2 0 0110 10zm4 0a2 2 0 114.001-.001A2 2 0 0114 10z"/>
                                            </svg>
                                        </button>
                                        <div class="w-40 dropdown-menu hidden absolute right-0 z-10 mt-2 bg-white border border-gray-200 rounded shadow-lg">
                                            <button onclick="deleteMessage(${msg.id}, 'me')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Delete for me
                                            </button>
                                            <button onclick="deleteMessage(${msg.id}, 'everyone')" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                                Delete for everyone
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        } else {
                            deleteOptionsHTML = `
                                <div class="absolute top-1 right-1">
                                    <div class="relative inline-block">
                                        <button onclick="toggleDropdown(this)" class="text-gray-300 hover:text-gray-700 focus:outline-none">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 27 27">
                                                <path d="M6 10a2 2 0 114.001-.001A2 2 0 016 10zm4 0a2 2 0 114.001-.001A2 2 0 0110 10zm4 0a2 2 0 114.001-.001A2 2 0 0114 10z"/>
                                            </svg>
                                        </button>
                                        <div class="w-40 dropdown-menu hidden absolute right-0 z-10 mt-2 bg-white border border-gray-200 rounded shadow-lg">
                                            <button onclick="deleteMessage(${msg.id}, 'me')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Delete for me
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                    }

                    // Handle attachments
                    let attachmentsHTML = '';
                    let attachments = [];

                    const isDeleted = msg.deleted_message_type === 'everyone' || msg.deleted_message_type === 'me';

                    if (!isDeleted)
                    {
                       

                        attachments = msg.attachments || [];

                        if (attachments.length > 0) {

                            attachmentsHTML += `<div class="mt-2 flex flex-wrap gap-2">`;

                                attachments.forEach(file => {
                                    const url = file.url;
                                    const fileName = file.original_name;
                                    const ext = fileName.split('.').pop().toLowerCase();

                                    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
                                        attachmentsHTML += `<img src="${url}" alt="Image" class="w-32 h-32 object-cover rounded" onclick="previewImage('${url}')">`;
                                    } else if (['mp4', 'webm'].includes(ext)) {
                                        attachmentsHTML += `<video controls class="w-40 rounded"><source src="${url}" type="video/${ext}"></video>`;
                                    } else if (['mp3', 'wav'].includes(ext)) {
                                        attachmentsHTML += `<audio controls class="w-sm"><source src="${url}" type="audio/${ext}"></audio>`;
                                    } else if (ext === 'pdf') {
                                        attachmentsHTML += `<embed src="${url}" type="application/pdf" class="w-full max-w-md h-64 rounded" />`;
                                    } else {
                                        attachmentsHTML += `<a href="${url}" download class="text-blue-600">${fileName}</a>`;
                                    }
                                });

                                attachmentsHTML += `</div>`;
                        }
                    }

                    // Final Message Bubble
                    const messageHTML = `
                        <div class="flex ${alignmentClass} mb-4 chat-message">
                            <div class="relative ${bgColorClass} p-2 rounded-lg ${maxWidth}">
                                ${displayName}
                                <div class="py-2 rounded flex flex-col gap-1 max-w-sm">
                                    <h5 class="whitespace-pre-line break-words text-black text-sm font-normal leading-snug ${textAlign}">${messageDisplay}</h5>
                                    ${attachmentsHTML}
                                    <div class="text-xs text-gray-500 ${textAlign}">${messageTime}</div>
                                    ${deleteOptionsHTML}
                                </div>
                            </div>
                        </div>
                    `;

                    

                    chatMessagesContainer.insertAdjacentHTML('beforeend', messageHTML);
                });

                // Scroll to bottom
                chatMessagesContainer.scrollTop = chatMessagesContainer.scrollHeight;

                // Display participants info
                if (data.is_group_chat) {
                    document.querySelector('#participantsContainer span').textContent = data.chat_header;
                    document.querySelector('#participantsContainer p').textContent = 'Group Chat';
                     document.querySelector('#profileImage').src = DEFAULT_IMAGE_URL;
                } else {
                    const otherParticipant = data.participants[0];
                    if (otherParticipant) {
                        document.querySelector('#participantsContainer span').textContent = otherParticipant.user_name;
                        document.querySelector('#participantsContainer p').textContent = otherParticipant.designation || 'Owner';
                        
                        
                        const profilePicture = otherParticipant.profile_picture_url; 
                        const imageSrc = profilePicture
                            ? `${EMPLOYEE_IMAGE_BASE_URL}/${profilePicture}`
                            : DEFAULT_IMAGE_URL;

                        document.querySelector('#profileImage').src = imageSrc;


                        // document.querySelector('#participantsContainer img').src = asset("storage/employees/"+otherParticipant.profile_picture) || profileImageUrl;
                                    
                    }
                }


            })
            .catch(error => {
                console.error("Failed to load chat:", error);
            });


            fetch(`/chats/mark-read/${chatId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        }).then(res => {
            if (res.ok) {
                const unreadBadge = document.querySelector(`.chat-item-js[data-id="${chatId}"] .unread-badge`);
                if (unreadBadge) unreadBadge.remove();
                fetchChats();
            }
        });


    }



function toggleDropdown(button) {
    const menu = button.nextElementSibling;
    const allMenus = document.querySelectorAll('.dropdown-menu');

    allMenus.forEach(m => {
        if (m !== menu) m.classList.add('hidden');
    });

    menu.classList.toggle('hidden');

    // Optional: Hide on outside click
    document.addEventListener('click', function handleOutsideClick(event) {
        if (!button.parentElement.contains(event.target)) {
            menu.classList.add('hidden');
            document.removeEventListener('click', handleOutsideClick);
        }
    });
}


// delete individual message 

function deleteMessage(messageId, type) {
    fetch(`/chat/delete-message/${messageId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ deletion_type: type })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showChatScreen(currentChatId); // reload the chat
        }
    })
    .catch(err => console.error('Error deleting message:', err));
}


// delete individual message 



// Handle the search input and message highlight
document.getElementById('chatSearchInput').addEventListener('input', function() {
    const searchText = this.value.trim().toLowerCase();
    const chatMessagesContainer = document.getElementById('chatMessagesContainer');

    if (searchText === '') {
        // Clear the search and show all messages with styles
        chatMessagesContainer.innerHTML = originalMessagesHTML; // Ensure originalMessagesHTML stores the full unfiltered messages
        return;
    }

    const allMessages = chatMessagesContainer.querySelectorAll('.chat-message');
    let anyMatch = false;

    allMessages.forEach(msg => {
        const textElement = msg.querySelector('.chat-text');
        const text = textElement ? textElement.textContent.toLowerCase() : '';
        
        const images = msg.querySelectorAll('img');
        const files = msg.querySelectorAll('a');

        // Check if the text of the message contains the search term
        const messageContainsSearchTerm = text.includes(searchText);
        
        // If the message matches the search term
        if (messageContainsSearchTerm) {
            msg.style.display = ''; // Show matching message
            msg.classList.add('bg-[#d0fff640]'); // Highlight matched message

            // Show images and files only if they are part of this message
            images.forEach(image => {
                image.style.display = ''; // Show image
            });
            files.forEach(file => {
                file.style.display = ''; // Show file
            });

            anyMatch = true;
        } else {
            msg.style.display = 'none'; // Hide non-matching message
            msg.classList.remove('bg-[#d0fff640]'); // Remove highlight

            // Hide images and files if the message doesn't match the search text
            images.forEach(image => {
                image.style.display = 'none'; // Hide image
            });
            files.forEach(file => {
                file.style.display = 'none'; // Hide file
            });
        }
    });

    if (!anyMatch) {
        chatMessagesContainer.innerHTML = '<div class="text-center py-4 px-5 bg-[#d0fff640] text-black"><p>No messages found.</p></div>';
    }
});


// Handle the search input and message highlight end



// Function to preview image
function previewImage(imageUrl) {
    const previewModal = document.getElementById('imagePreviewModal');
    const previewImage = document.getElementById('previewImage');
    const downloadLink = document.getElementById('downloadImage');

    previewImage.src = imageUrl;
    downloadLink.href = imageUrl;
    previewModal.classList.remove('hidden');
}

// Function to preview image end

// Function to close preview
function closePreview() {
    document.getElementById('imagePreviewModal').classList.add('hidden');
}

// Function to close preview end




// chat message sending

let selectedFiles = [];

// Toggle the + attachment menu
document.querySelectorAll('.chatOptionsBtn-js').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const menu = btn.nextElementSibling;
        menu.classList.toggle('hidden');
    });
});

// Close attachment menu when clicking outside
document.addEventListener('click', function () {
    document.querySelectorAll('.chatOptionsMenu-js').forEach(m => m.classList.add('hidden'));
});

// Named handler called by onchange on each file input
function handleFileSelect(event) {
    const newFiles = Array.from(event.target.files);
    selectedFiles.push(...newFiles);
    // Close the attachment menu after selection
    document.querySelectorAll('.chatOptionsMenu-js').forEach(m => m.classList.add('hidden'));
    renderFilePreviews();
}

function renderFilePreviews() {
    const previewContainer = document.getElementById('file-preview-container');
    document.querySelectorAll('.file-preview-container').forEach(el => {
        el.classList.remove('hidden');
        el.classList.add('block');
    });
    previewContainer.innerHTML = '';
   
    selectedFiles.forEach((file, index) => {
        const fileType = file.type.split('/')[0];
        const filePreview = document.createElement('div');
        filePreview.className = 'file-preview-item relative mb-2 inline-block mr-2';

        let preview;
        if (fileType === 'image') {
            preview = document.createElement('img');
            preview.src = URL.createObjectURL(file);
            preview.className = 'w-24 h-24 object-cover rounded';
        } else if (fileType === 'video') {
            preview = document.createElement('video');
            preview.src = URL.createObjectURL(file);
            preview.controls = true;
            preview.className = 'w-24 h-24 rounded';
        } else if (fileType === 'audio') {
            preview = document.createElement('audio');
            preview.src = URL.createObjectURL(file);
            preview.controls = true;
        } else {
            preview = document.createElement('span');
            preview.className="text-[#000] px-4"
            preview.textContent = file.name;
        }

        const removeBtn = document.createElement('span');
        removeBtn.innerHTML = '✖';
        removeBtn.className = 'absolute top-0 right-0 bg-white text-red-600 rounded-full px-1 text-xs cursor-pointer';
        removeBtn.onclick = () => {
            selectedFiles.splice(index, 1);
            renderFilePreviews();
        };

        filePreview.appendChild(preview);
        filePreview.appendChild(removeBtn);
        previewContainer.appendChild(filePreview);
    });
}




document.getElementById('chat-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the default form submission

    const messageInput = document.getElementById('message-input');
    const message = messageInput.value.trim();

    const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.classList.add('opacity-50', 'cursor-not-allowed'); // Optional: greys out the button


    if (message !== "" || selectedFiles.length > 0) {
        const chatId = currentChatId; // Assuming currentChatId is defined elsewhere

        const formData = new FormData();
        formData.append('message', message);

        selectedFiles.forEach((file, index) => {
            formData.append('attachments[' + index + ']', file);
        });

        fetch(`/chat/${chatId}/send`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const newMessage = {
                id: data.message.id,
                message: data.message.message,
                message_time: data.message.message_time
            };
            // newAttachments is now an array of objects with url and original_name
            const newAttachments = data.attachments;

            let deleteOptionsHTML = `
                <div class="absolute top-1 right-1">
                    <div class="relative inline-block">
                        <button onclick="toggleDropdown(this)" class="text-gray-300 hover:text-gray-700 focus:outline-none">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 27 27">
                                <path d="M6 10a2 2 0 114.001-.001A2 2 0 016 10zm4 0a2 2 0 114.001-.001A2 2 0 0110 10zm4 0a2 2 0 114.001-.001A2 2 0 0114 10z"/>
                            </svg>
                        </button>
                        <div class="w-40 dropdown-menu hidden absolute right-0 z-10 mt-2 bg-white border border-gray-200 rounded shadow-lg">
                            <button onclick="deleteMessage(${newMessage.id}, 'me')" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Delete for me
                            </button>
                            <button onclick="deleteMessage(${newMessage.id}, 'everyone')" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                Delete for everyone
                            </button>
                        </div>
                    </div>
                </div>
            `;

            let messageHTML = `
                <div class="flex justify-end mb-4"> 
                    <div class="relative bg-[#d9fdd3] text-black p-3 rounded-lg max-w-lg px-2 ">
                        ${deleteOptionsHTML}
                       <div class="pb-2 rounded justify-start gap-1 inline-flex flex-col">
                        <div class="flex gap-1 items-center max-w-sm">
                            <h5 class="whitespace-pre-line break-all text-black text-sm font-normal leading-snug text-left">
                            ${convertLinks(newMessage.message.trimStart())}
                            </h5>
                        </div>
                        </div>
            `;

            //  <h5 class="text-black-900 text-sm font-normal leading-snug break-all">${convertLinks(newMessage.message)}</h5>

            // Process attachments if any
            if (newAttachments && newAttachments.length > 0) {
                let imageCount = 0;
                let attachmentsHTML = '';

                newAttachments.forEach(attachment => {
                    // Use the values from the object directly
                    const fileUrl = `/storage/${attachment.path}`;
                    const fileExtension = attachment.path.split('.').pop().toLowerCase();
                    const originalName = attachment.original_name;

                    if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
                        imageCount++;
                        attachmentsHTML += `
                            <img src="${fileUrl}" alt="${originalName}" class="image-thumbnail max-w-full rounded-lg my-1 cursor-pointer" data-fullsize="${fileUrl}" />
                        `;
                    } else if (['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(fileExtension)) {
                        attachmentsHTML += `<a href="${fileUrl}" target="_blank" class="text-blue-500">📄 ${originalName}</a><br/>`;
                    }else if (['mp3'].includes(fileExtension)) {
                        attachmentsHTML += `<audio controls class="w-sm"><source src="${fileUrl}" type="audio/${fileExtension}"></audio>`;
                    } else if (['mp4', 'mp3'].includes(fileExtension)) {
                        attachmentsHTML += `<video class="max-w-full rounded-lg my-2" controls>
                            <source src="${fileUrl}" type="video/${fileExtension}">
                            Your browser does not support the video tag.
                        </video>`;
                    } else {
                        attachmentsHTML += `<a href="${fileUrl}" target="_blank" class="text-gray-600">📁 ${originalName}</a><br/>`;
                    }


                    

                });

                // If more than one image, wrap them in an image group
                if (imageCount > 1) {
                    messageHTML += `
                        <div class="image-group flex gap-1 justify-center">
                            ${attachmentsHTML}
                        </div>
                    `;
                } else {
                    messageHTML += attachmentsHTML;
                }
            }

            messageHTML += `
                        <div class="flex justify-end items-end">
                            <h6 class="text-white-500 text-xs font-normal leading-4">${newMessage.message_time}</h6>
                        </div>
                    </div>
                </div>
            `;

            const chatMessagesContainer = document.getElementById('chatMessagesContainer');
            chatMessagesContainer.innerHTML += messageHTML;


            document.getElementById('message-input').value=""
            document.getElementById('message-input').style.height = "auto";

            document.getElementById('cameraInput').value = '';
            document.getElementById('photoInput').value = '';
            document.getElementById('documentInput').value = '';
            document.getElementById('audioInput').value = '';
            selectedFiles = [];
            document.getElementById('file-preview-container').innerHTML = '';

            document.querySelectorAll('.image-thumbnail').forEach(image => {
                image.addEventListener('click', function() {
                    const fullSizeUrl = this.getAttribute('data-fullsize');
                    openImagePreview(fullSizeUrl);
                });
            });


            document.querySelectorAll('.file-preview-container').forEach(el => {
                el.classList.remove('block');
                el.classList.add('hidden');
            });


            submitButton.disabled = false;
            submitButton.classList.remove('opacity-50', 'cursor-not-allowed');


        })
        .catch(error => {
            console.error('Error sending message:', error);
            submitButton.disabled = false;
            submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
        });
    }
});


function escapeHTML(str) {
  return str.replace(/[&<>"']/g, function (m) {
    return {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    }[m];
  });
}


// chat message sending end



// Function to open image preview in full size file images


function openImagePreview(imageUrl) {
    const modal = document.createElement('div');
    modal.classList.add('image-preview-modal');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.backgroundColor = 'rgba(0, 0, 0, 0.8)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '1000';

    const img = document.createElement('img');
    img.src = imageUrl;
    img.style.maxWidth = '90%';
    img.style.maxHeight = '90%';
    img.style.objectFit = 'contain';
    modal.appendChild(img);

    const closeButton = document.createElement('button');
    closeButton.textContent = 'Close';
    closeButton.style.position = 'absolute';
    closeButton.style.top = '20px';
    closeButton.style.right = '20px';
    closeButton.style.padding = '10px';
    closeButton.style.fontSize = '16px';
    closeButton.style.backgroundColor = 'white';
    closeButton.style.border = 'none';
    closeButton.style.cursor = 'pointer';
    closeButton.addEventListener('click', function() {
        modal.remove();
    });

    modal.appendChild(closeButton);
    document.body.appendChild(modal);
}


// Function to open image preview in full size file images




// add chat to favorite


document.addEventListener('DOMContentLoaded', function () {

    loadFavoriteChats();

    document.getElementById('addToFavorites').addEventListener('click', function (event) {
        event.preventDefault();

        const chatId = document.getElementById("participantsContainer").getAttribute("data-chat-id");
        if (!chatId) {
            alert("No chat selected.");
            return;
        }

        fetch('/chat/add-favorite', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') // CSRF Token for Laravel
            },
            body: JSON.stringify({ chat_id: chatId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast("Chat added to favorites!", true);
                fetchChatDetails(chatId);
            } else {
                showToast("Chat is already added to favorites.", false);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});





function loadFavoriteChats() {
    console.log("🔵 loadFavoriteChats() function called.");

    fetch('/chat-get-favorites')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const wrapper = document.querySelector('.swiper-wrapper');
                wrapper.innerHTML = ''; // Clear old slides

                data.favorite_chats.forEach(chat => {
                    addToFavoritesList(chat.chat_id, chat.chat_name, chat.chat_image, chat.favorite_id);
                });

                // If using Swiper, update the slider
                if (typeof swiper !== 'undefined') {
                    swiper.update();
                }
            }
        })
        .catch(error => console.error('Error loading favorite chats:', error));
}



function showToast(message, isSuccess = true) {
    // Remove existing toast if present
    const existingToast = document.getElementById("toast-success");
    if (existingToast) {
        existingToast.remove();
    }

    // Create toast element
    const toast = document.createElement("div");
    toast.id = "toast-success";
    toast.className = `flex items-center w-full fixed z-[99999] right-2 top-10 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow `;
    
    toast.innerHTML = `
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 ${isSuccess ? 'text-green-500 bg-green-100 ' : 'text-red-500 bg-red-100 '} rounded-lg">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="${isSuccess ? 'M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z' : 'M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 6.793-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 9.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z'}" />
            </svg>
        </div>
        <div class="ml-3 text-sm font-normal">${message}</div>
       
    `;

    // Append to body
    document.body.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.remove();
    }, 3000);
}



function fetchChatDetails(chatId) {
    fetch('/chat/get-chat-details', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ chat_id: chatId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            addToFavoritesList(data.chat_id, data.chat_name, data.chat_image,data.favorite_id);
        } else {
            console.error("Failed to fetch chat details:", data.message);
        }
    })
    .catch(error => console.error('Error fetching chat details:', error));
}






function addToFavoritesList(chatId, chatName, chatImage, favoriteId) {
    const favoritesList = document.querySelector('.swiper-wrapper');

    const chatItem = document.createElement('div');
    chatItem.classList.add('swiper-slide', 'flex', 'items-center', 'justify-center', 'text-lg', 'bg-white', 'shadow-md', 'shadow-blue-500/10', 'rounded-lg', 'border', 'border-dashed', 'border-blue-500');

    chatItem.style.width = '102.667px';
    chatItem.style.marginRight = '10px';

    // Set data-favorite-id to identify it for deletion
    chatItem.setAttribute('data-favorite-id', favoriteId);

    chatItem.innerHTML = `
        <div onclick="showChatScreen('${chatId}')"
            class="chat-item-js flex justify-between items-center py-2 transition-all duration-300 cursor-pointer group border border-transparent rounded-lg relative border-2 border-dashed border-blue-500 bg-blue-50 rounded-lg h-26">
            <div class="flex flex-col justify-center items-center w-full max-w-48 px-2">
                <div class="bg-gray-100 text-white w-12 h-12 text-center p-1 rounded-full relative">
                    <img src="${chatImage}" class="w-full h-full object-cover rounded-full">
                    <div class="inline-flex rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 bg-success border-transparent text-success-foreground h-2.5 w-2.5 p-0 ring-1 ring-border ring-offset-[1px] items-center justify-center absolute left-[calc(100%-14px)] top-[calc(100%-15px)] bg-green-500">
                    </div>
                </div>
                <div class="text-center">
                    <h5 class="capitalize text-sm font-semibold text-gray-700 group-hover:text-blue-500 ">${chatName}</h5>
                </div>
            </div>
        </div>
    `;

    favoritesList.appendChild(chatItem);

    // Update swiper instance (if using Swiper.js)
    if (typeof swiper !== 'undefined') {
        swiper.update();
    }
}




function loadFavoritesInModal(favorites = []) {
    const container = document.getElementById('favoriteChatList');
    container.innerHTML = '';

    if (favorites.length == 0) {
        container.innerHTML = '<p class="text-gray-500 text-sm">No favorites found.</p>';
        return;
    }

    favorites.forEach(chat => {
        const item = document.createElement('div');
        item.className = "flex items-center space-x-3";

        item.innerHTML = `
            <input type="checkbox" class="favorite-checkbox" value="${chat.favorite_id}">
            <img src="${chat.image}" class="w-8 h-8 rounded-full object-cover">
            <span class="text-gray-800 font-medium text-sm">${chat.name}</span>
        `;
        container.appendChild(item);
    });
}



// Dummy loading (replace this with an AJAX call to load user's favorites)
function openFavoritesModal() {
    fetch('/favorites/list')
        .then(res => res.json())
        .then(favorites => {
            loadFavoritesInModal(favorites);
            document.getElementById('favoritesModal').classList.remove('hidden');
        })
        .catch(err => {
            alert('Could not load favorites');
            console.error(err);
        });
}




function deleteSelectedFavorites() {
    const selected = Array.from(document.querySelectorAll('.favorite-checkbox:checked')).map(el => el.value);

    if (selected.length == 0) {
        alert("Please select at least one chat.");
        return;
    }

    fetch('/delete-favorites', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
           
            showSuccessToast("Successfully removed from favorite list");

            // Remove deleted elements from the modal list
            selected.forEach(id => {
                const checkbox = document.querySelector(`.favorite-checkbox[value="${id}"]`);
                if (checkbox) {
                    const item = checkbox.closest('.flex.items-center');
                    if (item) item.remove();
                }

                // Remove from Swiper slider by favorite ID (assumes favorite_id is stored as data-id)
                const slide = document.querySelector(`.swiper-slide[data-favorite-id="${id}"]`);
                if (slide) {
                    slide.remove();
                }
            });

            // Close modal
            document.getElementById('favoritesModal').classList.add('hidden');

            // Optional: If using Swiper.js, update it
            if (typeof swiper !== 'undefined') {
                swiper.update(); // Refresh Swiper instance
            }
        } else {

             alert(data.message || 'Something went wrong.');
        }
    });
}





// add chat to favorite



</script>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        let allChats = []; // Store the full list of chats
        const searchInput = document.getElementById("search-navbar");
        const chatList = document.getElementById("chats");
    
        fetchChats();
        setInterval(fetchChats, 5000); // Adjust to 5s as comment suggests
    
        searchInput.addEventListener("input", function () {
            const query = this.value.toLowerCase();
            const filteredChats = allChats.filter(chat => 
                chat.display_name.toLowerCase().includes(query) ||
                (chat.latest_message?.message || "").toLowerCase().includes(query)
            );
            renderChats(filteredChats);
        });
    
        function fetchChats() {
            fetch("/chats")
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                    return response.json();
                })
                .then(chats => {
                    allChats = chats || [];
                    renderChats(filterChats(searchInput.value));
                })
                .catch(error => {
                    console.error("Error fetching chats:", error);
                    chatList.innerHTML = "<p>Error fetching chats. Please try again later.</p>";
                });
        }
    
       function truncateMessage(message, length = 15) {
            if (!message) return "";
            return message.length > length ? message.slice(0, length) + "..." : message;
        }

        function filterChats(query) {
            const lowerQuery = query.toLowerCase();
            return allChats.filter(chat => 
                chat.display_name.toLowerCase().includes(lowerQuery) ||
                (chat.latest_message?.message || "").toLowerCase().includes(lowerQuery)
            ).map(chat => {
                // Clone the chat object so we don't modify the original data
                return {
                    ...chat,
                    truncated_message: truncateMessage(chat.latest_message?.message || "")
                };
            });
        }

    
        function renderChats(chats) {
            chatList.innerHTML = "";
    
            if (!chats.length) {
                chatList.innerHTML = "<p>No chats match your search.</p>";
                return;
            }
    
            chats.forEach(chat => {

                let lastMessage = chat.latest_message?.message || "Chat something...";
                if (!chat.latest_message?.message && chat.latest_message?.attachments?.length > 0) {
                    lastMessage = "Attachment";
                }

                lastMessage = truncateMessage(lastMessage);
    
                let unreadCount = chat.unread_count || 0;
                let chatName = chat.display_name;
    
                let chatImage = chat.type === "group"
                    ? "{{ asset('dashboard/assets/img/chat.png') }}"
                    : chat.profile_picture || "{{ asset('dashboard/assets/img/chat.png') }}";
    
                let lastUpdated = new Date(chat.updated_at);
                let formattedTime = lastUpdated.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    
                let chatItem = `
                    <div onclick="showChatScreen('${chat.id}')" data-id="${chat.id}"
                        class="chat-item-js flex justify-between items-center px-4 py-2 transition-all duration-300 hover:bg-[#EEF2FF] cursor-pointer group border border-transparent hover:border-blue-500 rounded-sm shadow-sm shadow-blue-500/20">
                        <div class="flex gap-5">
                            <div class="bg-gray-100 text-white w-12 h-12 text-center p-1 rounded-full">
                                <img src="${chatImage}" class="w-full h-full object-cover rounded-full">
                            </div>
                            <div>
                                <h5 class="font-semibold text-gray-800 text-md group-hover:text-gray-800">${chatName}</h5>
                                <h5 class="text-sm text-gray-400 group-hover:text-gray-800">${lastMessage}</h5>
                            </div>
                        </div>
                        <div class="space-y-1 text-center">
                            <h5 class="font-medium text-gray-400 text-sm group-hover:text-gray-800">${formattedTime}</h5>
                            ${unreadCount > 0 ? `<span class="unread-badge bg-[#0074FA] text-white w-4.5 h-4.5 flex items-center justify-center text-center p-1 rounded-full"><span class="text-[12px]">${unreadCount}</span></span>` : ""}
                        </div>
                    </div>
                `;
                chatList.innerHTML += chatItem;
            });
        }
    });
</script>
    
    
    
{{-- Chat list of sidebar end --}}   
   
{{-- new chat creating script --}}

<script>


document.addEventListener("DOMContentLoaded", function () {
    const chatForm = document.getElementById("createChatForm");

    chatForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent full-page reload

        const checkedUsers = [...document.querySelectorAll(".chat-user-checkbox:checked")].map(cb => cb.value);
        const groupName = document.getElementById("groupName").value.trim();
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        if (!csrfToken) {
            console.error("CSRF token is missing! Check if <meta name='csrf-token'> exists in the HTML.");
            return;
        }


        if (checkedUsers.length == 0) {
            alert("Please select at least one participant.");
            return;
        }

        if (checkedUsers.length > 1 && groupName == "") {
            alert("Enter Group Name before continuing.");
            return;
        }


        const formData = {
        group_name: groupName,
        participants: checkedUsers
    };

    fetch("/chat/create", {
        method: "POST",
        headers: { 
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken 
        },
        body: JSON.stringify(formData)
    }).then(response => response.json())
        .then(data => {
            if (data.success) {
        
            showSuccessToast(data.message);
            closePopup();
            
            location.reload();

           
            

    } else {
        // alert(data.message || "Error creating chat. Try again.");

         showErrorToast(data.message)

    }
        })
        .catch(error => console.error("Error:", error));
    });

    // Open & Close Popup Handling
    const openPopupBtn = document.getElementById("openCreateChatPopup");
    const closePopupBtn = document.getElementById("closeCreateChatPopup");
    const closePopupIcon = document.getElementById("closeCreateChatPopupBtn");
    const popupWrapper = document.getElementById("createNewChatPopup");
    const popupForm = popupWrapper.querySelector("div");
    const groupNameInput = document.getElementById("groupName");
    const participantCheckboxes = document.querySelectorAll(".chat-user-checkbox");

    openPopupBtn.addEventListener("click", function () {
        popupWrapper.classList.remove("hidden");
        setTimeout(() => {
            popupWrapper.classList.add("flex");
            popupForm.classList.remove("scale-95", "opacity-0");
            popupForm.classList.add("scale-100", "opacity-100");
        }, 10);
    });

    function closePopup() {
        popupWrapper.classList.remove("flex");
        popupWrapper.classList.add("hidden");
        popupForm.classList.add("scale-95", "opacity-0");
    }

    closePopupBtn.addEventListener("click", closePopup);
    closePopupIcon.addEventListener("click", closePopup);
    popupWrapper.addEventListener("click", function (event) {
        if (event.target === popupWrapper) {
            closePopup();
        }
    });

    // Enable Group Name when selecting multiple users
    participantCheckboxes.forEach(checkbox => {
        checkbox.addEventListener("change", function () {
            const checkedUsers = document.querySelectorAll(".chat-user-checkbox:checked").length;
            groupNameInput.disabled = checkedUsers <= 1;
            if (groupNameInput.disabled) {
                groupNameInput.value = ""; // Reset
            }
        });
    });
});


</script>
{{-- New Chat creating script end --}}



<!-- JavaScript to toggle dropdown search and favorite add -->

<script>
    // Get references to the chat header button and dropdown menu
    const chatHeaderButton = document.getElementById('chatHeaderButton');
    const chatDropdownMenu = document.getElementById('chatDropdownMenu');

    // Toggle the dropdown menu visibility
    chatHeaderButton.addEventListener('click', () => {
        chatDropdownMenu.classList.toggle('hidden');
    });

    // Close the dropdown if clicked outside
    window.addEventListener('click', (e) => {
        if (!chatHeaderButton.contains(e.target) && !chatDropdownMenu.contains(e.target)) {
            chatDropdownMenu.classList.add('hidden');
        }
    });
</script>


<!-- JavaScript to toggle dropdown search and favorite add end-->



{{-- toast to show messages --}}
<script>

    function showSuccessToast(message) {
        const toast = document.createElement('div');
        toast.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded shadow transition-opacity duration-500';
        toast.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-green-700 hover:text-green-900">&times;</button>
            </div>
        `;

            document.getElementById('toast-container').appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 500); // Wait for fade-out animation
            }, 3000);
        }

        function showErrorToast(message) {
        const toast = document.createElement('div');
        toast.className = 'bg-green-100 border border-red-400 text-red-700 px-4 py-2 rounded shadow transition-opacity duration-500';
        toast.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-red-700 hover:text-red-900">&times;</button>
            </div>
        `;

            document.getElementById('error-toast-container').appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 500); // Wait for fade-out animation
            }, 3000);
        }

</script>

{{-- toast to show messages --}}


{{-- clear all chat option --}}

<script>
    document.getElementById('clearChatButton').addEventListener('click', function(e) {
        e.preventDefault();

        const chatId = window.selectedChatId; // Set this when user selects a chat

       fetch('/chat/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json' // important to prevent redirects
            },
            body: JSON.stringify({ chat_id: window.selectedChatId })
        })
        .then(response => {
            if (!response.ok) throw new Error("Network error");
            return response.json();
        })
        .then(data => {
            if (data.success) {
                document.getElementById('chatMessagesContainer').innerHTML = '';
                 showSuccessToast("Chat clear successfully");
              
            } else {
                alert('Failed to clear chat');
            }
        })
        .catch(error => {
            console.error("Error clearing chat:", error);
        });

    });
</script>


<script>
    const deleteButton = document.getElementById('deleteChatButton');

    deleteButton.addEventListener('click', () => {
        Swal.fire({
            title: 'Are you sure?',
            text: "This chat will be permanently deleted.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/chat/delete/${window.selectedChatId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => {
                    if (res.ok) {
                        Swal.fire(
                            'Deleted!',
                            'Chat has been deleted.',
                            'success'
                        ).then(() => {
                            location.reload(); // Or redirect
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            'Sorry! Chat is not deleted.',
                            'error'
                        );
                    }
                })
                .catch(() => {
                    Swal.fire(
                        'Error!',
                        'Something went wrong. Please try again.',
                        'error'
                    );
                });
            }
        });
    });
</script>


{{-- clear all chat option --}}



    
@endsection