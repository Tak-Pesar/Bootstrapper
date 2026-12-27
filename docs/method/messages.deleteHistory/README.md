[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteHistory

# messages.deleteHistory

Deletes communication history

```tl
messages.deleteHistory#b08f922a flags:# just_clear:flags.0?true revoke:flags.1?true peer:InputPeer max_id:int min_date:flags.2?int max_date:flags.3?int = messages.AffectedHistory;
```

* ID : `#b08f922a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteHistory/](https://tl.liveproto.dev/method/messages.deleteHistory/)
* Telegram docs : [core.telegram.org/method/messages.deleteHistory](https://core.telegram.org/method/messages.deleteHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `just_clear` | `true` | Flag `flags.0` | Just clear history for the current user, without actually removing messages for every chat user |
| `revoke` | `true` | Flag `flags.1` | Whether to delete the message history for all chat participants |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | User or chat, communication history of which will be deleted |
| `max_id` | `int` | Required | Maximum ID of message to delete |
| `min_date` | `int` | Optional `flags.2` | Delete all messages newer than this UNIX timestamp |
| `max_date` | `int` | Optional `flags.3` | Delete all messages older than this UNIX timestamp |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_REVOKE_DATE_UNSUPPORTED` | min\_date and max\_date are not available for using with non-user peers |
| 400 | `MAX_DATE_INVALID` | The specified maximum date is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MIN_DATE_INVALID` | The specified minimum date is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.deletePhoneCallHistory`](../../method/messages.deletePhoneCallHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 97](../../layer/97/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
