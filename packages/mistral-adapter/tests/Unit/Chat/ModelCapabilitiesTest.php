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

namespace ModelflowAi\MistralAdapter\Tests\Unit\Chat;

use ModelflowAi\MistralAdapter\Chat\ModelCapabilities;
use ModelflowAi\MistralAdapter\Chat\ReasoningEffortEnum;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ModelCapabilitiesTest extends TestCase
{
    /**
     * @return \Generator<string, array{0: string, 1: bool}>
     */
    public static function reasoningEffortProvider(): \Generator
    {
        yield 'mistral-small-latest' => ['mistral-small-latest', true];
        yield 'mistral-medium-latest' => ['mistral-medium-latest', true];
        yield 'mistral-medium-3-5' => ['mistral-medium-3-5', true];
        yield 'mistral-medium-2604' => ['mistral-medium-2604', true];
        yield 'mistral-small-2603' => ['mistral-small-2603', true];
        yield 'mistral-large-4' => ['mistral-large-4', true];
        yield 'mistral-large-4-0' => ['mistral-large-4-0', true];
        yield 'mistral-large-latest' => ['mistral-large-latest', false];
        yield 'mistral-tiny' => ['mistral-tiny', false];
        yield 'a snapshot from before the family became hybrid' => ['mistral-medium-2508', false];
        yield 'zai-glm-5-2' => ['zai-glm-5-2', false];
    }

    #[DataProvider('reasoningEffortProvider')]
    public function testSupportsReasoningEffort(string $model, bool $expected): void
    {
        $this->assertSame($expected, ModelCapabilities::supportsReasoningEffort($model));
    }

    /**
     * @return \Generator<string, array{0: string, 1: ReasoningEffortEnum, 2: bool}>
     */
    public static function levelProvider(): \Generator
    {
        yield 'a hybrid model can be switched off' => ['mistral-medium-3-5', ReasoningEffortEnum::NONE, true];
        yield 'a hybrid model takes high' => ['mistral-medium-3-5', ReasoningEffortEnum::HIGH, true];
        yield 'the dated medium snapshot can be switched off' => ['mistral-medium-2604', ReasoningEffortEnum::NONE, true];
        yield 'the dated small snapshot takes high' => ['mistral-small-2603', ReasoningEffortEnum::HIGH, true];
        yield 'the dated small snapshot has no low' => ['mistral-small-2603', ReasoningEffortEnum::LOW, false];
        yield 'large 4 takes low' => ['mistral-large-4-0', ReasoningEffortEnum::LOW, true];
        yield 'large 4 takes medium' => ['mistral-large-4-0', ReasoningEffortEnum::MEDIUM, true];
        yield 'large 4 takes high' => ['mistral-large-4', ReasoningEffortEnum::HIGH, true];
        yield 'large 4 cannot be switched off' => ['mistral-large-4-0', ReasoningEffortEnum::NONE, false];
        yield 'a model without the parameter' => ['mistral-large-latest', ReasoningEffortEnum::LOW, false];
    }

    #[DataProvider('levelProvider')]
    public function testSupportsReasoningEffortLevel(string $model, ReasoningEffortEnum $effort, bool $expected): void
    {
        $this->assertSame($expected, ModelCapabilities::supportsReasoningEffortLevel($model, $effort));
    }

    public function testDefaultReasoningEffort(): void
    {
        $this->assertSame(ReasoningEffortEnum::NONE, ModelCapabilities::defaultReasoningEffort('mistral-medium-3-5'));
        $this->assertNull(ModelCapabilities::defaultReasoningEffort('mistral-large-4-0'));
        $this->assertNull(ModelCapabilities::defaultReasoningEffort('mistral-large-latest'));
    }
}
