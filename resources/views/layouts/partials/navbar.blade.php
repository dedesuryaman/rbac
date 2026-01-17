<li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>
        <span class="badge badge-warning navbar-badge">{{ $notifications->count() }}</span>
    </a>
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <span class="dropdown-item dropdown-header">{{ $notifications->count() }} Notifications</span>
        <div class="dropdown-divider"></div>

        @foreach($groupSummary as $group)
            <a href="{{ $group['url'] }}" class="dropdown-item">
                <i class="{{ $group['icon'] }} mr-2"></i> {{ $group['label'] }}
                <span class="float-right text-muted text-sm">{{ $group['latest'] }}</span>
            </a>
            <div class="dropdown-divider"></div>
        @endforeach

        <a href="{{ route('notifications.index') }}" class="dropdown-item dropdown-footer">See All Notifications</a>
    </div>
</li>
