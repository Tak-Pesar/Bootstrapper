[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getMegagroupStats

# stats.getMegagroupStats

Get supergroup statistics

```tl
stats.getMegagroupStats#dcdf8607 flags:# dark:flags.0?true channel:InputChannel = stats.MegagroupStats;
```

* ID : `#dcdf8607`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getMegagroupStats/](https://tl.liveproto.dev/method/stats.getMegagroupStats/)
* Telegram docs : [core.telegram.org/method/stats.getMegagroupStats](https://core.telegram.org/method/stats.getMegagroupStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable dark theme for graph colors |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup ID |

## Result

[`stats.MegagroupStats`](../../type/stats.MegagroupStats/README.md)

Constructors that can be returned : [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `MEGAGROUP_REQUIRED` | You can only use this method on a supergroup |

## Related

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md) , [`stats.getPollStats`](../../method/stats.getPollStats/README.md) , [`stats.getStoryStats`](../../method/stats.getStoryStats/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Added
