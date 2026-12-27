[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPhoneCall

# InputPhoneCall

Phone call

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPhoneCall/](https://tl.liveproto.dev/type/InputPhoneCall/)
* Telegram docs : [core.telegram.org/type/InputPhoneCall](https://core.telegram.org/type/InputPhoneCall)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) | `#1e36fded` | Identifies a phone call |

## Signature

```tl
inputPhoneCall#1e36fded id:long access_hash:long = InputPhoneCall;
```

## Used by

### Accepted by 8

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.saveCallDebug`](../../method/phone.saveCallDebug/README.md) , [`phone.saveCallLog`](../../method/phone.saveCallLog/README.md) , [`phone.sendSignalingData`](../../method/phone.sendSignalingData/README.md) , [`phone.setCallRating`](../../method/phone.setCallRating/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Added
