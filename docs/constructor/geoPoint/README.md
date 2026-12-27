[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / geoPoint

# geoPoint

[GeoPoint](../../type/GeoPoint/README.md)

```tl
geoPoint#b2a2f663 flags:# long:double lat:double access_hash:long accuracy_radius:flags.0?int = GeoPoint;
```

* ID : `#b2a2f663`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/geoPoint/](https://tl.liveproto.dev/constructor/geoPoint/)
* Telegram docs : [core.telegram.org/constructor/geoPoint](https://core.telegram.org/constructor/geoPoint)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `long` | `double` | Required | Longitude |
| `lat` | `double` | Required | Latitude |
| `access_hash` | `long` | Required | Access hash |
| `accuracy_radius` | `int` | Optional `flags.0` | The estimated horizontal accuracy of the location, in meters; as defined by the sender |

## Type

[`GeoPoint`](../../type/GeoPoint/README.md)

Other constructors of this type : [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md)

## Related

[`geoPointAddress`](../../constructor/geoPointAddress/README.md) , [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 82](../../layer/82/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
