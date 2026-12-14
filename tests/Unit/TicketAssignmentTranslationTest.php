<?php

namespace Tests\Unit;

use Tests\TestCase;

class TicketAssignmentTranslationTest extends TestCase
{
    public function test_ticket_assignment_translation_includes_technician_names(): void
    {
        $this->assertSame(
            'Tiket ditugaskan kepada: Rina, Budi',
            __('messages.ticket_assigned_to', ['technicians' => 'Rina, Budi'], 'id')
        );

        $this->assertSame(
            'Ticket assigned to: Rina, Budi',
            __('messages.ticket_assigned_to', ['technicians' => 'Rina, Budi'], 'en')
        );
    }
}
