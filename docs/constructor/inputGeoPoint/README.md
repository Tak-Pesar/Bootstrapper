[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputGeoPoint

# inputGeoPoint

Defines a [GeoPoint](../../type/GeoPoint/README.md) by its coordinates

```tl
inputGeoPoint#48222faf flags:# lat:double long:double accuracy_radius:flags.0?int = InputGeoPoint;
```

* ID : `#48222faf`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputGeoPoint/](https://tl.liveproto.dev/constructor/inputGeoPoint/)
* Telegram docs : [core.telegram.org/constructor/inputGeoPoint](https://core.telegram.org/constructor/inputGeoPoint)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `lat` | `double` | Required | Latitude |
| `long` | `double` | Required | Longitude |
| `accuracy_radius` | `int` | Optional `flags.0` | The estimated horizontal accuracy of the location, in meters; as defined by the sender |

## Type

[`InputGeoPoint`](../../type/InputGeoPoint/README.md)

Other constructors of this type : [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md)

## Related

[`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) , [`geoPoint`](../../constructor/geoPoint/README.md) , [`geoPointAddress`](../../constructor/geoPointAddress/README.md) , [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) , [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) , [`inputMessagesFilterGeo`](../../constructor/inputMessagesFilterGeo/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
