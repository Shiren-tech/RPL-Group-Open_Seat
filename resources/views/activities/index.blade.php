@extends('layout.app')

@section('title', 'Activities - OpenSeat')

@push('styles')
<style>
    .activities-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 20px;
        margin: 15px 0 30px;
    }
    .activities-header h1 {
        font-size: 34px;
        margin: 10px 0 6px;
    }
    .activities-header p {
        color: #718071;
        font-size: 14px;
    }
    .activities-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 28px;
    }
    .activity-badge-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }
    .activity-status-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        background: #E6F0DC;
        color: #244B35;
    }
    .activity-status-pill.past {
        background: #ECEEE9;
        color: #718071;
    }
    .activity-card-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .activity-card-body h3 {
        font-size: 18px;
        margin: 4px 0 10px;
    }
    .activity-card-body p {
        color: #718071;
        font-size: 13px;
        line-height: 1.65;
        flex: 1;
    }
    .activity-info-list {
        margin: 16px 0;
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        color: #568B55;
        font-weight: 500;
    }
    .activity-empty {
        grid-column: 1 / -1;
        background: #FFFFFF;
        border: 1px solid #E2E9DC;
        border-radius: 16px;
        padding: 45px 25px;
        text-align: center;
        color: #718071;
    }
</style>
@endpush

@section('content')
    <section class="activities-header">
        <div>
            <span class="eyebrow">COMMUNITY ADVENTURES</span>
            <h1>Explore Activities</h1>
            <p>Browse upcoming activities hosted by the OpenSeat community and claim your seat.</p>
        </div>

        @auth
            <a href="{{ route('activities.create') }}" class="primary-button">+ Create Activity</a>
        @else
            <a href="{{ route('login') }}" class="primary-button">Sign In to Host</a>
        @endauth
    </section>

    <section class="activities-toolbar">
        <form id="activityFilterForm" class="filters" method="GET" action="{{ route('activities.index') }}">
            <input
                type="text"
                id="activitySearchInput"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search title or location..."
            >
            <select id="activityCategoryFilter" name="category">
                <option value="All">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </form>

        <div id="activityCountLabel" style="font-size:13px; color:#718071; font-weight:600;">
            Showing {{ $activities->count() }} {{ \Illuminate\Support\Str::plural('activity', $activities->count()) }}
        </div>
    </section>

    <section class="quest-grid" id="activitiesGrid">
        @forelse ($activities as $activity)
            @php
                $isUpcoming = \Carbon\Carbon::parse($activity->date)->isToday() || \Carbon\Carbon::parse($activity->date)->isFuture();
            @endphp
            <article class="quest-card">
                <div class="activity-card-body">
                    <div class="activity-badge-row">
                        <span class="quest-category">{{ strtoupper($activity->category) }}</span>
                        <span class="activity-status-pill {{ $isUpcoming ? '' : 'past' }}">
                            {{ $isUpcoming ? 'Upcoming' : 'Past' }}
                        </span>
                    </div>

                    <h3>{{ $activity->title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($activity->description, 110) }}</p>

                    <div class="activity-info-list">
                        <span>📍 {{ $activity->location }}</span>
                        <span>📅 {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }} · {{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}</span>
                        <span>👤 Host: {{ $activity->user->name ?? 'Community Member' }}</span>
                        <span>👥 {{ $activity->participants_count ?? 0 }} {{ \Illuminate\Support\Str::plural('participant', $activity->participants_count ?? 0) }}</span>
                    </div>

                    <div class="quest-actions">
                        <a href="{{ route('activities.show', $activity->activity_id) }}" class="primary-button" style="width:100%; text-align:center;">
                            View Details →
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="activity-empty">
                <h3 style="color:#244B35; margin-bottom:8px;">No activities found</h3>
                <p>Try adjusting your search or create the first community activity.</p>
            </div>
        @endforelse
    </section>
@endsection

@push('scripts')
<script>
(function () {
    const searchInput = document.getElementById('activitySearchInput');
    const categoryFilter = document.getElementById('activityCategoryFilter');
    const grid = document.getElementById('activitiesGrid');
    const countLabel = document.getElementById('activityCountLabel');
    const filterForm = document.getElementById('activityFilterForm');

    if (!searchInput || !categoryFilter || !grid) return;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function formatDate(dateStr) {
        const date = new Date(dateStr);
        if (isNaN(date.getTime())) return escapeHtml(dateStr);
        return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function isUpcoming(dateStr) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const target = new Date(dateStr);
        return target >= today;
    }

    async function fetchFilteredActivities() {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (categoryFilter.value && categoryFilter.value !== 'All') params.set('category', categoryFilter.value);

        try {
            const response = await fetch(`/api/activities?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) return;
            const data = await response.json();
            renderActivities(data.activities || []);
        } catch (err) {
            console.error('Failed to filter activities:', err);
        }
    }

    function renderActivities(activities) {
        countLabel.textContent = `Showing ${activities.length} ${activities.length === 1 ? 'activity' : 'activities'}`;

        if (activities.length === 0) {
            grid.innerHTML = `
                <div class="activity-empty">
                    <h3 style="color:#244B35; margin-bottom:8px;">No activities found</h3>
                    <p>Try adjusting your search or create the first community activity.</p>
                </div>`;
            return;
        }

        grid.innerHTML = activities.map(activity => {
            const upcoming = isUpcoming(activity.date);
            const desc = (activity.description || '').slice(0, 110) + ((activity.description || '').length > 110 ? '...' : '');
            const count = Number(activity.participants_count || 0);
            const hostName = activity.user ? activity.user.name : 'Community Member';
            const timeShort = (activity.time || '').slice(0, 5);

            return `
                <article class="quest-card">
                    <div class="activity-card-body">
                        <div class="activity-badge-row">
                            <span class="quest-category">${escapeHtml((activity.category || '').toUpperCase())}</span>
                            <span class="activity-status-pill ${upcoming ? '' : 'past'}">
                                ${upcoming ? 'Upcoming' : 'Past'}
                            </span>
                        </div>
                        <h3>${escapeHtml(activity.title)}</h3>
                        <p>${escapeHtml(desc)}</p>
                        <div class="activity-info-list">
                            <span>📍 ${escapeHtml(activity.location)}</span>
                            <span>📅 ${formatDate(activity.date)} · ${escapeHtml(timeShort)}</span>
                            <span>👤 Host: ${escapeHtml(hostName)}</span>
                            <span>👥 ${count} ${count === 1 ? 'participant' : 'participants'}</span>
                        </div>
                        <div class="quest-actions">
                            <a href="/activities/${activity.activity_id}" class="primary-button" style="width:100%; text-align:center;">
                                View Details →
                            </a>
                        </div>
                    </div>
                </article>`;
        }).join('');
    }

    let debounceTimer;
    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchFilteredActivities, 250);
    });
    categoryFilter.addEventListener('change', fetchFilteredActivities);
    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchFilteredActivities();
    });
})();
</script>
@endpush
