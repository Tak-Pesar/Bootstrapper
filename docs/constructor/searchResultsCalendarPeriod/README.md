[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / searchResultsCalendarPeriod

# searchResultsCalendarPeriod

Information about found messages sent on a specific day, used to split the messages in [messages.searchResultsCalendar](../../constructor/messages.searchResultsCalendar/README.md) constructors by days

```tl
searchResultsCalendarPeriod#c9b0539f date:int min_msg_id:int max_msg_id:int count:int = SearchResultsCalendarPeriod;
```

* ID : `#c9b0539f`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/searchResultsCalendarPeriod/](https://tl.liveproto.dev/constructor/searchResultsCalendarPeriod/)
* Telegram docs : [core.telegram.org/constructor/searchResultsCalendarPeriod](https://core.telegram.org/constructor/searchResultsCalendarPeriod)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `date` | `int` | Required | The day this object is referring to |
| `min_msg_id` | `int` | Required | First message ID that was sent on this day |
| `max_msg_id` | `int` | Required | Last message ID that was sent on this day |
| `count` | `int` | Required | All messages that were sent on this day |

## Type

[`SearchResultsCalendarPeriod`](../../type/SearchResultsCalendarPeriod/README.md)

## Related

[`searchResultPosition`](../../constructor/searchResultPosition/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
