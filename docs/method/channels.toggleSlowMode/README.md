[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleSlowMode

# channels.toggleSlowMode

Toggle supergroup slow mode: if enabled, users will only be able to send one message every seconds seconds

```tl
channels.toggleSlowMode#edd49ef0 channel:InputChannel seconds:int = Updates;
```

* ID : `#edd49ef0`
* Schema : API , Layer 233
* Added : [Layer 104](../../layer/104/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleSlowMode/](https://tl.liveproto.dev/method/channels.toggleSlowMode/)
* Telegram docs : [core.telegram.org/method/channels.toggleSlowMode](https://core.telegram.org/method/channels.toggleSlowMode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The supergroup |
| `seconds` | `int` | Required | Users will only be able to send one message every seconds seconds, 0 to disable the limitation |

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
| 400 | `SECONDS_INVALID` | Invalid duration provided |

## Layer history

* [Layer 104](../../layer/104/README.md) : Added
