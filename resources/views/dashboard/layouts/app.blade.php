<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('dashboard/assets/img/fevicon-icons-dm.png') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/emoji-picker-element.min.css">
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('dashboard/assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('dashboard/assets/css/jquery.dataTables.min.css') }}">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="{{ asset('dashboard/assets/emojionearea/emojionearea.min.css') }}">

    <link rel="stylesheet" href="{{ asset('dashboard/assets/css/output.css') }}">

    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
   
    <style>
        body {
            overflow-x: hidden;
            /* overflow-y: hidden; */
          
        }

        .swiper {
            overflow: hidden;
           
        }

        .select2-container .select2-selection--single{
            height: 40px !important;
            padding: 6px;
        }
    
        div#example3_filter, div#example5_filter,  div#example4_filter, div#example_filter, div#example2_filter, div#example1_filter {
    padding-right: 12px;
}
div#example_length, div#example2_length, div#example1_length, div#example3_length, div#example4_length, div#example5_length {
    padding-left: 8px;
    font-size: 15px;
    font-weight: 700;
}
div#example2_info, div#example1_info, div#example3_info, div#example4_info, div#example5_info, div#example_info {
    padding-left: 12px;
    padding-bottom: 20px;
    font-size: 15px;
    font-weight: 600;
}
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #959595;
    }

    </style>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
   

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-white ">

    <!-- header section start -->


    @include('dashboard.layouts.header')
      

    <!-- header section start -->


    <!-- left sidebar -->

    @include('dashboard.layouts.left_sidebar')

    <!-- left sidebar -->



    <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-blue-50 bg-opacity-50 hidden"></div>



    @yield('content')




    <!-- JavaScript for Modal -->
    <script>
        document.getElementById("openModal").addEventListener("click", function (event) {
            event.preventDefault();
            document.getElementById("modal").classList.remove("hidden");
        });

        document.getElementById("closeModal").addEventListener("click", function () {
            document.getElementById("modal").classList.add("hidden");
        });

        window.addEventListener("click", function (event) {
            let modal = document.getElementById("modal");
            if (event.target === modal) {
                modal.classList.add("hidden");
            }
        });
    </script>
    <!-- JavaScript for Modal -->






    {{-- js script --}}
     <script src="https://unpkg.com/feather-icons"></script>
     <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     
    
     <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

     <script src="{{ asset('dashboard/assets/js/javascript.js') }}" defer></script>
     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  
     <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
     <script>
        $(document).ready(function() {
            $('#clientSelect').select2({
                placeholder: "Select Client",
                allowClear: true,
                width: '100%'  // Ensure it takes full widths
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script>
    dayjs.extend(dayjs_plugin_relativeTime);
    </script>


    <script>

        function convertLinks(text) {
            const urlPattern = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
            return text.replace(urlPattern, url => {
                return `<a href="${url}" target="_blank" class="text-blue-600 underline">${url}</a>`;
            });
        }
        
    </script>



   <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.js"></script>



    {{-- chat emoji --}}


    <script>
    const emojiToggleBtn = document.getElementById('emoji-toggle');
    const emojiPicker = document.getElementById('emoji-picker');
    const messageInput = document.getElementById('message-input');

    // Toggle emoji picker
    emojiToggleBtn.addEventListener('click', () => {
        emojiPicker.classList.toggle('hidden');
    });

    // Insert emoji
    emojiPicker.addEventListener('emoji-click', event => {
        messageInput.value += event.detail.unicode;
        messageInput.focus();
        autoResizeTextarea(); // resize after emoji insert
    });

    // Click outside to close
    document.addEventListener('click', (event) => {
        if (!emojiPicker.contains(event.target) && !emojiToggleBtn.contains(event.target)) {
        emojiPicker.classList.add('hidden');
        }
    });

    // Auto-resize logic
    messageInput.addEventListener('input', autoResizeTextarea);

    function autoResizeTextarea() {
        messageInput.style.height = 'auto'; // reset
        messageInput.style.height = messageInput.scrollHeight + 'px';

        // Prevent overflow beyond max height
        if (messageInput.scrollHeight >= 96) {
        messageInput.style.overflowY = 'auto';
        } else {
        messageInput.style.overflowY = 'hidden';
        }
    }
    </script>

    {{-- chat emoji --}}


    

    @yield('script')

</body>
</html>