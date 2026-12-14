<?php

declare(strict_types=1);

/*
 * This file is part of the Modelflow AI package.
 *
 * (c) Johannes Wachter <johannes@sulu.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace ModelflowAi\MistralAdapter\Chat;

/**
 * The hybrid models take a switch, `high` returns a thinking chunk before the answer and `none`
 * leaves it out. Mistral Large 4 cannot switch thinking off and takes a graded scale from `low` to `high`.
 *
 * @see https://docs.mistral.ai/capabilities/reasoning
 */
enum ReasoningEffortEnum: string
{
    case NONE = 'none';
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
}
