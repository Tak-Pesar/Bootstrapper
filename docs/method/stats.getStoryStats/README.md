[Overview](../../README.md) / [Methods](../../methods.md) / [stats](../../methods.md#stats) / getStoryStats

# stats.getStoryStats

Get statistics for a certain story

```tl
stats.getStoryStats#374fef40 flags:# dark:flags.0?true peer:InputPeer id:int = stats.StoryStats;
```

* ID : `#374fef40`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stats.getStoryStats/](https://tl.liveproto.dev/method/stats.getStoryStats/)
* Telegram docs : [core.telegram.org/method/stats.getStoryStats](https://core.telegram.org/method/stats.getStoryStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `dark` | `true` | Flag `flags.0` | Whether to enable the dark theme for graph colors |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that posted the story |
| `id` | `int` | Required | Story ID |

## Result

[`stats.StoryStats`](../../type/stats.StoryStats/README.md)

Constructors that can be returned : [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORIES_NEVER_CREATED` | This peer hasn't ever posted any stories |

## Related

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md) , [`stats.getMessageStats`](../../method/stats.getMessageStats/README.md) , [`stats.getPollStats`](../../method/stats.getPollStats/README.md) , [`stats.getStoryPublicForwards`](../../method/stats.getStoryPublicForwards/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
