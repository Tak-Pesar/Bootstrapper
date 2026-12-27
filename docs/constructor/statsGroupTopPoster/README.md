[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / statsGroupTopPoster

# statsGroupTopPoster

Information about an active user in a supergroup

```tl
statsGroupTopPoster#9d04af9b user_id:long messages:int avg_chars:int = StatsGroupTopPoster;
```

* ID : `#9d04af9b`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/statsGroupTopPoster/](https://tl.liveproto.dev/constructor/statsGroupTopPoster/)
* Telegram docs : [core.telegram.org/constructor/statsGroupTopPoster](https://core.telegram.org/constructor/statsGroupTopPoster)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User ID |
| `messages` | `int` | Required | Number of messages for statistics period in consideration |
| `avg_chars` | `int` | Required | Average number of characters per message |

## Type

[`StatsGroupTopPoster`](../../type/StatsGroupTopPoster/README.md)

## Related

[`statsGroupTopAdmin`](../../constructor/statsGroupTopAdmin/README.md) , [`statsGroupTopInviter`](../../constructor/statsGroupTopInviter/README.md) , [`topPeerCategoryGroups`](../../constructor/topPeerCategoryGroups/README.md) , [`emojiGroup`](../../constructor/emojiGroup/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`statsGraph`](../../constructor/statsGraph/README.md) , [`statsURL`](../../constructor/statsURL/README.md) , [`topPeer`](../../constructor/topPeer/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Added
