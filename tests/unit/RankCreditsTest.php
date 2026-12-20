<?php

namespace ErnestDefoe\StoryChain\Tests\unit;

use ErnestDefoe\StoryChain\Api\ShowController;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RankCreditsTest extends TestCase
{
    #[Test]
    public function most_lines_come_first(): void
    {
        $this->assertSame([[4, 9], [2, 5], [7, 1]], ShowController::rankCredits([[7, 1], [2, 5], [4, 9]]));
    }

    #[Test]
    public function a_tie_on_line_count_goes_to_the_lower_user_id(): void
    {
        $this->assertSame(
            [[1, 7], [3, 7], [5, 2], [9, 2], [4, 1]],
            ShowController::rankCredits([[5, 2], [3, 7], [9, 2], [1, 7], [4, 1]])
        );
    }

    #[Test]
    public function no_credits_stay_empty(): void
    {
        $this->assertSame([], ShowController::rankCredits([]));
    }
}
