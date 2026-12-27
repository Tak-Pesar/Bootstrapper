[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / composeMessageWithAI

# messages.composeMessageWithAI

Invokes telegram's AI Editor that can translate, transform, fixup and/or emojify your message in a number of different ways, privately powered by Cocoon, see here for more info!

```tl
messages.composeMessageWithAI#daecc589 flags:# proofread:flags.0?true emojify:flags.3?true text:TextWithEntities translate_to_lang:flags.1?string tone:flags.2?InputAiComposeTone = messages.ComposedMessageWithAI;
```

* ID : `#daecc589`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.composeMessageWithAI/](https://tl.liveproto.dev/method/messages.composeMessageWithAI/)
* Telegram docs : [core.telegram.org/method/messages.composeMessageWithAI](https://core.telegram.org/method/messages.composeMessageWithAI)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `proofread` | `true` | Flag `flags.0` | If set, proofreads and fixes mistakes in the message |
| `emojify` | `true` | Flag `flags.3` | If set, adds emojis to the message |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The message |
| `translate_to_lang` | `string` | Optional `flags.1` | If set, translates the message to the specified language |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Optional `flags.2` | If set, rephrases the message using the specified AI composer tone |

## Result

[`messages.ComposedMessageWithAI`](../../type/messages.ComposedMessageWithAI/README.md)

Constructors that can be returned : [`messages.composedMessageWithAI`](../../constructor/messages.composedMessageWithAI/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `AICOMPOSE_FLOOD_PREMIUM` | You've reached the daily limit of AI text transformations, upgrade to Telegram Premium to get 50x times more AI text transformations per day! |
| 500 | `AICOMPOSE_TIMEOUT` | A timeout occurred while composing the message |
| 400 | `AI_COMPOSE_TASK_MISSING` | No AI task was specified. The caller must provide at least one of: proofread, translate (with a target language), tone, or emojify |
| 400 | `MESSAGE_EMPTY` | The provided message is empty |

## Related

[`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Added
