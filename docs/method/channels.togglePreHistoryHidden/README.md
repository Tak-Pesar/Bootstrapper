[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / togglePreHistoryHidden

# channels.togglePreHistoryHidden

Hide/unhide message history for new channel/supergroup users

```tl
channels.togglePreHistoryHidden#eabbb94c channel:InputChannel enabled:Bool = Updates;
```

* ID : `#eabbb94c`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.togglePreHistoryHidden/](https://tl.liveproto.dev/method/channels.togglePreHistoryHidden/)
* Telegram docs : [core.telegram.org/method/channels.togglePreHistoryHidden](https://core.telegram.org/method/channels.togglePreHistoryHidden)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Hide/unhide |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_LINK_EXISTS` | The chat is public, you can't hide the history to new users |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `FORUM_ENABLED` | You can't execute the specified action because the group is a forum, disable forum functionality to continue |

## Related

[`channels.toggleParticipantsHidden`](../../method/channels.toggleParticipantsHidden/README.md) , [`channels.deleteHistory`](../../method/channels.deleteHistory/README.md) , [`channels.readHistory`](../../method/channels.readHistory/README.md) , [`channels.deleteParticipantHistory`](../../method/channels.deleteParticipantHistory/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Added
