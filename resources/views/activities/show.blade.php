@extends('layout.app')

@section('title', $activity->title . ' - OpenSeat')

@push('styles')
<style>
    .detail-breadcrumb {
        margin: 10px 0 20px;
        font-size: 13px;
        color: #718071;
    }
    .detail-breadcrumb a {
        color: #568B55;
        font-weight: 600;
    }
    .detail-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        align-items: start;
    }
    .detail-card {
        background: #FFFFFF;
        border: 1px solid #E2E9DC;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }
    .detail-card h1 {
        font-size: 32px;
        margin: 10px 0 14px;
    }
    .detail-description {
        color: #4D5E51;
        font-size: 15px;
        line-height: 1.75;
        margin-bottom: 24px;
        white-space: pre-line;
    }
    .detail-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        padding: 20px;
        background: #F5F8F0;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    .detail-meta-item strong {
        display: block;
        font-size: 11px;
        color: #568B55;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .detail-meta-item span {
        font-size: 14px;
        color: #244B35;
        font-weight: 600;
    }
    .participant-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 16px;
    }
    .participant-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        background: #F5F8F0;
        border-radius: 10px;
        font-size: 14px;
    }
    .participant-status {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        background: #E6F0DC;
        color: #244B35;
        text-transform: capitalize;
    }
    .leave-button {
        width: 100%;
        padding: 14px 23px;
        border-radius: 8px;
        background: #FFF0E8;
        color: #B45335;
        border: 1px solid #F0D0C1;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .leave-button:hover {
        background: #FDE2D5;
    }
    .inline-feedback {
        margin-top: 12px;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
        display: none;
    }
    .inline-feedback.success {
        display: block;
        background: #E6F0DC;
        color: #244B35;
    }
    .inline-feedback.error {
        display: block;
        background: #FCECEC;
        color: #A33B3B;
    }
    .report-form select,
    .report-form textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #DCE6D6;
        border-radius: 8px;
        background: #FFFFFF;
        color: #244B35;
        font-size: 13px;
        font-family: inherit;
    }
    @media (max-width: 850px) {
        .detail-layout { grid-template-columns: 1fr; }
        .detail-meta-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="detail-breadcrumb">
        <a href="{{ route('activities.index') }}">← Back to Activities</a>
    </div>

    <div class="detail-layout">
        <!-- LEFT COLUMN: ACTIVITY INFO & PARTICIPANTS -->
        <div>
            <section class="detail-card">
                <span class="eyebrow">{{ strtoupper($activity->category) }}</span>
                <h1>{{ $activity->title }}</h1>
                <p class="detail-description">{{ $activity->description }}</p>

                <div class="detail-meta-grid">
                    <div class="detail-meta-item">
                        <strong>Date & Time</strong>
                        <span>{{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }} · {{ \Carbon\Carbon::parse($activity->time)->format('H:i') }}</span>
                    </div>
                    <div class="detail-meta-item">
                        <strong>Location</strong>
                        <span>{{ $activity->location }}</span>
                    </div>
                    <div class="detail-meta-item">
                        <strong>Benefits</strong>
                        <span>{{ $activity->benefits }}</span>
                    </div>
                    <div class="detail-meta-item">
                        <strong>Contact Person</strong>
                        <span>{{ $activity->contact_person }}</span>
                    </div>
                </div>

                @if ($activity->attachment)
                    <div style="margin-top:16px;">
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($activity->attachment) }}" target="_blank" class="see-more" style="padding:10px 16px; border-radius:8px; font-size:13px; font-weight:600; display:inline-block;">
                            📎 View Attachment
                        </a>
                    </div>
                @endif
            </section>

            <section class="detail-card">
                <span class="eyebrow">COMMUNITY</span>
                <h2 style="margin-top:6px;">Participants (<span id="participantCount">{{ $activity->participants_count }}</span>)</h2>

                <ul class="participant-list" id="participantList">
                    @forelse ($activity->participants as $participant)
                        <li class="participant-item">
                            <div>
                                <strong>{{ $participant->name }}</strong>
                                <span style="color:#718071; font-size:12px;">&#64;{{ $participant->username }}</span>
                            </div>
                            <span class="participant-status">{{ $participant->pivot->status }}</span>
                        </li>
                    @empty
                        <li id="emptyParticipantsMsg" style="color:#718071; font-size:14px;">
                            No participants yet. Be the first to join!
                        </li>
                    @endforelse
                </ul>
            </section>
        </div>

        <!-- RIGHT COLUMN: HOST, JOIN/LEAVE, REPORT -->
        <div>
            <section class="detail-card">
                <span class="eyebrow">HOSTED BY</span>
                <h3 style="margin:8px 0 4px;">{{ $activity->user->name ?? 'Community Member' }}</h3>
                <p style="color:#718071; font-size:13px; margin-bottom:20px;">
                    &#64;{{ $activity->user->username ?? 'host' }}
                    @if (!empty($activity->user->hobby))
                        · Loves {{ $activity->user->hobby }}
                    @endif
                </p>

                @auth
                    <div id="participationControls">
                        <button
                            type="button"
                            id="joinActivityBtn"
                            class="primary-button"
                            style="width:100%;"
                            {{ $isParticipant ? 'hidden' : '' }}
                        >
                            Join Activity
                        </button>

                        <button
                            type="button"
                            id="leaveActivityBtn"
                            class="leave-button"
                            {{ $isParticipant ? '' : 'hidden' }}
                        >
                            Leave Activity
                        </button>
                    </div>
                    <div id="participationFeedback" class="inline-feedback"></div>
                @else
                    <a href="{{ route('login') }}" class="primary-button" style="width:100%; text-align:center;">
                        Sign In to Join
                    </a>
                @endauth
            </section>

            @auth
                <section class="detail-card">
                    <span class="eyebrow">SAFETY</span>
                    <h3 style="margin:8px 0 6px;">Report Activity</h3>
                    <p style="color:#718071; font-size:13px; margin-bottom:16px;">
                        See something inappropriate or misleading? Let our team know.
                    </p>

                    <form id="reportActivityForm" class="report-form" action="{{ route('activities.report', $activity->activity_id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="reportReason">Reason</label>
                            <select id="reportReason" name="reason" required>
                                <option value="">Select a reason</option>
                                <option value="Spam or misleading">Spam or misleading</option>
                                <option value="Inappropriate content">Inappropriate content</option>
                                <option value="Safety concern">Safety concern</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="reportDescription">Details</label>
                            <textarea
                                id="reportDescription"
                                name="description"
                                rows="3"
                                placeholder="Provide more context..."
                                required
                            ></textarea>
                        </div>

                        <button type="submit" class="see-more" style="width:100%; padding:12px; border:none; border-radius:8px; font-weight:700; cursor:pointer;">
                            Submit Report
                        </button>
                    </form>
                    <div id="reportFeedback" class="inline-feedback"></div>
                </section>
            @endauth
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const activityId = {{ $activity->activity_id }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const joinBtn = document.getElementById('joinActivityBtn');
    const leaveBtn = document.getElementById('leaveActivityBtn');
    const participationFeedback = document.getElementById('participationFeedback');
    const participantCount = document.getElementById('participantCount');
    const participantList = document.getElementById('participantList');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function showFeedback(el, message, type) {
        if (!el) return;
        el.textContent = message;
        el.className = `inline-feedback ${type}`;
    }

    function renderParticipants(participants, count) {
        if (participantCount) participantCount.textContent = count;
        if (!participantList) return;

        if (!participants || participants.length === 0) {
            participantList.innerHTML = `
                <li id="emptyParticipantsMsg" style="color:#718071; font-size:14px;">
                    No participants yet. Be the first to join!
                </li>`;
            return;
        }

        participantList.innerHTML = participants.map(p => `
            <li class="participant-item">
                <div>
                    <strong>${escapeHtml(p.name)}</strong>
                    <span style="color:#718071; font-size:12px;">@${escapeHtml(p.username)}</span>
                </div>
                <span class="participant-status">${escapeHtml(p.status || 'joined')}</span>
            </li>
        `).join('');
    }

    if (joinBtn) {
        joinBtn.addEventListener('click', async () => {
            joinBtn.disabled = true;
            try {
                const res = await fetch(`/api/activities/${activityId}/join`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (!res.ok) {
                    showFeedback(participationFeedback, data.message || 'Could not join activity.', 'error');
                    return;
                }
                joinBtn.hidden = true;
                if (leaveBtn) leaveBtn.hidden = false;
                renderParticipants(data.participants, data.participants_count);
                showFeedback(participationFeedback, data.message, 'success');
            } catch (err) {
                showFeedback(participationFeedback, 'Network error while joining activity.', 'error');
            } finally {
                joinBtn.disabled = false;
            }
        });
    }

    if (leaveBtn) {
        leaveBtn.addEventListener('click', async () => {
            leaveBtn.disabled = true;
            try {
                const res = await fetch(`/api/activities/${activityId}/leave`, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const data = await res.json();
                if (!res.ok) {
                    showFeedback(participationFeedback, data.message || 'Could not leave activity.', 'error');
                    return;
                }
                leaveBtn.hidden = true;
                if (joinBtn) joinBtn.hidden = false;
                renderParticipants(data.participants, data.participants_count);
                showFeedback(participationFeedback, data.message, 'success');
            } catch (err) {
                showFeedback(participationFeedback, 'Network error while leaving activity.', 'error');
            } finally {
                leaveBtn.disabled = false;
            }
        });
    }

    const reportForm = document.getElementById('reportActivityForm');
    const reportFeedback = document.getElementById('reportFeedback');

    if (reportForm) {
        reportForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const reason = document.getElementById('reportReason').value;
            const description = document.getElementById('reportDescription').value;

            try {
                const res = await fetch(`/api/activities/${activityId}/report`, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ reason, description })
                });
                const data = await res.json();
                if (!res.ok) {
                    showFeedback(reportFeedback, data.message || 'Failed to submit report.', 'error');
                    return;
                }
                reportForm.reset();
                showFeedback(reportFeedback, data.message, 'success');
            } catch (err) {
                showFeedback(reportFeedback, 'Network error while submitting report.', 'error');
            }
        });
    }
})();
</script>
@endpush
