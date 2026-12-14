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
 * Request surface differences between the hybrid models, which answer with a thinking chunk when
 * asked to, Mistral Large 4, which cannot switch thinking off, and the rest of the Mistral catalog.
 *
 * @see https://docs.mistral.ai/capabilities/reasoning
 */
final class ModelCapabilities
{
    /**
     * The levels each model accepts for `reasoning_effort`, the others reject the parameter.
     * Listed one by one on purpose: the snapshots released before a family became hybrid share its
     * name, so matching the family as a prefix would send the parameter to models that refuse it.
     * Mistral Large 4 cannot switch thinking off, `none` is a 400 there.
     *
     * @var array<string, list<ReasoningEffortEnum>>
     */
    private const REASONING_EFFORT_LEVELS = [
        'mistral-small-latest' => [ReasoningEffortEnum::NONE, ReasoningEffortEnum::HIGH],
        'mistral-medium-latest' => [ReasoningEffortEnum::NONE, ReasoningEffortEnum::HIGH],
        'mistral-medium-3-5' => [ReasoningEffortEnum::NONE, ReasoningEffortEnum::HIGH],
        'mistral-medium-2604' => [ReasoningEffortEnum::NONE, ReasoningEffortEnum::HIGH],
        'mistral-small-2603' => [ReasoningEffortEnum::NONE, ReasoningEffortEnum::HIGH],
        'mistral-large-4' => [ReasoningEffortEnum::LOW, ReasoningEffortEnum::MEDIUM, ReasoningEffortEnum::HIGH],
        'mistral-large-4-0' => [ReasoningEffortEnum::LOW, ReasoningEffortEnum::MEDIUM, ReasoningEffortEnum::HIGH],
    ];

    public static function supportsReasoningEffort(string $model): bool
    {
        return \array_key_exists($model, self::REASONING_EFFORT_LEVELS);
    }

    public static function supportsReasoningEffortLevel(string $model, ReasoningEffortEnum $effort): bool
    {
        return \in_array($effort, self::REASONING_EFFORT_LEVELS[$model] ?? [], true);
    }

    /**
     * Thinking is off unless a request asks for it, but only a model that can be switched off
     * is told so. The others keep the level Mistral picks.
     */
    public static function defaultReasoningEffort(string $model): ?ReasoningEffortEnum
    {
        return self::supportsReasoningEffortLevel($model, ReasoningEffortEnum::NONE) ? ReasoningEffortEnum::NONE : null;
    }
}
