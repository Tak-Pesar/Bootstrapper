[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputGeoPoint

# InputGeoPoint

Defines a [GeoPoint](../../type/GeoPoint/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputGeoPoint/](https://tl.liveproto.dev/type/InputGeoPoint/)
* Telegram docs : [core.telegram.org/type/InputGeoPoint](https://core.telegram.org/type/InputGeoPoint)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) | `#e4c123d6` | Empty GeoPoint constructor |
| [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) | `#48222faf` | Defines a GeoPoint by its coordinates |

## Signature

```tl
inputGeoPointEmpty#e4c123d6 = InputGeoPoint;
inputGeoPoint#48222faf flags:# lat:double long:double accuracy_radius:flags.0?int = InputGeoPoint;
```

## Used by

### Accepted by 5

[`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.editLocation`](../../method/channels.editLocation/README.md) , [`contacts.getLocated`](../../method/contacts.getLocated/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md)

### Contained in 7

[`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md) , [`inputBotInlineMessageMediaVenue`](../../constructor/inputBotInlineMessageMediaVenue/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) , [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
