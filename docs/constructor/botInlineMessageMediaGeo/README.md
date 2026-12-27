[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMessageMediaGeo

# botInlineMessageMediaGeo

Send a geolocation

```tl
botInlineMessageMediaGeo#51846fd flags:# geo:GeoPoint heading:flags.0?int period:flags.1?int proximity_notification_radius:flags.3?int reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

* ID : `#051846fd`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMessageMediaGeo/](https://tl.liveproto.dev/constructor/botInlineMessageMediaGeo/)
* Telegram docs : [core.telegram.org/constructor/botInlineMessageMediaGeo](https://core.telegram.org/constructor/botInlineMessageMediaGeo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Geolocation |
| `heading` | `int` | Optional `flags.0` | For live locations, a direction in which the location moves, in degrees; 1-360 |
| `period` | `int` | Optional `flags.1` | Validity period |
| `proximity_notification_radius` | `int` | Optional `flags.3` | For live locations, a maximum distance to another chat member for proximity alerts, in meters (0-100000) |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`BotInlineMessage`](../../type/BotInlineMessage/README.md)

Other constructors of this type : [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
