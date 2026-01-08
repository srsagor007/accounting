<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">Notifications</h3>
    </div>
    <div class="block-content">
        <table class="table table-striped table-borderless table-vcenter push">
            <tbody>
                @foreach ($notifications as $notif)

                @php
                    $notif_data = $notif['data'];
                    $notif_type = $notif['type'];
                    $link = '#';

                    $notif_data['name'] = !isset($notif_data['name']) ? '' : $notif_data['name'];

                    if (in_array($notif_type, [
                        'App\Notifications\ClientEntryNotification',
                        'App\Notifications\ClientAssignNotification',
                    ])) {
                        $link = route('clients.index');
                    }

                    if ( $notif_type == 'App\Notifications\ClinicalSessionCreated' ) {
                        $link = route('session-invitations.index');
                    }

                    if ( $notif_type == 'App\Notifications\CommonNotification' ) {
                        if ( in_array($notif_data['name'], [
                            'session-cancel-notification',
                            'clinical-session-confirmation',
                            'clinical-session-delete',
                            'clinical-session-update',
                        ]) ) {
                            $link = route('clinical-sessions.index');
                        }

                    }
                    if ($notif_data['name'] == 'session-invitation-response') {
                        $link = route('session-invitations.index');
                    }

                    if ($notif_data['name'] == 'session-additional-fee-request') {
                        $link = route('additional-fees.index');
                    }

                    if ($notif_data['name'] == 'session-additional-fee-request-response') {
                        $link = route('clinical-sessions.index');
                    }

                    if ($notif_data['name'] == 'session-discount-request') {
                        $link = route('session-discounts.index');
                    }

                    if ($notif_data['name'] == 'session-discount-request-response') {
                        $link = route('clinical-sessions.index');
                    }

                    if ($notif_data['name'] == 'non-clinical-session-confirmation') {
                        $link = route('non-clinical-sessions.index');
                    }

                    if ($notif_data['name'] == 'supervision-update') {
                        $link = route('non-clinical-sessions.index');
                    }

                    if ( in_array($notif_data['name'], [
                        'client-clinician-assign-request',
                        'client-clinician-release-request',
                        'client-clinician-handover-request',

                        'client-clinician-assign-request-approval',
                        'client-clinician-release-request-approval',
                        'client-clinician-handover-request-approval',
                    ]) ) {
                        $link = route('clinician-assigns.index');
                    }
                @endphp

                <tr>
                    <td class="text-center" style="width: 70px;">
                        <i class="si si-check fa-2x"></i>
                    </td>
                    <td>
                        <a class="font-w600" href="{{ $link }}">{!! $notif_data['title'] !!}</a>
                        <div class=" mt-1">{{ $notif_data['text'] }}</div>
                        <span class="font-size-sm text-muted mt-1"><em>{{ date('d M - Y, h:i a', strtotime($notif['created_at'])) }} </em></span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-center mb-3">
            <button type="button" wire:click.prevent="loadMoreData" class="btn btn-light"><i class="fa fa-arrow-down"></i> Load more ..</button>
        </div>
    </div>
</div>
