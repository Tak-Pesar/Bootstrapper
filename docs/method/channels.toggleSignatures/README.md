[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleSignatures

# channels.toggleSignatures

Enable/disable message signatures in channels

```tl
channels.toggleSignatures#418d549c flags:# signatures_enabled:flags.0?true profiles_enabled:flags.1?true channel:InputChannel = Updates;
```

* ID : `#418d549c`
* Schema : API , Layer 233
* Added : [Layer 48](../../layer/48/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleSignatures/](https://tl.liveproto.dev/method/channels.toggleSignatures/)
* Telegram docs : [core.telegram.org/method/channels.toggleSignatures](https://core.telegram.org/method/channels.toggleSignatures)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `signatures_enabled` | `true` | Flag `flags.0` | If set, enables message signatures |
| `profiles_enabled` | `true` | Flag `flags.1` | If set, messages from channel admins will link to their profiles, just like for group messages: can only be set if the signatures\_enabled flag is set |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |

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

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Added
