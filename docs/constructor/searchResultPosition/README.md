[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / searchResultPosition

# searchResultPosition

Information about a message in a specific position

```tl
searchResultPosition#7f648b67 msg_id:int date:int offset:int = SearchResultsPosition;
```

* ID : `#7f648b67`
* Schema : API , Layer 233
* Added : [Layer 134](../../layer/134/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/searchResultPosition/](https://tl.liveproto.dev/constructor/searchResultPosition/)
* Telegram docs : [core.telegram.org/constructor/searchResultPosition](https://core.telegram.org/constructor/searchResultPosition)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_id` | `int` | Required | Message ID |
| `date` | `int` | Required | When was the message sent |
| `offset` | `int` | Required | 0-based message position in the full list of suitable messages |

## Type

[`SearchResultsPosition`](../../type/SearchResultsPosition/README.md)

## Related

[`searchResultsCalendarPeriod`](../../constructor/searchResultsCalendarPeriod/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`reportResultReported`](../../constructor/reportResultReported/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
