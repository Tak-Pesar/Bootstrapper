[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageMediaGeo

# inputBotInlineMessageMediaGeo

Geolocation

```tl
inputBotInlineMessageMediaGeo#96929a85 flags:# geo_point:InputGeoPoint heading:flags.0?int period:flags.1?int proximity_notification_radius:flags.3?int reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
```

* ID : `#96929a85`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageMediaGeo/](https://tl.liveproto.dev/constructor/inputBotInlineMessageMediaGeo/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageMediaGeo](https://core.telegram.org/constructor/inputBotInlineMessageMediaGeo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Required | Geolocation |
| `heading` | `int` | Optional `flags.0` | For live locations, a direction in which the location moves, in degrees; 1-360 |
| `period` | `int` | Optional `flags.1` | Validity period |
| `proximity_notification_radius` | `int` | Optional `flags.3` | For live locations, a maximum distance to another chat member for proximity alerts, in meters (0-100000) |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Reply markup for bot/inline keyboards |

## Type

[`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md)

Other constructors of this type : [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md)

## Related

[`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
