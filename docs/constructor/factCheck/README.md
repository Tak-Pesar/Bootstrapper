[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / factCheck

# factCheck

Represents a fact-check created by an independent fact-checker

```tl
factCheck#b89bfccf flags:# need_check:flags.0?true country:flags.1?string text:flags.1?TextWithEntities hash:long = FactCheck;
```

* ID : `#b89bfccf`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/factCheck/](https://tl.liveproto.dev/constructor/factCheck/)
* Telegram docs : [core.telegram.org/constructor/factCheck](https://core.telegram.org/constructor/factCheck)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `need_check` | `true` | Flag `flags.0` | If set, the country/text fields will not be set, and the fact check must be fetched manually by the client (if it isn't already cached with the key specified in hash) using bundled [messages.getFactCheck](../../method/messages.getFactCheck/README.md) requests, when the message with the factcheck scrolls into view |
| `country` | `string` | Optional `flags.1` | A two-letter ISO 3166-1 alpha-2 country code of the country for which the fact-check should be shown |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | The fact-check |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Type

[`FactCheck`](../../type/FactCheck/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
