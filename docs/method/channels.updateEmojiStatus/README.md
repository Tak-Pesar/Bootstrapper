[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / updateEmojiStatus

# channels.updateEmojiStatus

Set an emoji status for a channel or supergroup

```tl
channels.updateEmojiStatus#f0d3e6a8 channel:InputChannel emoji_status:EmojiStatus = Updates;
```

* ID : `#f0d3e6a8`
* Schema : API , Layer 233
* Added : [Layer 168](../../layer/168/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.updateEmojiStatus/](https://tl.liveproto.dev/method/channels.updateEmojiStatus/)
* Telegram docs : [core.telegram.org/method/channels.updateEmojiStatus](https://core.telegram.org/method/channels.updateEmojiStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel/supergroup, must have at least channel\_emoji\_status\_level\_min/group\_emoji\_status\_level\_min boosts |
| `emoji_status` | [`EmojiStatus`](../../type/EmojiStatus/README.md) | Required | Emoji status to set |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`channels.setEmojiStickers`](../../method/channels.setEmojiStickers/README.md)

## Layer history

* [Layer 168](../../layer/168/README.md) : Added
