[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / editLocation

# channels.editLocation

Edit location of geogroup, see here for more info on geogroups

```tl
channels.editLocation#58e63f6d channel:InputChannel geo_point:InputGeoPoint address:string = Bool;
```

* ID : `#58e63f6d`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.editLocation/](https://tl.liveproto.dev/method/channels.editLocation/)
* Telegram docs : [core.telegram.org/method/channels.editLocation](https://core.telegram.org/method/channels.editLocation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Geogroup |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Required | New geolocation |
| `address` | `string` | Required | Address string |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `MEGAGROUP_GEO_REQUIRED` | This method can only be invoked on a geogroup |
| 400 | `MEGAGROUP_REQUIRED` | You can only use this method on a supergroup |

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
