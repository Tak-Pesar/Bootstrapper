[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getBroadcastStats

# stats.getBroadcastStats

Get channel statistics

```tl
stats.getBroadcastStats#ab42441a flags:# dark:flags.0?true channel:InputChannel = stats.BroadcastStats;
```

* ID : `#ab42441a`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getBroadcastStats/](https://tl.liveproto.dev/method/stats.getBroadcastStats/)
* Telegram docs : [core.telegram.org/method/stats.getBroadcastStats](https://core.telegram.org/method/stats.getBroadcastStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable dark theme for graph colors |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel |

## Result

[`stats.BroadcastStats`](../../type/stats.BroadcastStats/README.md)

Constructors that can be returned : [`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BROADCAST_REQUIRED` | This method can only be called on a channel, please use [stats.getMegagroupStats](../../method/stats.getMegagroupStats/README.md) for supergroups |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |

## Related

[`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md) , [`stats.getPollStats`](../../method/stats.getPollStats/README.md) , [`stats.getStoryStats`](../../method/stats.getStoryStats/README.md)

## Layer history

* [Layer 113](../../layer/113/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 111](../../layer/111/README.md) : Added
