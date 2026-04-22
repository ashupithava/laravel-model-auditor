{{-- resources/views/components/history.blade.php --}}
<div class="auditor-history">
    @if($audits->isEmpty())
        <p class="auditor-empty">No audit history found for this record.</p>
    @else
        <table class="auditor-table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Changed Fields</th>
                    @if($showUser) <th>User</th> @endif
                    @if($showReason) <th>Reason</th> @endif
                    @if($showIp) <th>IP Address</th> @endif
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audits as $audit)
                    <tr>
                        <td>
                            <span class="auditor-badge auditor-badge--{{ $audit->event }}">
                                {{ ucfirst($audit->event) }}
                            </span>
                        </td>
                        <td>
                            @foreach($audit->diff() as $field => $change)
                                <div class="auditor-diff">
                                    <span class="auditor-field">{{ $field }}</span>
                                    <span class="auditor-old">{{ $change['old'] ?? '—' }}</span>
                                    <span class="auditor-arrow">→</span>
                                    <span class="auditor-new">{{ $change['new'] ?? '—' }}</span>
                                </div>
                            @endforeach
                        </td>
                        @if($showUser)
                            <td>{{ $audit->user?->name ?? 'System' }}</td>
                        @endif
                        @if($showReason)
                            <td>{{ $audit->reason ?? '—' }}</td>
                        @endif
                        @if($showIp)
                            <td>{{ $audit->ip_address ?? '—' }}</td>
                        @endif
                        <td>{{ $audit->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="auditor-pagination">
            {{ $audits->links() }}
        </div>
    @endif
</div>
