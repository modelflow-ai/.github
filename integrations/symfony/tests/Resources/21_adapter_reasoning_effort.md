# Adapter With A Reasoning Effort

## Configuration

```yaml
modelflow_ai:
    providers:
        custom:
            my_custom_provider:
                chat_factory: "app.my_custom_chat_factory"

    adapters:
        my_custom_model:
            enabled: true
            provider: "my_custom_provider"
            model: "custom-model-1"
            chat: true
            reasoning_effort: "low"
```

## Expects

```yaml
bundles:
    - ModelflowAi\Integration\Symfony\ModelflowAiBundle

services:
    modelflow_ai.chat_request_handler: ~
    modelflow_ai.chat_request_handler.decision_tree: ~
    modelflow_ai.completion_request_handler: ~
    modelflow_ai.completion_request_handler.decision_tree: ~
    modelflow_ai.image_request_handler: ~
    modelflow_ai.image_request_handler.decision_tree: ~
    modelflow_ai.command.chat:
        tags:
            - { name: console.command, command: modelflow-ai:chat }

    modelflow_ai.chat_adapter.my_custom_model.adapter:
        class: ModelflowAi\Chat\Adapter\AIChatAdapterInterface
        factory: ['@app.my_custom_chat_factory', 'createChatAdapter']
    modelflow_ai.chat_adapter.my_custom_model.rule:
        class: ModelflowAi\DecisionTree\DecisionRule
        tags:
            - { name: "modelflow_ai.chat_request_handler.decision_tree.rule" }

aliases:
    ModelflowAi\Chat\AIChatRequestHandlerInterface: modelflow_ai.chat_request_handler
    ModelflowAi\Completion\AICompletionRequestHandlerInterface: modelflow_ai.completion_request_handler
    ModelflowAi\Image\AIImageRequestHandlerInterface: modelflow_ai.image_request_handler
```
