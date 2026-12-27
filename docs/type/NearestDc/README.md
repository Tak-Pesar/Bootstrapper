[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / NearestDc

# NearestDc

Object contains info on nearest data center

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/NearestDc/](https://tl.liveproto.dev/type/NearestDc/)
* Telegram docs : [core.telegram.org/type/NearestDc](https://core.telegram.org/type/NearestDc)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`nearestDc`](../../constructor/nearestDc/README.md) | `#8e1a1775` | Nearest data center, according to geo-ip |

## Signature

```tl
nearestDc#8e1a1775 country:string this_dc:int nearest_dc:int = NearestDc;
```

## Used by

### Returned by 1

[`help.getNearestDc`](../../method/help.getNearestDc/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
