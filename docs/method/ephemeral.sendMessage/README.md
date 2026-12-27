[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / sendMessage

# ephemeral.sendMessage

```tl
ephemeral.sendMessage#ba8d5f35 flags:# invert_media:flags.6?true welcome:flags.7?true anchor:flags.9?true noforwards:flags.10?true peer:flags.8?InputPeer receiver_id:InputUser query_id:flags.0?long message:string entities:flags.1?Vector<MessageEntity> media:flags.2?InputMedia reply_markup:flags.3?ReplyMarkup rich_message:flags.4?InputRichMessage random_id:long reply_to:flags.5?InputReplyTo = Updates;
```

* ID : `#ba8d5f35`
* Schema : API , Layer 233
* Added : [Layer 228](../../layer/228/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.sendMessage/](https://tl.liveproto.dev/method/ephemeral.sendMessage/)
* Telegram docs : [core.telegram.org/method/ephemeral.sendMessage](https://core.telegram.org/method/ephemeral.sendMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `invert_media` | `true` | Flag `flags.6` |  |
| `welcome` | `true` | Flag `flags.7` |  |
| `anchor` | `true` | Flag `flags.9` |  |
| `noforwards` | `true` | Flag `flags.10` |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.8` |  |
| `receiver_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `query_id` | `long` | Optional `flags.0` |  |
| `message` | `string` | Required |  |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` |  |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.2` |  |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.3` |  |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.4` |  |
| `random_id` | `long` | Required |  |
| `reply_to` | [`InputReplyTo`](../../type/InputReplyTo/README.md) | Optional `flags.5` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.deleteWelcomeMessage`](../../method/ephemeral.deleteWelcomeMessage/README.md) , [`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md) , [`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Added
