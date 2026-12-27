[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DisallowedGiftsSettings

# DisallowedGiftsSettings

Disallow the reception of specific gift types

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DisallowedGiftsSettings/](https://tl.liveproto.dev/type/DisallowedGiftsSettings/)
* Telegram docs : [core.telegram.org/type/DisallowedGiftsSettings](https://core.telegram.org/type/DisallowedGiftsSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`disallowedGiftsSettings`](../../constructor/disallowedGiftsSettings/README.md) | `#71f276c4` | Disallow the reception of specific gift types |

## Signature

```tl
disallowedGiftsSettings#71f276c4 flags:# disallow_unlimited_stargifts:flags.0?true disallow_limited_stargifts:flags.1?true disallow_unique_stargifts:flags.2?true disallow_premium_gifts:flags.3?true disallow_stargifts_from_channels:flags.4?true = DisallowedGiftsSettings;
```

## Used by

### Contained in 2

[`globalPrivacySettings`](../../constructor/globalPrivacySettings/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
