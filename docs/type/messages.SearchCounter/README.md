[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SearchCounter

# messages.SearchCounter

Number of results that would be returned by a search

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SearchCounter/](https://tl.liveproto.dev/type/messages.SearchCounter/)
* Telegram docs : [core.telegram.org/type/messages.SearchCounter](https://core.telegram.org/type/messages.SearchCounter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.searchCounter`](../../constructor/messages.searchCounter/README.md) | `#e844ebff` | Indicates how many results would be found by a messages.search call with the same parameters |

## Signature

```tl
messages.searchCounter#e844ebff flags:# inexact:flags.1?true filter:MessagesFilter count:int = messages.SearchCounter;
```

## Used by

### Returned by 1

[`messages.getSearchCounters`](../../method/messages.getSearchCounters/README.md)

## Layer history

* [Layer 100](../../layer/100/README.md) : Added
