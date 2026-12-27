[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / AvailableEffects

# messages.AvailableEffects

Full list of usable animated message effects

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.AvailableEffects/](https://tl.liveproto.dev/type/messages.AvailableEffects/)
* Telegram docs : [core.telegram.org/type/messages.AvailableEffects](https://core.telegram.org/type/messages.AvailableEffects)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.availableEffectsNotModified`](../../constructor/messages.availableEffectsNotModified/README.md) | `#d1ed9a5b` | The full list of usable animated message effects hasn't changed |
| [`messages.availableEffects`](../../constructor/messages.availableEffects/README.md) | `#bddb616e` | The full list of usable animated message effects |

## Signature

```tl
messages.availableEffectsNotModified#d1ed9a5b = messages.AvailableEffects;
messages.availableEffects#bddb616e hash:int effects:Vector<AvailableEffect> documents:Vector<Document> = messages.AvailableEffects;
```

## Used by

### Returned by 1

[`messages.getAvailableEffects`](../../method/messages.getAvailableEffects/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added
