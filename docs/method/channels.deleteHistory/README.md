[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / deleteHistory

# channels.deleteHistory

Delete the history of a supergroup

```tl
channels.deleteHistory#9baa9647 flags:# for_everyone:flags.0?true channel:InputChannel max_id:int = Updates;
```

* ID : `#9baa9647`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.deleteHistory/](https://tl.liveproto.dev/method/channels.deleteHistory/)
* Telegram docs : [core.telegram.org/method/channels.deleteHistory](https://core.telegram.org/method/channels.deleteHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_everyone` | `true` | Flag `flags.0` | Whether the history should be deleted for everyone |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup whose history must be deleted |
| `max_id` | `int` | Required | ID of message up to which the history must be deleted |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PARICIPANT_MISSING` | The current user is not in the channel |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHANNEL_TOO_BIG` | This channel has too many participants (\>1000) to be deleted |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |

## Related

[`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md) , [`channels.readHistory`](../../method/channels.readHistory/README.md) , [`channels.togglePreHistoryHidden`](../../method/channels.togglePreHistoryHidden/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Added
