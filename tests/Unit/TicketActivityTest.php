<?php

namespace Tests\Unit;

use App\Models\TicketActivity;
use App\Models\TicketPhoto;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase;

class TicketActivityTest extends TestCase
{
    public function test_activity_with_associated_photos_is_detected_as_a_photo_activity(): void
    {
        $activity = new TicketActivity();
        $activity->setRelation('photos', new Collection([new TicketPhoto()]));

        $this->assertTrue($activity->hasPhotos());
    }

    public function test_activity_without_associated_photos_is_not_detected_as_a_photo_activity(): void
    {
        $activity = new TicketActivity();
        $activity->setRelation('photos', new Collection());

        $this->assertFalse($activity->hasPhotos());
    }
}
