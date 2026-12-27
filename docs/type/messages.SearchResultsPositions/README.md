[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SearchResultsPositions

# messages.SearchResultsPositions

Information about sparse positions of messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SearchResultsPositions/](https://tl.liveproto.dev/type/messages.SearchResultsPositions/)
* Telegram docs : [core.telegram.org/type/messages.SearchResultsPositions](https://core.telegram.org/type/messages.SearchResultsPositions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.searchResultsPositions`](../../constructor/messages.searchResultsPositions/README.md) | `#53b22baf` | Information about sparse positions of messages |

## Signature

```tl
messages.searchResultsPositions#53b22baf count:int positions:Vector<SearchResultsPosition> = messages.SearchResultsPositions;
```

## Used by

### Returned by 1

[`messages.getSearchResultsPositions`](../../method/messages.getSearchResultsPositions/README.md)

## Layer history

* [Layer 134](../../layer/134/README.md) : Added
