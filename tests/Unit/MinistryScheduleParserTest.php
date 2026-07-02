<?php

namespace Tests\Unit;

use App\Services\MinistryScheduleParser;
use Carbon\Carbon;
use Tests\TestCase;

class MinistryScheduleParserTest extends TestCase
{
    protected MinistryScheduleParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new MinistryScheduleParser;
    }

    /**
     * Test parsing days and times from flexible Spanish schedule text.
     */
    public function test_it_parses_days_and_times_correctly(): void
    {
        // Case 1: Multiple days and times range
        $result = $this->parser->parse('martes y viernes de 10:00 a 12:00');
        $this->assertEquals(['Tuesday', 'Friday'], $result['days']);
        $this->assertEquals('10:00:00', $result['start_time']);
        $this->assertEquals('12:00:00', $result['end_time']);

        // Case 2: Single day and single time
        $result2 = $this->parser->parse('todos los domingos a las 10:00');
        $this->assertEquals(['Sunday'], $result2['days']);
        $this->assertEquals('10:00:00', $result2['start_time']);
        $this->assertNull($result2['end_time']);

        // Case 3: Other days with accents and without accents
        $result3 = $this->parser->parse('Sábado y Miércoles a las 19:30');
        $this->assertEquals(['Wednesday', 'Saturday'], $result3['days']);
        $this->assertEquals('19:30:00', $result3['start_time']);
        $this->assertNull($result3['end_time']);

        // Case 4: No days and no times
        $result4 = $this->parser->parse('pronto informaremos los horarios');
        $this->assertEmpty($result4['days']);
        $this->assertNull($result4['start_time']);
        $this->assertNull($result4['end_time']);
    }

    /**
     * Test calculating next occurrence when $from is before the event on the same day.
     */
    public function test_next_occurrence_before_event_on_same_day(): void
    {
        // If today is Tuesday (e.g., 2026-06-30) at 08:00:00
        $from = Carbon::parse('2026-06-30 08:00:00'); // Tuesday
        $schedule = 'martes de 10:00 a 12:00';

        $next = $this->parser->getNextOccurrence($schedule, $from);

        $this->assertNotNull($next);
        $this->assertEquals('2026-06-30 10:00:00', $next->format('Y-m-d H:i:s'));
    }

    /**
     * Test calculating next occurrence when $from is during the event on the same day.
     */
    public function test_next_occurrence_during_event_on_same_day(): void
    {
        // If today is Tuesday (e.g., 2026-06-30) at 11:00:00
        $from = Carbon::parse('2026-06-30 11:00:00'); // Tuesday
        $schedule = 'martes de 10:00 a 12:00';

        $next = $this->parser->getNextOccurrence($schedule, $from);

        $this->assertNotNull($next);
        $this->assertEquals('2026-06-30 10:00:00', $next->format('Y-m-d H:i:s'));
    }

    /**
     * Test calculating next occurrence when $from is after the event on the same day.
     */
    public function test_next_occurrence_after_event_on_same_day(): void
    {
        // If today is Tuesday (e.g., 2026-06-30) at 13:00:00 (event ended at 12:00:00)
        $from = Carbon::parse('2026-06-30 13:00:00'); // Tuesday
        $schedule = 'martes de 10:00 a 12:00';

        $next = $this->parser->getNextOccurrence($schedule, $from);

        $this->assertNotNull($next);
        // Next occurrence should be next Tuesday (2026-07-07)
        $this->assertEquals('2026-07-07 10:00:00', $next->format('Y-m-d H:i:s'));
    }

    /**
     * Test next occurrence for multiple days in schedule.
     */
    public function test_next_occurrence_with_multiple_days(): void
    {
        // If today is Thursday (2026-07-02) at 15:00:00
        // Schedule is Tuesday and Friday de 10:00 a 12:00
        // Next occurrence should be Friday (2026-07-03)
        $from = Carbon::parse('2026-07-02 15:00:00'); // Thursday
        $schedule = 'martes y viernes de 10:00 a 12:00';

        $next = $this->parser->getNextOccurrence($schedule, $from);

        $this->assertNotNull($next);
        $this->assertEquals('2026-07-03 10:00:00', $next->format('Y-m-d H:i:s'));

        // If from Thursday we move past Friday 12:00 (e.g., Friday at 13:00)
        // Next occurrence should be next Tuesday (2026-07-07)
        $fromFridayAfternoon = Carbon::parse('2026-07-03 13:00:00');
        $nextTuesday = $this->parser->getNextOccurrence($schedule, $fromFridayAfternoon);

        $this->assertNotNull($nextTuesday);
        $this->assertEquals('2026-07-07 10:00:00', $nextTuesday->format('Y-m-d H:i:s'));
    }

    /**
     * Test returning null for invalid/empty schedules.
     */
    public function test_returns_null_for_invalid_schedules(): void
    {
        $this->assertNull($this->parser->getNextOccurrence('', Carbon::now()));
        $this->assertNull($this->parser->getNextOccurrence(null, Carbon::now()));
        $this->assertNull($this->parser->getNextOccurrence('pronto anunciamos', Carbon::now()));
    }
}
