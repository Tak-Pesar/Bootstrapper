[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getMessageStats

# stats.getMessageStats

Get message statistics

```tl
stats.getMessageStats#b6e0a3f5 flags:# dark:flags.0?true channel:InputChannel msg_id:int = stats.MessageStats;
```

* ID : `#b6e0a3f5`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getMessageStats/](https://tl.liveproto.dev/method/stats.getMessageStats/)
* Telegram docs : [core.telegram.org/method/stats.getMessageStats](https://core.telegram.org/method/stats.getMessageStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable dark theme for graph colors |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel ID |
| `msg_id` | `int` | Required | Message ID |

## Result

[`stats.MessageStats`](../../type/stats.MessageStats/README.md)

Constructors that can be returned : [`stats.messageStats`](../../constructor/stats.messageStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md) , [`stats.getPollStats`](../../method/stats.getPollStats/README.md) , [`stats.getStoryStats`](../../method/stats.getStoryStats/README.md) , [`stats.getMessagePublicForwards`](../../method/stats.getMessagePublicForwards/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
