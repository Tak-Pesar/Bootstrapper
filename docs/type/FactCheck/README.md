[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / FactCheck

# FactCheck

Represents a fact-check created by an independent fact-checker

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/FactCheck/](https://tl.liveproto.dev/type/FactCheck/)
* Telegram docs : [core.telegram.org/type/FactCheck](https://core.telegram.org/type/FactCheck)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`factCheck`](../../constructor/factCheck/README.md) | `#b89bfccf` | Represents a fact-check created by an independent fact-checker |

## Signature

```tl
factCheck#b89bfccf flags:# need_check:flags.0?true country:flags.1?string text:flags.1?TextWithEntities hash:long = FactCheck;
```

## Used by

### Returned by 1

[`messages.getFactCheck`](../../method/messages.getFactCheck/README.md)

### Contained in 1

[`message`](../../constructor/message/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
