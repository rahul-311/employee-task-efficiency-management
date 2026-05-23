@extends('dashboard.layouts.app')
@section('title','Feeds')
@section('content')

<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="{{ asset('dashboard/assets/js/tinymce.min.js') }}"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

<main class="pl-2 md:pl-24 pr-3 md:pr-1 mt-14 h-full pt-4 bg-gray-100 mx-auto">

   



    <div class="relative">

     

        @if ($errors->any())
   
            @foreach ($errors->all() as $error)
                
            <div id="toast-danger"
                class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow "
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                    </svg>
                    <span class="sr-only">Error icon</span>
                </div>
                <div class="ml-3 text-sm font-normal">{{ $error }}</div>
                <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 " data-dismiss-target="#toast-danger" aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
            </button>
            </div>

            @endforeach
              
        @endif


        <div id="toast-danger" class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow " role="alert" style="display: none;">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                </svg>
                <span class="sr-only">Error icon</span>
            </div>
            <div class="ml-3 text-sm font-normal" id="toast-message"></div>
           
        </div>
        



        @if (session('success'))
        
        <div id="toast-success"
        class="flex items-center w-full fixed z-[99999] right-2 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow "
        role="alert">
        <div
            class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg ">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
            </svg>
            <span class="sr-only">Check icon</span>
        </div>
        <div class="ml-3 text-sm font-normal">{{ session('success') }}</div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 " data-dismiss-target="#toast-success" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
    </div>


    </div>
    
    @endif



    <!-- third feed -->
    <div class="flex flex-col md:flex-row gap-6 md:p-4">

           

        <!-- Main Chat UI -->
        <div class="w-full">
            <div class="flex justify-between items-center h-14 px-4 rounded-md mb-4  bg-gradient-to-l from-blue-200 to-blue-600">
                <h2 class="font-bold text-xl text-white ">Create New Feed</h2>

                <a href="{{ route('all.feeds') }}" class="relative inline-block px-4 py-2 text-white font-semibold text-xs  
  border border-white/90 hover:border-white z-10  inset-0 
  bg-gradient-to-r from-blue-400 to-blue-600 
  rounded-md transition-all duration-300 
  hover:scale-105" contenteditable="false" style="cursor: pointer;">
                    View all feed
                </a>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6">
                <!-- Chat Input Section -->
                <form class="space-y-6" action="{{ route('store.feed') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <!-- Message Input Section -->
                    <div>
                      
                        <textarea name="feedcontent" id="jobDescriptionEditor"
                            class="form-control w-full p-3 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Create Your Feed" rows="4">{{ old('feedcontent') }}</textarea>
                      
                      

                    </div>
                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-3 mb-4">
                        <!-- Image File Input -->
                        <input type="file" name="imageInput[]" id="imageInput" style="display: none;" accept="image/*" multiple onchange="renderFeedPreviews()">
                     
                        <!-- Document File Input -->
                        <input type="file" name="docInput" id="docInput" style="display: none;" accept=".docx,.txt,.pdf,.doc" onchange="renderFeedPreviews()">
                      
                        <!-- PDF File Input -->
                        <input type="file" name="pdfInput" id="pdfInput" style="display: none;" accept=".pdf" onchange="renderFeedPreviews()">
                      
                        <!-- Image Button -->
                        <button type="button" onclick="triggerFeedFileInput('image')"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-200 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 mr-2 text-gray-500" fill="rgba(0,0,0,0.7294117647058823)">
                                <path d="M15 8V4H5V20H19V8H15ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H16L20.9997 7L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11 9.5C11 10.3284 10.3284 11 9.5 11C8.67157 11 8 10.3284 8 9.5C8 8.67157 8.67157 8 9.5 8C10.3284 8 11 8.67157 11 9.5ZM17.5 17L13.5 10L8 17H17.5Z"></path>
                            </svg>
                            Add Image
                        </button>
                    
                        <!-- Document Button -->
                        <button type="button" onclick="triggerFeedFileInput('doc')"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-200 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 mr-2 text-gray-500" fill="rgba(0,0,0,0.7294117647058823)">
                                <path d="M15 4H5V20H19V8H15V4ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H16L20.9997 7L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11 11V8H13V11H16V13H13V16H11V13H8V11H11Z"></path>
                            </svg>
                            Add Document
                        </button>
                    
                        <!-- PDF Button -->
                        <button type="button" onclick="triggerFeedFileInput('pdf')"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-200 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 mr-2 text-gray-500" fill="rgba(0,0,0,0.7294117647058823)">
                                <path d="M5 4H15V8H19V20H5V4ZM3.9985 2C3.44749 2 3 2.44405 3 2.9918V21.0082C3 21.5447 3.44476 22 3.9934 22H20.0066C20.5551 22 21 21.5489 21 20.9925L20.9997 7L16 2H3.9985ZM10.4999 7.5C10.4999 9.07749 10.0442 10.9373 9.27493 12.6534C8.50287 14.3757 7.46143 15.8502 6.37524 16.7191L7.55464 18.3321C10.4821 16.3804 13.7233 15.0421 16.8585 15.49L17.3162 13.5513C14.6435 12.6604 12.4999 9.98994 12.4999 7.5H10.4999ZM11.0999 13.4716C11.3673 12.8752 11.6042 12.2563 11.8037 11.6285C12.2753 12.3531 12.8553 13.0182 13.5101 13.5953C12.5283 13.7711 11.5665 14.0596 10.6352 14.4276C10.7999 14.1143 10.9551 13.7948 11.0999 13.4716Z"></path>
                            </svg>
                            Add PDF
                        </button>
                    </div>

                    <!-- File Preview Container -->
                    <div id="feed-preview-container" class="flex flex-wrap gap-3 mb-4" style="display:none;"></div>

                    <!-- Tags Input -->
               

                    <div class="mb-4 relative flex gap-4">
                        <div class="w-full">
                            <label for="tags" class="block text-sm font-semibold text-gray-700 mb-2">Tag Members</label>
                    
                            <!-- Select input with multiple selection -->
                            <select id="tags" name="tagmember[]" 
                                    class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                    multiple>
                                <option value="" disabled>Select Members</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                    
                            <!-- No records found message -->
                            <p id="noResultsMessage" class="text-gray-500 mt-2 hidden absolute top-14">No records found</p>

                           
                        </div>
                    </div>
                    

                    

                    
                    <!-- Submit Buttons -->
                    <div class="flex justify-end gap-4">
                        <button type="submit"
                            class="inline-flex items-center px-6 py-3 text-sm font-semibold text-white bg-blue-600 rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Create
                        </button>
                     
                    </div>
                </form>


            </div>
        </div>
    </div>


    <!-- Feed Section -->
    <div class="p-1 md:p-4 flex justify-center ">
        <div class="w-full bg-white shadow-lg rounded-lg p-6 space-y-6 flex gap-10 ">

            @foreach ($feeds as $feed)
            <div class="w-full">
                <!-- Task Header -->
               <div class="flex justify-between items-center border-b pb-4 mb-4">
    
                    <!-- Left Side: User Info -->
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center text-lg font-bold">
                            {{-- DM --}}
                            <img src="{{ asset('storage/employees/'.$feed->user->profile_picture) }}"
                                alt="Avatar"
                                class="w-14 h-14 transition-transform rounded-md duration-500 hover:scale-110" />
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $feed->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $feed->feed_time }}</p>
                        </div>
                    </div>

                    <!-- Right Side: Delete Button -->
                    @if ($feed->user_id == auth()->user()->id)
                        <button
                            class="text-red-500 hover:text-red-700 border p-2 rounded-md border-red-500 delete-feed-btn-create"
                            data-id="{{ $feed->id }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                class="h-4 w-4 fill-red-500">
                                <path
                                    d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
                                </path>
                            </svg>
                        </button>
                    @endif

                </div>

                <!-- Task Details -->
                <div class="bg-gray-50 rounded-3xl p-4 mb-3 border border-gray-300 shadow-sm  w-full max-w-xl">
                    <div class="text-gray-600 font-normal">
                        @php
                            $cleanContent = preg_replace('/<br\s*\/?>/i', '[BR]', $feed->content);
                            $cleanContent = nl2br($cleanContent);
                            $cleanContent = str_replace('[BR]', '<br />', $cleanContent);
                        @endphp
                        {!! $cleanContent !!}
                    </div>
        
                    @if ($feed->images)
                        @php
                            $images = explode(',', $feed->images);
                        @endphp
                        <div class="feed-images flex flex-wrap gap-2 mt-4 mb-4">
                            @foreach ($images as $image)
                                <figure class="max-w-lg">
                                    <img class="w-32 object-contain h-32 rounded-lg" src="{{ asset('storage/images/' . $image) }}" alt="Feed Image">
                                </figure>
                            @endforeach
                        </div>
                    @endif
        
                    @if ($feed->docs)
                        <div class="flex gap-1">
                            <p class="text-gray-700 font-medium">File:</p>
                            <span class="flex justify-center text-gray-600 font-normal">
                                <svg class="h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 8L9.00319 2H19.9978C20.5513 2 21 2.45531 21 2.9918V21.0082C21 21.556 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5501 3 20.9932V8ZM10 3.5L4.5 9H10V3.5Z"></path>
                                </svg>
                                <a href="{{ asset('storage/docs/' . $feed->docs) }}" class="text-blue-500"  download>{{ $feed->docs }}</a>
                            </span>
                        </div>
                    @endif
        
                    @if ($feed->pdfs)
                        <div class="flex gap-1">
                            <p class="text-gray-700 font-medium ">PDF:</p>
                            <span class="flex justify-center text-gray-600 font-normal">
                                <svg class="h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M3 8L9.00319 2H19.9978C20.5513 2 21 2.45531 21 2.9918V21.0082C21 21.556 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5501 3 20.9932V8ZM10 3.5L4.5 9H10V3.5Z"></path>
                                </svg>
                                <a href="{{ asset('storage/pdfs/' . $feed->pdfs) }}" class="text-blue-500" download>{{ $feed->pdfs }}</a>
                            </span>
                        </div>
                    @endif
        
                    @if ($feed->tagMembers)
                    <div class="">
                        {{-- <p class="text-gray-700 font-medium right-2">Tag Member:</p> --}}
                        @foreach ($feed->tagMembers as $tagMember)
                            <span class="text-gray-800 font-bold">{{ '#'.$tagMember->user->name }}</span>
                        @endforeach
                    </div>
                    @endif
                  
                </div>
        
                <!-- Comments Section -->
                <div class="group overflow-hidden hover:overflow-y-auto scrollbar-thin scrollbar-thumb-gray-400 scrollbar-track-gray-200">
                    <div class="space-y-4 ml-10">
                        <div id="comments-list-{{ $feed->id }}">
                            @foreach ($feed->comments as $comment)
                                <div class="comment-item bg-gray-50 rounded-3xl p-4 mb-3 border border-gray-300 shadow-sm w-full max-w-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                            U
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm">{{ $comment->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $comment->comment_time }}</p>
                                            <p>{{ $comment->content }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
        
                <!-- Comment Input -->
                <div class="mt-6">
                    <form id="comment-form-{{ $feed->id }}" class="comment-form" data-feed-id="{{ $feed->id }}">
                        <div class="flex items-center space-x-4 w-full">
                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                U
                            </div>
                            <textarea class="comment-content flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition w-full" placeholder="Write a comment..."  required></textarea>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Post</button>
                        </div>
                        <input type="hidden" name="feed_id" value="{{ $feed->id }}">
                    </form>
                </div>
            </div>
            @endforeach
        
           
          
        </div>
    </div>


</main>





    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        // Initialize Choices.js on the select input
        const tagsElement = document.getElementById('tags');
        const choices = new Choices(tagsElement, {
            removeItemButton: true, // Allow removing selected items
            maxItemCount: 5, // Limit number of selections (optional)
            searchEnabled: true, // Enable search
            itemSelectText: 'Press to select', // Customize item selection text
        });

        // Ensure the form submission sends the selected members correctly
        document.querySelector('form').addEventListener('submit', function(event) {
            // Before submitting, we ensure that Choices.js selected values are correctly populated in the select field
            const selectedValues = choices.getValue(true); // Get the values (selected members)
            tagsElement.value = selectedValues.join(','); // Join selected values as comma-separated string
        });
    </script>




    <script>
        function triggerFeedFileInput(type) {
            if (type === 'image') document.getElementById('imageInput').click();
            else if (type === 'doc')  document.getElementById('docInput').click();
            else if (type === 'pdf')  document.getElementById('pdfInput').click();
        }

        function renderFeedPreviews() {
            const container = document.getElementById('feed-preview-container');
            container.innerHTML = '';

            // Images
            const imageInput = document.getElementById('imageInput');
            Array.from(imageInput.files).forEach((file, i) => {
                const url = URL.createObjectURL(file);
                const div = document.createElement('div');
                div.className = 'relative inline-block';
                div.innerHTML = `
                    <img src="${url}" class="w-24 h-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                    <button type="button" onclick="removeFeedFile('image',${i})" class="absolute -top-1.5 -right-1.5 bg-white border border-gray-300 text-red-500 rounded-full w-5 h-5 flex items-center justify-center text-xs shadow hover:bg-red-50">✕</button>
                `;
                container.appendChild(div);
            });

            // Document
            const docInput = document.getElementById('docInput');
            if (docInput.files.length > 0) {
                const file = docInput.files[0];
                const div = document.createElement('div');
                div.className = 'relative inline-flex items-center gap-2 px-3 py-2 bg-blue-50 border border-blue-200 rounded-lg';
                div.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 text-blue-500 flex-shrink-0" fill="currentColor"><path d="M15 4H5V20H19V8H15V4ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H16L20.9997 7L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11 11V8H13V11H16V13H13V16H11V13H8V11H11Z"></path></svg>
                    <span class="text-sm text-blue-700 font-medium max-w-[180px] truncate">${file.name}</span>
                    <button type="button" onclick="removeFeedFile('doc')" class="text-red-400 hover:text-red-600 ml-1 text-xs font-bold">✕</button>
                `;
                container.appendChild(div);
            }

            // PDF
            const pdfInput = document.getElementById('pdfInput');
            if (pdfInput.files.length > 0) {
                const file = pdfInput.files[0];
                const url = URL.createObjectURL(file);
                const wrap = document.createElement('div');
                wrap.className = 'w-full';
                wrap.innerHTML = `
                    <div class="relative inline-flex items-center gap-2 px-3 py-2 bg-red-50 border border-red-200 rounded-lg mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 text-red-500 flex-shrink-0" fill="currentColor"><path d="M5 4H15V8H19V20H5V4ZM3.9985 2C3.44749 2 3 2.44405 3 2.9918V21.0082C3 21.5447 3.44476 22 3.9934 22H20.0066C20.5551 22 21 21.5489 21 20.9925L20.9997 7L16 2H3.9985Z"></path></svg>
                        <span class="text-sm text-red-700 font-medium max-w-[180px] truncate">${file.name}</span>
                        <button type="button" onclick="removeFeedFile('pdf')" class="text-red-400 hover:text-red-600 ml-1 text-xs font-bold">✕</button>
                    </div>
                    <embed src="${url}" type="application/pdf" class="w-full rounded-lg border border-red-200" style="height:200px;">
                `;
                container.appendChild(wrap);
            }

            container.style.display = container.children.length > 0 ? 'flex' : 'none';
        }

        function removeFeedFile(type, index) {
            if (type === 'image') {
                const input = document.getElementById('imageInput');
                const dt = new DataTransfer();
                Array.from(input.files).forEach((f, i) => { if (i !== index) dt.items.add(f); });
                input.files = dt.files;
            } else if (type === 'doc') {
                document.getElementById('docInput').value = '';
            } else if (type === 'pdf') {
                document.getElementById('pdfInput').value = '';
            }
            renderFeedPreviews();
        }
    </script>


    <script>
        tinymce.init({
            selector: '#jobDescriptionEditor',
            height: 200,
            plugins: 'lists link image table code fullscreen fontfamily textcolor fontsize',
            toolbar: 'undo redo | fontfamily | fontsizeselect | forecolor backcolor | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | fullscreen',
            menubar: false,
            fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
            font_family_formats: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino,serif; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times,serif; Verdana=verdana,geneva,sans-serif',

            color_map: [
                '#000000', 'Black',
                '#FFFFFF', 'White',
                '#FF0000', 'Red',
                '#00FF00', 'Green',
                '#0000FF', 'Blue',
                '#FFFF00', 'Yellow',
                '#FFA500', 'Orange',
                '#800080', 'Purple',
                '#808080', 'Gray',
                '#FFC0CB', 'Pink',
                '#008080', 'Teal',
                '#FFD700', 'Gold'
            ],
            content_css: 'https://cdn.tiny.cloud/1/no-api-key/tinymce/6/skins/content/default/content.min.css'
        });
    </script>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$(document).ready(function() {
    // Handle comment form submission for each feed
    $('.comment-form').submit(function(e) {
        e.preventDefault(); // Prevent page reload

        var feedId = $(this).data('feed-id');
        var commentContent = $(this).find('.comment-content').val();

        if (commentContent.trim() === '') {
            alert('Please enter a comment!');
            return;
        }

        // Send AJAX request to store the comment
        $.ajax({
            url: '{{ route('comments.store') }}', // Replace with your actual route
            type: 'POST',
            data: {
                content: commentContent,
                feed_id: feedId, // Send feed ID dynamically
                _token: '{{ csrf_token() }}', // CSRF token for security
            },
            success: function(response) {
                // Find the correct textarea and clear it after posting
                $('#comment-form-' + feedId).find('.comment-content').val('');

                // Create a new comment element
                var newComment = `
                    <div class="comment-item bg-gray-50 rounded-3xl p-4 mb-3 border border-gray-300 shadow-sm w-full max-w-xl">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">U</div>
                            <div class="flex-1">
                                <p class="text-sm">${response.user_name}</p>
                                <p class="text-xs text-gray-500">${response.comment_time}</p>
                                <p>${response.content}</p>
                            </div>
                        </div>
                    </div>
                `;

                // Append the new comment to the correct feed's comments list
                $('#comments-list-' + feedId).prepend(newComment);
            },
            error: function(xhr, status, error) {
                if (xhr.status === 400) {
                    // Show error message in toast
                    $('#toast-message').text(xhr.responseJSON.error); // Display error message
                    $('#toast-danger').fadeIn(); // Show the toast

                    // Automatically hide the toast after 5 seconds
                    setTimeout(function() {
                        $('#toast-danger').fadeOut();
                    }, 5000);
                } else {
                    alert('An error occurred while posting the comment.');
                }
            }
        });
    });
});



</script>



<script>
document.addEventListener('DOMContentLoaded', function () {
    const toast = document.getElementById('toast-success');
    const closeBtn = toast?.querySelector('[data-dismiss-target="#toast-success"]');

    const toastDanger = document.getElementById('toast-danger');
    const closeBtnDanger = toast?.querySelector('[data-dismiss-target="#toast-danger"]');

    // Auto hide after 2 seconds
    if (toast) {
        setTimeout(() => {
            toast.remove(); // or toast.style.display = 'none';
        }, 2000);
    }

      // Auto hide after 2 seconds
    if (toastDanger) {
        setTimeout(() => {
            toastDanger.remove(); // or toast.style.display = 'none';
        }, 2000);
    }

    // Manual close on button click
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            toast.remove(); // or toast.style.display = 'none';
        });
    }

     if (closeBtnDanger) {
        closeBtnDanger.addEventListener('click', () => {
            toastDanger.remove(); // or toast.style.display = 'none';
        });
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-feed-btn-create').forEach(button => {
        button.addEventListener('click', function () {
            const feedId = this.getAttribute('data-id');
            Swal.fire({
                title: 'Are you sure?',
                text: "This feed will be deleted permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/feed/delete/${feedId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire('Deleted!', 'The feed has been deleted.', 'success');
                            window.location.reload();
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        });
    });
});
</script>

    
@endsection
