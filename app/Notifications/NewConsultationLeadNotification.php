<?php

namespace App\Notifications;

use App\Models\ConsultationLead;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewConsultationLeadNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ConsultationLead $lead
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $snapshot = $this->lead->profile_snapshot ?? [];
        $clientName = $snapshot['full_name'] ?? $this->lead->client?->full_name ?? 'A client';
        $country = $snapshot['target_country'] ?? $snapshot['preferred_country'] ?? 'abroad';
        $roleLabel = $this->lead->client_type->value === 'STUDENT' ? 'Student' : 'Worker';

        return [
            'lead_id' => $this->lead->lead_id,
            'title' => "New {$roleLabel} Consultation Request",
            'message' => "{$clientName} requested a consultation for {$country}.",
            'lead_status' => $this->lead->status->value,
        ];
    }
}
