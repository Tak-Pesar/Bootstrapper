[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / translateRichMessage

# messages.translateRichMessage

```tl
messages.translateRichMessage#1a542004 flags:# peer:flags.0?InputPeer id:flags.0?Vector<int> text:flags.1?Vector<InputRichMessage> to_lang:string tone:flags.2?string = messages.TranslatedRichMessage;
```

* ID : `#1a542004`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.translateRichMessage/](https://tl.liveproto.dev/method/messages.translateRichMessage/)
* Telegram docs : [core.telegram.org/method/messages.translateRichMessage](https://core.telegram.org/method/messages.translateRichMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` |  |
| `id` | `Vector<int>` | Optional `flags.0` |  |
| `text` | `Vector<`[`InputRichMessage`](../../type/InputRichMessage/README.md)`>` | Optional `flags.1` |  |
| `to_lang` | `string` | Required |  |
| `tone` | `string` | Optional `flags.2` |  |

## Result

[`messages.TranslatedRichMessage`](../../type/messages.TranslatedRichMessage/README.md)

Constructors that can be returned : [`messages.translatedRichMessage`](../../constructor/messages.translatedRichMessage/README.md)

## Related

[`messages.getRichMessage`](../../method/messages.getRichMessage/README.md) , [`messages.composeRichMessageWithAI`](../../method/messages.composeRichMessageWithAI/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Added
