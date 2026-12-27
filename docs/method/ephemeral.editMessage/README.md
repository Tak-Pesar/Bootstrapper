[Overview](../../README.md) / [Methods](../../methods.md) / [ephemeral](../../methods.md#ephemeral) / editMessage

# ephemeral.editMessage

```tl
ephemeral.editMessage#cf9c725b flags:# invert_media:flags.5?true welcome:flags.6?true peer:flags.7?InputPeer receiver_id:InputUser id:int message:flags.0?string media:flags.3?InputMedia entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup rich_message:flags.4?InputRichMessage = Updates;
```

* ID : `#cf9c725b`
* Schema : API , Layer 233
* Added : [Layer 229](../../layer/229/README.md)
* LiveProto TL : [tl.liveproto.dev/method/ephemeral.editMessage/](https://tl.liveproto.dev/method/ephemeral.editMessage/)
* Telegram docs : [core.telegram.org/method/ephemeral.editMessage](https://core.telegram.org/method/ephemeral.editMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `invert_media` | `true` | Flag `flags.5` |  |
| `welcome` | `true` | Flag `flags.6` |  |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.7` |  |
| `receiver_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `id` | `int` | Required |  |
| `message` | `string` | Optional `flags.0` |  |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Optional `flags.3` |  |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` |  |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` |  |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Optional `flags.4` |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`ephemeral.deleteMessage`](../../method/ephemeral.deleteMessage/README.md) , [`ephemeral.reportMessage`](../../method/ephemeral.reportMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`ephemeral.deleteWelcomeMessage`](../../method/ephemeral.deleteWelcomeMessage/README.md) , [`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md) , [`ephemeral.deleteAllWelcomeMessages`](../../method/ephemeral.deleteAllWelcomeMessages/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
