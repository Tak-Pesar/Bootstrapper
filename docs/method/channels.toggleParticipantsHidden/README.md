[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleParticipantsHidden

# channels.toggleParticipantsHidden

Hide or display the participants list in a supergroup

```tl
channels.toggleParticipantsHidden#6a6e7854 channel:InputChannel enabled:Bool = Updates;
```

* ID : `#6a6e7854`
* Schema : API , Layer 233
* Added : [Layer 151](../../layer/151/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleParticipantsHidden/](https://tl.liveproto.dev/method/channels.toggleParticipantsHidden/)
* Telegram docs : [core.telegram.org/method/channels.toggleParticipantsHidden](https://core.telegram.org/method/channels.toggleParticipantsHidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup ID |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | If true, will hide the participants list; otherwise will unhide it |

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
| 400 | `PARTICIPANTS_TOO_FEW` | Not enough participants |

## Related

[`channels.togglePreHistoryHidden`](../../method/channels.togglePreHistoryHidden/README.md) , [`channels.getParticipant`](../../method/channels.getParticipant/README.md) , [`channels.getParticipants`](../../method/channels.getParticipants/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md)

## Layer history

* [Layer 151](../../layer/151/README.md) : Added
