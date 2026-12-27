[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelLocation

# channelLocation

Geographical location of supergroup (geogroups)

```tl
channelLocation#209b82db geo_point:GeoPoint address:string = ChannelLocation;
```

* ID : `#209b82db`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelLocation/](https://tl.liveproto.dev/constructor/channelLocation/)
* Telegram docs : [core.telegram.org/constructor/channelLocation](https://core.telegram.org/constructor/channelLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `geo_point` | [`GeoPoint`](../../type/GeoPoint/README.md) | Required | Geographical location of supergroup |
| `address` | `string` | Required | Textual description of the address |

## Type

[`ChannelLocation`](../../type/ChannelLocation/README.md)

Other constructors of this type : [`channelLocationEmpty`](../../constructor/channelLocationEmpty/README.md)

## Related

[`channelLocationEmpty`](../../constructor/channelLocationEmpty/README.md) , [`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) , [`channel`](../../constructor/channel/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`channelForbidden`](../../constructor/channelForbidden/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`channelParticipant`](../../constructor/channelParticipant/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
