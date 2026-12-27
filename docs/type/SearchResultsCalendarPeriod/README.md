[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SearchResultsCalendarPeriod

# SearchResultsCalendarPeriod

Information about found messages sent on a specific day, used to split the messages in [messages.searchResultsCalendar](../../constructor/messages.searchResultsCalendar/README.md) constructors by days

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SearchResultsCalendarPeriod/](https://tl.liveproto.dev/type/SearchResultsCalendarPeriod/)
* Telegram docs : [core.telegram.org/type/SearchResultsCalendarPeriod](https://core.telegram.org/type/SearchResultsCalendarPeriod)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`searchResultsCalendarPeriod`](../../constructor/searchResultsCalendarPeriod/README.md) | `#c9b0539f` | Information about found messages sent on a specific day, used to split the messages in messages.searchResultsCalendar constructors by days |

## Signature

```tl
searchResultsCalendarPeriod#c9b0539f date:int min_msg_id:int max_msg_id:int count:int = SearchResultsCalendarPeriod;
```

## Used by

### Contained in 1

[`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
