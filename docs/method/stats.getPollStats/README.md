[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getPollStats

# stats.getPollStats

Get statistics for a poll sent in a message

```tl
stats.getPollStats#c27dfa68 flags:# dark:flags.0?true peer:InputPeer msg_id:int = stats.PollStats;
```

* ID : `#c27dfa68`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getPollStats/](https://tl.liveproto.dev/method/stats.getPollStats/)
* Telegram docs : [core.telegram.org/method/stats.getPollStats](https://core.telegram.org/method/stats.getPollStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable dark theme for graph colors |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where the poll was sent |
| `msg_id` | `int` | Required | ID of the message containing the poll |

## Result

[`stats.PollStats`](../../type/stats.PollStats/README.md)

Constructors that can be returned : [`stats.pollStats`](../../constructor/stats.pollStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md) , [`stats.getStoryStats`](../../method/stats.getStoryStats/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
