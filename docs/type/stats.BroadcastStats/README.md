[Overview](../../README.md) / [Types](../../types.md) / [stats](../../types.md#stats) / BroadcastStats

# stats.BroadcastStats

Channel statistics

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stats.BroadcastStats/](https://tl.liveproto.dev/type/stats.BroadcastStats/)
* Telegram docs : [core.telegram.org/type/stats.BroadcastStats](https://core.telegram.org/type/stats.BroadcastStats)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) | `#396ca5fc` | Channel statistics |

## Signature

```tl
stats.broadcastStats#396ca5fc period:StatsDateRangeDays followers:StatsAbsValueAndPrev views_per_post:StatsAbsValueAndPrev shares_per_post:StatsAbsValueAndPrev reactions_per_post:StatsAbsValueAndPrev views_per_story:StatsAbsValueAndPrev shares_per_story:StatsAbsValueAndPrev reactions_per_story:StatsAbsValueAndPrev enabled_notifications:StatsPercentValue growth_graph:StatsGraph followers_graph:StatsGraph mute_graph:StatsGraph top_hours_graph:StatsGraph interactions_graph:StatsGraph iv_interactions_graph:StatsGraph views_by_source_graph:StatsGraph new_followers_by_source_graph:StatsGraph languages_graph:StatsGraph reactions_by_emotion_graph:StatsGraph story_interactions_graph:StatsGraph story_reactions_by_emotion_graph:StatsGraph recent_posts_interactions:Vector<PostInteractionCounters> = stats.BroadcastStats;
```

## Used by

### Returned by 1

[`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
