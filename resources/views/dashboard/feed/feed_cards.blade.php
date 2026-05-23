@if ($feeds->isEmpty())
<div class="flex flex-col justify-center items-center h-[60vh] text-center space-y-4">
    <img src="{{ asset('dashboard/assets/img/project-svg.svg') }}" alt="No Feeds" class="w-48 h-48 object-contain">
    <h3 class="text-lg font-semibold text-gray-600">No feeds available</h3>
    <p class="text-gray-500 text-sm">This employee hasn't posted any feed yet.</p>
</div>
@else
@foreach ($feeds as $feed)
<div class="feed-card" data-name="{{ strtolower($feed->user->name) }}" data-content="{{ strtolower($feed->content) }}">
<!-- Feed Card (Repeatable) -->
<div class="w-full shadow-sm bg-white rounded-xl border border-dashed border-gray-300 p-4">
<!-- User Info -->

<div class="flex items-center justify-between mb-2">
  <div class="flex items-center space-x-3">
    <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
      <img src="{{ asset('storage/employees/'.$feed->user->profile_picture) }}"
           alt="Avatar"
           class="w-14 h-14 transition-transform rounded-md duration-500 hover:scale-110" />
    </div>
    <div>
      <h3 class="font-semibold text-gray-800 text-base">{{ $feed->user->name }}</h3>
      <p class="text-sm text-gray-500">{{ $feed->feed_time }}</p>
    </div>
  </div>

  @if ($feed->user_id == auth()->user()->id)
  

    <button
        class="text-red-500 hover:text-red-700 border p-2 rounded-md border-red-500 delete-feed-btn"  data-id="{{ $feed->id }}">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            class="h-4 w-4 fill-red-500">
            <path
                d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
            </path>
        </svg>
    </button>


  @endif
 


</div>


<hr class="my-2 text-gray-200">

<!-- Post Content -->
<div class="bg-gray-50 p-4 rounded-xl">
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
<div class="grid grid-cols-1 gap-y-3 divide-y">
  <details class="group pt-3 text-lg">
      <summary
          class="flex cursor-pointer flex-row items-center py-1 gap-2 font-semibold text-gray-800 marker:[font-size:0px]">

      <svg xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6 rotate-0 transform text-blue-500 group-open:rotate-180"
              viewBox="0 0 24 24" fill="currentColor">
              <path
                  d="M12 2C17.52 2 22 6.48 22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2ZM12 20C16.42 20 20 16.42 20 12C20 7.58 16.42 4 12 4C7.58 4 4 7.58 4 12C4 16.42 7.58 20 12 20ZM13 12H16L12 16L8 12H11V8H13V12Z">
              </path>
      </svg>
      <span class="font-semibold text-sm">
          See comment here
      </span>
      </summary>
      <div class="pt-3 pl-10 comment-section">
          <div class="space-y-4 comment-list" id="comment-list-{{ $feed->id }}">

              @foreach ($feed->comments as $comment)

              <div
                  class="flex items-start sm:items-center gap-3 sm:gap-4 flex-col sm:flex-row">
                  <!-- Avatar -->
                  <div
                      class="w-10 h-10 min-w-10 min-h-10 bg-gray-300 flex items-center justify-center rounded-full overflow-hidden">
                      @if ($comment->user->profile_picture)
                      <img src="{{ asset('storage/employees/'.$comment->user->profile_picture) }}" alt="Avatar"
                      class="w-full h-full object-cover">
                      @else
                      <img src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="Avatar"
                      class="w-full h-full object-cover">
                      @endif

                     
                  </div>

                  <!-- Message Box -->
                  <div
                      class="group bg-white rounded-md border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] ">
                      <p class="text-sm text-gray-600 font-semibold">
                          {{ $comment->user->name }}
                          <span class="text-gray-400">- {{ $comment->comment_time }}</span>
                      </p>
                      <p class="mt-1 text-gray-700 text-sm font-semibold">
                          {{ $comment->content }}
                      </p>
                  </div>
              </div>

              @endforeach

          </div>

      </div>

  </details>
</div>
<div class="mt-6 flex items-center space-x-4">
  <div
      class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
      U
  </div>


  <form class="flex-1 flex comment-form" data-feed-id="{{ $feed->id }}">
      @csrf
 
  
  <input type="text" 
      placeholder="Write a comment..." 
      class="comment-input flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition" 
      data-feed-id="{{ $feed->id }}" 
      id="comment-input-{{ $feed->id }}" />

  <button type="button"
          class="post-comment-btn px-4 ml-2 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition"
          data-feed-id="{{ $feed->id }}">
      Post
  </button>

  </form>
  
</div>
</div>
</div>
@endforeach

@endif


<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        const cards = document.querySelectorAll('#feedlist .feed-card');

        cards.forEach(card => {
            const name = card.dataset.name;
            const content = card.dataset.content;

            const matches = name.includes(searchTerm) || content.includes(searchTerm);
            card.style.display = matches ? 'block' : 'none';
        });
    });
</script>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.post-comment-btn').on('click', function() {
    const button = $(this);
    const feedId = button.data('feed-id');
    const inputField = $('#comment-input-' + feedId);
    const content = inputField.val().trim();

    if (!content) return;

    // Disable button to prevent double click
    button.prop('disabled', true);

    $.ajax({
        url: "{{ route('feed.comment.store') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            feed_id: feedId,
            content: content
        },
        success: function(response) {
            if (response.success) {
                inputField.val('');

                const commentHTML = `
                <div class="flex items-start sm:items-center gap-3 sm:gap-4 flex-col sm:flex-row">
                    <div class="w-10 h-10 min-w-10 min-h-10 bg-gray-300 flex items-center justify-center rounded-full overflow-hidden">
                        <img src="${response.profile_picture}" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                    <div class="group bg-white rounded-md border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                        <p class="text-sm text-gray-600 font-semibold">
                            ${response.username}
                            <span class="text-gray-400"> - ${response.time}</span>
                        </p>
                        <p class="mt-1 text-gray-700 text-sm font-semibold">${response.content}</p>
                    </div>
                </div>
                `;

                $('#comment-list-' + feedId).append(commentHTML);
            } else {
                alert(response.message || "Something went wrong");
            }
        },
        complete: function() {
            // Re-enable the button after request is done
            button.prop('disabled', false);
        }
    });
});

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-feed-btn').forEach(button => {
        button.addEventListener('click', function () {
            const feedId = this.getAttribute('data-id');
            const parent = this.closest('.feed-container'); // Wrap your entire feed div with class feed-container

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


