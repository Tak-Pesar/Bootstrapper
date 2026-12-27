[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleJoinToSend

# channels.toggleJoinToSend

Set whether all users should join a discussion group in order to comment on a post

```tl
channels.toggleJoinToSend#e4cb9580 channel:InputChannel enabled:Bool = Updates;
```

* ID : `#e4cb9580`
* Schema : API , Layer 233
* Added : [Layer 142](../../layer/142/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleJoinToSend/](https://tl.liveproto.dev/method/channels.toggleJoinToSend/)
* Telegram docs : [core.telegram.org/method/channels.toggleJoinToSend](https://core.telegram.org/method/channels.toggleJoinToSend)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Discussion group |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Toggle |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |

## Layer history

* [Layer 142](../../layer/142/README.md) : Added
