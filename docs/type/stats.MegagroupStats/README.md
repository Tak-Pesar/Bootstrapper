[Overview](../../README.md) / [Types](../../types.md) / [stats](../../types.md#stats) / MegagroupStats

# stats.MegagroupStats

Supergroup statistics

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/stats.MegagroupStats/](https://tl.liveproto.dev/type/stats.MegagroupStats/)
* Telegram docs : [core.telegram.org/type/stats.MegagroupStats](https://core.telegram.org/type/stats.MegagroupStats)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`stats.megagroupStats`](../../constructor/stats.megagroupStats/README.md) | `#ef7ff916` | Supergroup statistics |

## Signature

```tl
stats.megagroupStats#ef7ff916 period:StatsDateRangeDays members:StatsAbsValueAndPrev messages:StatsAbsValueAndPrev viewers:StatsAbsValueAndPrev posters:StatsAbsValueAndPrev growth_graph:StatsGraph members_graph:StatsGraph new_members_by_source_graph:StatsGraph languages_graph:StatsGraph messages_graph:StatsGraph actions_graph:StatsGraph top_hours_graph:StatsGraph weekdays_graph:StatsGraph top_posters:Vector<StatsGroupTopPoster> top_admins:Vector<StatsGroupTopAdmin> top_inviters:Vector<StatsGroupTopInviter> users:Vector<User> = stats.MegagroupStats;
```

## Used by

### Returned by 1

[`stats.getMegagroupStats`](../../method/stats.getMegagroupStats/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Added
