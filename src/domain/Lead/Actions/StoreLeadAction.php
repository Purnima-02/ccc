<?php

namespace Domain\Lead\Actions;

use Domain\Lead\Data\LeadData;
use Domain\Lead\Models\Lead;
use Domain\Notification\Actions\StoreNotificationAction;
use Domain\Notification\Data\NotificationData;

class StoreLeadAction
{
    public function execute(
        LeadData $leadData,
        Lead $lead = new Lead()
    ): Lead {

        $lead->forceFill([
            'title' => $leadData->title,
            'type' => $leadData->type,
            'status' => $leadData->status,
            'description' => $leadData->description,
            'is_active' => true,
            'user_id' => auth()->user()->id,
            'modified_by' => auth()->user()->id,
            'added_by' => auth()->user()->id,
        ]);

        $lead->save();

        $lead->refresh();

        return $lead;
    }
}
