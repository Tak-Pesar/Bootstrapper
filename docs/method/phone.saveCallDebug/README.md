[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / saveCallDebug

# phone.saveCallDebug

Send phone call debug data to server

```tl
phone.saveCallDebug#277add7e peer:InputPhoneCall debug:DataJSON = Bool;
```

* ID : `#277add7e`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.saveCallDebug/](https://tl.liveproto.dev/method/phone.saveCallDebug/)
* Telegram docs : [core.telegram.org/method/phone.saveCallDebug](https://core.telegram.org/method/phone.saveCallDebug)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | Phone call |
| `debug` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Debug statistics obtained from tgcalls |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |

## Related

[`phone.saveCallLog`](../../method/phone.saveCallLog/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.saveDefaultGroupCallJoinAs`](../../method/phone.saveDefaultGroupCallJoinAs/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
