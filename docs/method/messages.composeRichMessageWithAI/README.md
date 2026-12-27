[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / composeRichMessageWithAI

# messages.composeRichMessageWithAI

```tl
messages.composeRichMessageWithAI#8d7ae6af flags:# proofread:flags.0?true emojify:flags.3?true text:flags.4?InputRichMessage translate_to_lang:flags.1?string tone:flags.2?InputAiComposeTone = messages.ComposedRichMessageWithAI;
```

* ID : `#8d7ae6af`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.composeRichMessageWithAI/](https://tl.liveproto.dev/method/messages.composeRichMessageWithAI/)
* Telegram docs : [core.telegram.org/method/messages.composeRichMessageWithAI](https://core.telegram.org/method/messages.composeRichMessageWithAI)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `proofread` | `true` | Flag `flags.0` |  |
| `emojify` | `true` | Flag `flags.3` |  |
| `text` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.4` |  |
| `translate_to_lang` | `string` | Optional `flags.1` |  |
| `tone` | [`InputAiComposeTone`](../../type/InputAiComposeTone/README.md) | Optional `flags.2` |  |

## Result

[`messages.ComposedRichMessageWithAI`](../../type/messages.ComposedRichMessageWithAI/README.md)

Constructors that can be returned : [`messages.composedRichMessageWithAI`](../../constructor/messages.composedRichMessageWithAI/README.md)

## Related

[`messages.composeMessageWithAI`](../../method/messages.composeMessageWithAI/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.translateRichMessage`](../../method/messages.translateRichMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
