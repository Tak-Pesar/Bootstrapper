[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / updateShortSentMessage

# updateShortSentMessage

Shortened constructor containing info on one outgoing message to a contact (the destination chat has to be extracted from the method call that returned this object)

```tl
updateShortSentMessage#9015e101 flags:# out:flags.1?true id:int pts:int pts_count:int date:int media:flags.9?MessageMedia entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
```

* ID : `#9015e101`
* Schema : API , Layer 233
* Added : [Layer 36](../../layer/36/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updateShortSentMessage/](https://tl.liveproto.dev/constructor/updateShortSentMessage/)
* Telegram docs : [core.telegram.org/constructor/updateShortSentMessage](https://core.telegram.org/constructor/updateShortSentMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `out` | `true` | Flag `flags.1` | Whether the message is outgoing |
| `id` | `int` | Required | ID of the sent message |
| `pts` | `int` | Required | PTS |
| `pts_count` | `int` | Required | PTS count |
| `date` | `int` | Required | date |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.9` | Attached media |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.7` | Entities for styled text |
| `ttl_period` | `int` | Optional `flags.25` | Time To Live of the message, once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well |

## Type

[`Updates`](../../type/Updates/README.md)

Other constructors of this type : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md)

## Related

[`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageActionSecureValuesSent`](../../constructor/messageActionSecureValuesSent/README.md) , [`messageActionRequestedPeerSentMe`](../../constructor/messageActionRequestedPeerSentMe/README.md) , [`messageActionSecureValuesSentMe`](../../constructor/messageActionSecureValuesSentMe/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 36](../../layer/36/README.md) : Added
