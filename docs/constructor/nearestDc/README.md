[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / nearestDc

# nearestDc

Nearest data center, according to geo-ip

```tl
nearestDc#8e1a1775 country:string this_dc:int nearest_dc:int = NearestDc;
```

* ID : `#8e1a1775`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/nearestDc/](https://tl.liveproto.dev/constructor/nearestDc/)
* Telegram docs : [core.telegram.org/constructor/nearestDc](https://core.telegram.org/constructor/nearestDc)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `country` | `string` | Required | Country code determined by geo-ip |
| `this_dc` | `int` | Required | Number of current data center |
| `nearest_dc` | `int` | Required | Number of nearest data center |

## Type

[`NearestDc`](../../type/NearestDc/README.md)

## Related

[`dcOption`](../../constructor/dcOption/README.md) , [`updateDcOptions`](../../constructor/updateDcOptions/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
