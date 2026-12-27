[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GeoPointAddress

# GeoPointAddress

Address optionally associated to a [geoPoint](../../constructor/geoPoint/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GeoPointAddress/](https://tl.liveproto.dev/type/GeoPointAddress/)
* Telegram docs : [core.telegram.org/type/GeoPointAddress](https://core.telegram.org/type/GeoPointAddress)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`geoPointAddress`](../../constructor/geoPointAddress/README.md) | `#de4c5d93` | Address optionally associated to a geoPoint |

## Signature

```tl
geoPointAddress#de4c5d93 flags:# country_iso2:string state:flags.0?string city:flags.1?string street:flags.2?string = GeoPointAddress;
```

## Used by

### Contained in 1

[`mediaAreaGeoPoint`](../../constructor/mediaAreaGeoPoint/README.md)

## Layer history

* [Layer 182](../../layer/182/README.md) : Added
