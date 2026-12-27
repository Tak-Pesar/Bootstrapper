[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getAdminLog

# channels.getAdminLog

Get the admin log of a channel/supergroup

```tl
channels.getAdminLog#33ddf480 flags:# channel:InputChannel q:string events_filter:flags.0?ChannelAdminLogEventsFilter admins:flags.1?Vector<InputUser> max_id:long min_id:long limit:int = channels.AdminLogResults;
```

* ID : `#33ddf480`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getAdminLog/](https://tl.liveproto.dev/method/channels.getAdminLog/)
* Telegram docs : [core.telegram.org/method/channels.getAdminLog](https://core.telegram.org/method/channels.getAdminLog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel |
| `q` | `string` | Required | Search query, can be empty |
| `events_filter` | [`ChannelAdminLogEventsFilter`](../../type/ChannelAdminLogEventsFilter/README.md) | Optional `flags.0` | Event filter |
| `admins` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.1` | Only show events from these admins |
| `max_id` | `long` | Required | Maximum ID of message to return (see pagination) |
| `min_id` | `long` | Required | Minimum ID of message to return (see pagination) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`channels.AdminLogResults`](../../type/channels.AdminLogResults/README.md)

Constructors that can be returned : [`channels.adminLogResults`](../../constructor/channels.adminLogResults/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.editAdmin`](../../method/channels.editAdmin/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
