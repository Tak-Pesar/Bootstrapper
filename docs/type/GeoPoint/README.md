[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GeoPoint

# GeoPoint

Object defines a GeoPoint

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GeoPoint/](https://tl.liveproto.dev/type/GeoPoint/)
* Telegram docs : [core.telegram.org/type/GeoPoint](https://core.telegram.org/type/GeoPoint)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) | `#1117dd5f` | Empty constructor |
| [`geoPoint`](../../constructor/geoPoint/README.md) | `#b2a2f663` | GeoPoint |

## Signature

```tl
geoPointEmpty#1117dd5f = GeoPoint;
geoPoint#b2a2f663 flags:# long:double lat:double access_hash:long accuracy_radius:flags.0?int = GeoPoint;
```

## Used by

### Contained in 12

[`botInlineMessageMediaGeo`](../../constructor/botInlineMessageMediaGeo/README.md) , [`botInlineMessageMediaVenue`](../../constructor/botInlineMessageMediaVenue/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`channelLocation`](../../constructor/channelLocation/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`mediaAreaVenue`](../../constructor/mediaAreaVenue/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md) , [`updateBotInlineSend`](../../constructor/updateBotInlineSend/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
