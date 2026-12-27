[Overview](../../README.md) / [Methods](../../methods.md) / [updates](../../methods.md#updates) / getChannelDifference

# updates.getChannelDifference

Returns the difference between the current state of updates of a certain channel and transmitted

```tl
updates.getChannelDifference#3173d78 flags:# force:flags.0?true channel:InputChannel filter:ChannelMessagesFilter pts:int limit:int = updates.ChannelDifference;
```

* ID : `#03173d78`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/updates.getChannelDifference/](https://tl.liveproto.dev/method/updates.getChannelDifference/)
* Telegram docs : [core.telegram.org/method/updates.getChannelDifference](https://core.telegram.org/method/updates.getChannelDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `force` | `true` | Flag `flags.0` | Set to true to skip some possibly unneeded updates and reduce server-side load |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel |
| `filter` | [`ChannelMessagesFilter`](../../type/ChannelMessagesFilter/README.md) | Required | Messsage filter |
| `pts` | `int` | Required | Persistent timestamp (see updates) |
| `limit` | `int` | Required | How many updates to fetch, max 100000Ordinary (non-bot) users are supposed to pass 10-100 |

## Result

[`updates.ChannelDifference`](../../type/updates.ChannelDifference/README.md)

Constructors that can be returned : [`updates.channelDifferenceEmpty`](../../constructor/updates.channelDifferenceEmpty/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHANNEL_PUBLIC_GROUP_NA` | channel/supergroup not available |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `FROM_MESSAGE_BOT_DISABLED` | Bots can't use fromMessage min constructors |
| 400 | `FROZEN_PARTICIPANT_MISSING` | The current account is frozen, and cannot access the specified peer |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PERSISTENT_TIMESTAMP_EMPTY` | Persistent timestamp empty |
| 400 | `PERSISTENT_TIMESTAMP_INVALID` | Persistent timestamp invalid |
| 500 | `PERSISTENT_TIMESTAMP_OUTDATED` | Channel internal replication issues, try again later (treat this like an RPC\_CALL\_FAIL) |
| 400 | `PINNED_DIALOGS_TOO_MUCH` | Too many pinned dialogs |
| 400 | `RANGES_INVALID` | Invalid range provided |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`updates.getDifference`](../../method/updates.getDifference/README.md)

## Layer history

* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
