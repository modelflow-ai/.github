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

use ModelflowAi\Chat\Request\AIChatMessageCollection;
use ModelflowAi\Chat\Request\AIChatRequest;
use ModelflowAi\Chat\Request\Message\AIChatMessage;
use ModelflowAi\Chat\Request\Message\AIChatMessageRoleEnum;
use ModelflowAi\DecisionTree\Criteria\CriteriaCollection;
use ModelflowAi\Mistral\ClientInterface;
use ModelflowAi\Mistral\Model;
use ModelflowAi\Mistral\Resources\ChatInterface;
use ModelflowAi\MistralAdapter\Chat\MistralChatAdapter;
use ModelflowAi\MistralAdapter\Chat\MistralChatAdapterFactory;
use ModelflowAi\MistralAdapter\Chat\ReasoningEffortEnum;
use PHPUnit\Framework\TestCase;
use Prophecy\Argument;
use Prophecy\PhpUnit\ProphecyTrait;

class MistralChatAdapterFactoryTest extends TestCase
{
    use ProphecyTrait;

    public function testCreateChatAdapter(): void
    {
        $client = $this->prophesize(ClientInterface::class);

        $factory = new MistralChatAdapterFactory($client->reveal());

        $adapter = $factory->createChatAdapter([
            'model' => Model::MEDIUM->value,
            'image_to_text' => true,
            'functions' => true,
            'priority' => 0,
        ]);
        $this->assertInstanceOf(MistralChatAdapter::class, $adapter);
    }

    public function testCreateChatAdapterWithTheReasoningEffortOfTheAdapter(): void
    {
        $chat = $this->prophesize(ChatInterface::class);
        $client = $this->prophesize(ClientInterface::class);
        $client->chat()->willReturn($chat->reveal());

        $chat->create(Argument::that(static fn (array $parameters): bool => 'medium' === ($parameters['reasoning_effort'] ?? null)))
            ->shouldBeCalledOnce()
            ->willThrow(new \RuntimeException('stop'));

        $factory = new MistralChatAdapterFactory($client->reveal(), ReasoningEffortEnum::HIGH);
        $adapter = $factory->createChatAdapter([
            'model' => 'mistral-large-4-0',
            'reasoning_effort' => 'medium',
        ]);

        $this->expectException(\RuntimeException::class);
        $adapter->handleRequest(new AIChatRequest(
            new AIChatMessageCollection(new AIChatMessage(AIChatMessageRoleEnum::USER, 'some text')),
            new CriteriaCollection(),
            [],
            [],
            [],
            static fn () => null,
        ));
    }
}
