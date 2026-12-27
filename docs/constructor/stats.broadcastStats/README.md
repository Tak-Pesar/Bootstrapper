[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / broadcastStats

# stats.broadcastStats

Channel statistics

```tl
stats.broadcastStats#396ca5fc period:StatsDateRangeDays followers:StatsAbsValueAndPrev views_per_post:StatsAbsValueAndPrev shares_per_post:StatsAbsValueAndPrev reactions_per_post:StatsAbsValueAndPrev views_per_story:StatsAbsValueAndPrev shares_per_story:StatsAbsValueAndPrev reactions_per_story:StatsAbsValueAndPrev enabled_notifications:StatsPercentValue growth_graph:StatsGraph followers_graph:StatsGraph mute_graph:StatsGraph top_hours_graph:StatsGraph interactions_graph:StatsGraph iv_interactions_graph:StatsGraph views_by_source_graph:StatsGraph new_followers_by_source_graph:StatsGraph languages_graph:StatsGraph reactions_by_emotion_graph:StatsGraph story_interactions_graph:StatsGraph story_reactions_by_emotion_graph:StatsGraph recent_posts_interactions:Vector<PostInteractionCounters> = stats.BroadcastStats;
```

* ID : `#396ca5fc`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.broadcastStats/](https://tl.liveproto.dev/constructor/stats.broadcastStats/)
* Telegram docs : [core.telegram.org/constructor/stats.broadcastStats](https://core.telegram.org/constructor/stats.broadcastStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `period` | [`StatsDateRangeDays`](../../type/StatsDateRangeDays/README.md) | Required | Period in consideration |
| `followers` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | Follower count change for period in consideration |
| `views_per_post` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_viewcount/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `shares_per_post` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_sharecount/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `reactions_per_post` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_reactions/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `views_per_story` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_views/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `shares_per_story` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_shares/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `reactions_per_story` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | total\_reactions/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min\_date till max\_date), and prev refers to the previous period ((min\_date - (max\_date - min\_date)) till min\_date) |
| `enabled_notifications` | [`StatsPercentValue`](../../type/StatsPercentValue/README.md) | Required | Percentage of subscribers with enabled notifications |
| `growth_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Channel growth graph (absolute subscriber count) |
| `followers_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Followers growth graph (relative subscriber count) |
| `mute_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Muted users graph (relative) |
| `top_hours_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Views per hour graph (absolute) |
| `interactions_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Interactions graph (absolute) |
| `iv_interactions_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | IV interactions graph (absolute) |
| `views_by_source_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Views by source graph (absolute) |
| `new_followers_by_source_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | New followers by source graph (absolute) |
| `languages_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Subscriber language graph (pie chart) |
| `reactions_by_emotion_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of reactions on posts categorized by emotion |
| `story_interactions_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of story views and shares |
| `story_reactions_by_emotion_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | A graph containing the number of reactions on stories categorized by emotion |
| `recent_posts_interactions` | `Vector<`[`PostInteractionCounters`](../../type/PostInteractionCounters/README.md)`>` | Required | Detailed statistics about number of views and shares of recently sent messages and stories |

## Type

[`stats.BroadcastStats`](../../type/stats.BroadcastStats/README.md)

## Related

[`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) , [`stats.messageStats`](../../constructor/stats.messageStats/README.md) , [`stats.pollStats`](../../constructor/stats.pollStats/README.md) , [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 111](../../layer/111/README.md) : Added
