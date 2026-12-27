[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AvailableEffect

# AvailableEffect

Describes a message effect

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AvailableEffect/](https://tl.liveproto.dev/type/AvailableEffect/)
* Telegram docs : [core.telegram.org/type/AvailableEffect](https://core.telegram.org/type/AvailableEffect)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`availableEffect`](../../constructor/availableEffect/README.md) | `#93c3e27e` | Represents a message effect |

## Signature

```tl
availableEffect#93c3e27e flags:# premium_required:flags.2?true id:long emoticon:string static_icon_id:flags.0?long effect_sticker_id:long effect_animation_id:flags.1?long = AvailableEffect;
```

## Used by

### Contained in 1

[`messages.availableEffects`](../../constructor/messages.availableEffects/README.md)

## Layer history

* [Layer 180](../../layer/180/README.md) : Added
