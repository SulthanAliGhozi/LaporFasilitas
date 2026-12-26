<?php

namespace App\Filament\Technician\Resources\AssignedTickets\Pages;

use App\Filament\Technician\Resources\AssignedTickets\AssignedTicketResource;
use Filament\Resources\Pages\ViewRecord;

class ViewAssignedTicket extends ViewRecord
{
    protected static string $resource = AssignedTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            AssignedTicketResource::laporPenangananAction(),
        ];
    }
}
