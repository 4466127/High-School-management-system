<?php

namespace Tests\Unit;

use App\Support\SchoolNumber;
use PHPUnit\Framework\TestCase;

class SchoolNumberTest extends TestCase
{
    public function test_year_prefix_is_last_three_digits(): void
    {
        $this->assertSame('405', SchoolNumber::yearPrefix(1405));
        $this->assertSame('400', SchoolNumber::yearPrefix(1400));
        $this->assertSame('399', SchoolNumber::yearPrefix(1399));
    }

    public function test_first_number_of_a_year_starts_from_one(): void
    {
        $this->assertSame('405001', SchoolNumber::next([], '405', SchoolNumber::STUDENT_WIDTH));
        $this->assertSame('40501', SchoolNumber::next([], '405', SchoolNumber::STAFF_WIDTH));
    }

    public function test_next_ignores_other_years_and_old_serial_numbers(): void
    {
        $existing = ['405001', '405007', '404099', '1001', '4050', 'A-17', '406001'];

        $this->assertSame('405008', SchoolNumber::next($existing, '405', 3));
        $this->assertSame('404100', SchoolNumber::next($existing, '404', 3));
        $this->assertSame('403001', SchoolNumber::next($existing, '403', 3));
    }

    public function test_serial_grows_past_its_width_without_repeating(): void
    {
        $this->assertSame('4051000', SchoolNumber::next(['405999'], '405', 3));
        $this->assertSame('4051001', SchoolNumber::next(['405999', '4051000'], '405', 3));
        $this->assertSame('405100', SchoolNumber::next(['40599'], '405', 2));
    }

    public function test_plain_serial_and_unknown_setting(): void
    {
        $this->assertSame('1', SchoolNumber::nextSerial(null));
        $this->assertSame('1026', SchoolNumber::nextSerial(1025));
        $this->assertSame(SchoolNumber::YEARLY, SchoolNumber::format(null));
        $this->assertSame(SchoolNumber::YEARLY, SchoolNumber::format('anything'));
        $this->assertSame(SchoolNumber::SERIAL, SchoolNumber::format('serial'));
    }
}
