[Overview](../../README.md) / [Types](../../types.md) / [aicompose](../../types.md#aicompose) / Tones

# aicompose.Tones

The list of saved AI composer tones of the current user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/aicompose.Tones/](https://tl.liveproto.dev/type/aicompose.Tones/)
* Telegram docs : [core.telegram.org/type/aicompose.Tones](https://core.telegram.org/type/aicompose.Tones)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`aicompose.tonesNotModified`](../../constructor/aicompose.tonesNotModified/README.md) | `#c1f46103` | The list of saved AI composer tones hasn't changed since the last time it was fetched (i.e. the hash passed to aicompose.getTones is still valid) |
| [`aicompose.tones`](../../constructor/aicompose.tones/README.md) | `#6c9d0efe` | The list of saved AI composer tones of the current user |

## Signature

```tl
aicompose.tonesNotModified#c1f46103 = aicompose.Tones;
aicompose.tones#6c9d0efe hash:long tones:Vector<AiComposeTone> users:Vector<User> = aicompose.Tones;
```

## Used by

### Returned by 2

[`aicompose.getTone`](../../method/aicompose.getTone/README.md) , [`aicompose.getTones`](../../method/aicompose.getTones/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
