[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / disallowedGiftsSettings

# disallowedGiftsSettings

Disallow the reception of specific gift types

```tl
disallowedGiftsSettings#71f276c4 flags:# disallow_unlimited_stargifts:flags.0?true disallow_limited_stargifts:flags.1?true disallow_unique_stargifts:flags.2?true disallow_premium_gifts:flags.3?true disallow_stargifts_from_channels:flags.4?true = DisallowedGiftsSettings;
```

* ID : `#71f276c4`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/disallowedGiftsSettings/](https://tl.liveproto.dev/constructor/disallowedGiftsSettings/)
* Telegram docs : [core.telegram.org/constructor/disallowedGiftsSettings](https://core.telegram.org/constructor/disallowedGiftsSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `disallow_unlimited_stargifts` | `true` | Flag `flags.0` | Disallow the reception of gifts with an unlimited supply (those with the [starGift](../../constructor/starGift/README.md).limited flag not set) |
| `disallow_limited_stargifts` | `true` | Flag `flags.1` | Disallow the reception of limited-supply gifts (those with the [starGift](../../constructor/starGift/README.md).limited flag set) |
| `disallow_unique_stargifts` | `true` | Flag `flags.2` | Disallow the reception of collectible gifts |
| `disallow_premium_gifts` | `true` | Flag `flags.3` | Disallow the reception of gifted Telegram Premium subscriptions |
| `disallow_stargifts_from_channels` | `true` | Flag `flags.4` | Disallow the reception of gifts sent by channels |

## Type

[`DisallowedGiftsSettings`](../../type/DisallowedGiftsSettings/README.md)

## Related

[`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 201](../../layer/201/README.md) : Added
