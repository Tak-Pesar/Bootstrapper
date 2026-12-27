[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineMessageMediaVenue

# botInlineMessageMediaVenue

Send a venue

```tl
botInlineMessageMediaVenue#8a86659c flags:# geo:GeoPoint title:string address:string provider:string venue_id:string venue_type:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

* ID : `#8a86659c`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineMessageMediaVenue/](https://tl.liveproto.dev/constructor/botInlineMessageMediaVenue/)
* Telegram docs : [core.telegram.org/constructor/botInlineMessageMediaVenue](https://core.telegram.org/constructor/botInlineMessageMediaVenue)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `geo` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Geolocation of venue |
| `title` | `string` | Required | Venue name |
| `address` | `string` | Required | Address |
| `provider` | `string` | Required | Venue provider: currently only "foursquare" and "gplaces" (Google Places) need to be supported |
| `venue_id` | `string` | Required | Venue ID in the provider's database |
| `venue_type` | `string` | Required | Venue type in the provider's database |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.2` | Inline keyboard |

## Type

[`BotInlineMessage`](../../type/BotInlineMessage/README.md)

Other constructors of this type : [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageRichMessage`](../../constructor/botInlineMessageRichMessage/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md)

## Related

[`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaContact`](../../constructor/botInlineMessageMediaContact/README.md) , [`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md)

## Layer history

* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
