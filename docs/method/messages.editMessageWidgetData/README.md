[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editMessageWidgetData

# messages.editMessageWidgetData

```tl
messages.editMessageWidgetData#f624bc1e flags:# peer:InputPeer id:int public_data:flags.0?string chat_data:flags.1?string = Updates;
```

* ID : `#f624bc1e`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editMessageWidgetData/](https://tl.liveproto.dev/method/messages.editMessageWidgetData/)
* Telegram docs : [core.telegram.org/method/messages.editMessageWidgetData](https://core.telegram.org/method/messages.editMessageWidgetData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required |  |
| `id` | `int` | Required |  |
| `public_data` | `string` | Optional `flags.0` |  |
| `chat_data` | `string` | Optional `flags.1` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.editWidgetData`](../../method/messages.editWidgetData/README.md) , [`messages.getMessageEditData`](../../method/messages.getMessageEditData/README.md) , [`messages.getWidgetPublicData`](../../method/messages.getWidgetPublicData/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
