[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / searchCounter

# messages.searchCounter

Indicates how many results would be found by a [messages.search](../../method/messages.search/README.md) call with the same parameters

```tl
messages.searchCounter#e844ebff flags:# inexact:flags.1?true filter:MessagesFilter count:int = messages.SearchCounter;
```

* ID : `#e844ebff`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.searchCounter/](https://tl.liveproto.dev/constructor/messages.searchCounter/)
* Telegram docs : [core.telegram.org/constructor/messages.searchCounter](https://core.telegram.org/constructor/messages.searchCounter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inexact` | `true` | Flag `flags.1` | If set, the results may be inexact |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Provided message filter |
| `count` | `int` | Required | Number of results that were found server-side |

## Type

[`messages.SearchCounter`](../../type/messages.SearchCounter/README.md)

## Layer history

* [Layer 100](../../layer/100/README.md) : Added
