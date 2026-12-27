[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelLocation

# ChannelLocation

Geographical location of supergroup (geogroups)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelLocation/](https://tl.liveproto.dev/type/ChannelLocation/)
* Telegram docs : [core.telegram.org/type/ChannelLocation](https://core.telegram.org/type/ChannelLocation)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelLocationEmpty`](../../constructor/channelLocationEmpty/README.md) | `#bfb5ad8b` | No location (normal supergroup) |
| [`channelLocation`](../../constructor/channelLocation/README.md) | `#209b82db` | Geographical location of supergroup (geogroups) |

## Signature

```tl
channelLocationEmpty#bfb5ad8b = ChannelLocation;
channelLocation#209b82db geo_point:GeoPoint address:string = ChannelLocation;
```

## Used by

### Contained in 2

[`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) , [`channelFull`](../../constructor/channelFull/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
