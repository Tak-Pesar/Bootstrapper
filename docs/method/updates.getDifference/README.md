[Overview](../../README.md) / [Methods](../../methods.md) / [updates](../../methods.md#updates) / getDifference

# updates.getDifference

Get new updates

```tl
updates.getDifference#19c2f763 flags:# pts:int pts_limit:flags.1?int pts_total_limit:flags.0?int date:int qts:int qts_limit:flags.2?int = updates.Difference;
```

* ID : `#19c2f763`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/method/updates.getDifference/](https://tl.liveproto.dev/method/updates.getDifference/)
* Telegram docs : [core.telegram.org/method/updates.getDifference](https://core.telegram.org/method/updates.getDifference)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pts` | `int` | Required | PTS, see updates |
| `pts_limit` | `int` | Optional `flags.1` | PTS limit |
| `pts_total_limit` | `int` | Optional `flags.0` | For fast updating: if provided and pts + pts\_total\_limit \< remote pts, [updates.differenceTooLong](../../constructor/updates.differenceTooLong/README.md) will be returned.Simply tells the server to not return the difference if it is bigger than pts\_total\_limitIf the remote pts is too big (\> \~4000000), this field will default to 1000000 |
| `date` | `int` | Required | date, see updates |
| `qts` | `int` | Required | QTS, see updates |
| `qts_limit` | `int` | Optional `flags.2` | QTS limit |

## Result

[`updates.Difference`](../../type/updates.Difference/README.md)

Constructors that can be returned : [`updates.differenceEmpty`](../../constructor/updates.differenceEmpty/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CDN_METHOD_INVALID` | You can't call this method in a CDN DC |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `DATE_EMPTY` | Date empty |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PERSISTENT_TIMESTAMP_EMPTY` | Persistent timestamp empty |
| 400 | `PERSISTENT_TIMESTAMP_INVALID` | Persistent timestamp invalid |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `USERNAME_INVALID` | The provided username is not valid |
| 400 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`updates.getChannelDifference`](../../method/updates.getChannelDifference/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 8](../../layer/8/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
