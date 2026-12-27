[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / editTitle

# channels.editTitle

Edit the name of a channel/supergroup

```tl
channels.editTitle#566decd0 channel:InputChannel title:string = Updates;
```

* ID : `#566decd0`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.editTitle/](https://tl.liveproto.dev/method/channels.editTitle/)
* Telegram docs : [core.telegram.org/method/channels.editTitle](https://core.telegram.org/method/channels.editTitle)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `title` | `string` | Required | New name |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `CHAT_TITLE_EMPTY` | No chat title provided |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
