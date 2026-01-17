@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">
    <div class="card card-primary card-outline">
        <div class="card-header p-2">
            <h3 class="card-title">Notifications</h3>
        </div>

        <div class="card-body p-2">
            @if(auth()->user()->notifications->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach(auth()->user()->notifications->sortByDesc('created_at') as $notification)
                        <li class="list-group-item d-flex justify-content-between align-items-center {{ $notification->read_at ? '' : 'font-weight-bold' }}">
                            <div>
                                {{ $notification->data['message'] ?? 'New Notification' }}
                                <br>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>

                            @if(!$notification->read_at)
                                <button class="btn btn-sm btn-success btn-mark-read" data-id="{{ $notification->id }}">
                                    Mark as Read
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-center text-muted mb-0">No notifications.</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // SweetAlert mark as read
    document.querySelectorAll('.btn-mark-read').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;

            Swal.fire({
                title: 'Mark this notification as read?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if(result.isConfirmed) {
                    // Submit via POST dynamically
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/notifications/${id}/read`;
                    form.innerHTML = `
                        @csrf
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });

  
});
</script>
@endpush
