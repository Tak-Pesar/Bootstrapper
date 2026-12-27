[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / convertToGigagroup

# channels.convertToGigagroup

Convert a supergroup to a gigagroup, when requested by channel suggestions

```tl
channels.convertToGigagroup#b290c69 channel:InputChannel = Updates;
```

* ID : `#0b290c69`
* Schema : API , Layer 233
* Added : [Layer 124](../../layer/124/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.convertToGigagroup/](https://tl.liveproto.dev/method/channels.convertToGigagroup/)
* Telegram docs : [core.telegram.org/method/channels.convertToGigagroup](https://core.telegram.org/method/channels.convertToGigagroup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup to convert |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_ID_INVALID` | The specified supergroup ID is invalid |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `FORUM_ENABLED` | You can't execute the specified action because the group is a forum, disable forum functionality to continue |
| 400 | `PARTICIPANTS_TOO_FEW` | Not enough participants |

## Layer history

* [Layer 124](../../layer/124/README.md) : Added
