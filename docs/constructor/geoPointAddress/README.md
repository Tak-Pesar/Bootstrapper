[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / geoPointAddress

# geoPointAddress

Address optionally associated to a [geoPoint](../../constructor/geoPoint/README.md)

```tl
geoPointAddress#de4c5d93 flags:# country_iso2:string state:flags.0?string city:flags.1?string street:flags.2?string = GeoPointAddress;
```

* ID : `#de4c5d93`
* Schema : API , Layer 233
* Added : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/geoPointAddress/](https://tl.liveproto.dev/constructor/geoPointAddress/)
* Telegram docs : [core.telegram.org/constructor/geoPointAddress](https://core.telegram.org/constructor/geoPointAddress)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `country_iso2` | `string` | Required | Two-letter ISO 3166-1 alpha-2 country code |
| `state` | `string` | Optional `flags.0` | State |
| `city` | `string` | Optional `flags.1` | City |
| `street` | `string` | Optional `flags.2` | Street |

## Type

[`GeoPointAddress`](../../type/GeoPointAddress/README.md)

## Related

[`geoPoint`](../../constructor/geoPoint/README.md) , [`geoPointEmpty`](../../constructor/geoPointEmpty/README.md) , [`inputGeoPoint`](../../constructor/inputGeoPoint/README.md) , [`inputGeoPointEmpty`](../../constructor/inputGeoPointEmpty/README.md) , [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) , [`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md) , [`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md) , [`postAddress`](../../constructor/postAddress/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Added
