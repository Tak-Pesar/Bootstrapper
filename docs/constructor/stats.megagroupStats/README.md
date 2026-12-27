[Overview](../../README.md) / [Constructors](../../constructors.md) / [stats](../../constructors.md#stats) / megagroupStats

# stats.megagroupStats

Supergroup statistics

```tl
stats.megagroupStats#ef7ff916 period:StatsDateRangeDays members:StatsAbsValueAndPrev messages:StatsAbsValueAndPrev viewers:StatsAbsValueAndPrev posters:StatsAbsValueAndPrev growth_graph:StatsGraph members_graph:StatsGraph new_members_by_source_graph:StatsGraph languages_graph:StatsGraph messages_graph:StatsGraph actions_graph:StatsGraph top_hours_graph:StatsGraph weekdays_graph:StatsGraph top_posters:Vector<StatsGroupTopPoster> top_admins:Vector<StatsGroupTopAdmin> top_inviters:Vector<StatsGroupTopInviter> users:Vector<User> = stats.MegagroupStats;
```

* ID : `#ef7ff916`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/stats.megagroupStats/](https://tl.liveproto.dev/constructor/stats.megagroupStats/)
* Telegram docs : [core.telegram.org/constructor/stats.megagroupStats](https://core.telegram.org/constructor/stats.megagroupStats)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `period` | [`StatsDateRangeDays`](../../type/StatsDateRangeDays/README.md) | Required | Period in consideration |
| `members` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | Member count change for period in consideration |
| `messages` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | Message number change for period in consideration |
| `viewers` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | Number of users that viewed messages, for range in consideration |
| `posters` | [`StatsAbsValueAndPrev`](../../type/StatsAbsValueAndPrev/README.md) | Required | Number of users that posted messages, for range in consideration |
| `growth_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Supergroup growth graph (absolute subscriber count) |
| `members_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Members growth (relative subscriber count) |
| `new_members_by_source_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | New members by source graph |
| `languages_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Subscriber language graph (pie chart) |
| `messages_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Message activity graph (stacked bar graph, message type) |
| `actions_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Group activity graph (deleted, modified messages, blocked users) |
| `top_hours_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Activity per hour graph (absolute) |
| `weekdays_graph` | [`StatsGraph`](../../type/StatsGraph/README.md) | Required | Activity per day of week graph (absolute) |
| `top_posters` | `Vector<`[`StatsGroupTopPoster`](../../type/StatsGroupTopPoster/README.md)`>` | Required | Info about most active group members |
| `top_admins` | `Vector<`[`StatsGroupTopAdmin`](../../type/StatsGroupTopAdmin/README.md)`>` | Required | Info about most active group admins |
| `top_inviters` | `Vector<`[`StatsGroupTopInviter`](../../type/StatsGroupTopInviter/README.md)`>` | Required | Info about most active group inviters |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about users mentioned in statistics |

## Type

[`stats.MegagroupStats`](../../type/stats.MegagroupStats/README.md)

## Related

[`stats.broadcastStats`](../../constructor/stats.broadcastStats/README.md) , [`stats.messageStats`](../../constructor/stats.messageStats/README.md) , [`stats.pollStats`](../../constructor/stats.pollStats/README.md) , [`stats.storyStats`](../../constructor/stats.storyStats/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Added
