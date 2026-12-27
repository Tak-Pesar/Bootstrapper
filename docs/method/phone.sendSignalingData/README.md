[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / sendSignalingData

# phone.sendSignalingData

Send VoIP signaling data for an ongoing phone call

```tl
phone.sendSignalingData#ff7a9383 peer:InputPhoneCall data:bytes = Bool;
```

* ID : `#ff7a9383`
* Schema : API , Layer 233
* Added : [Layer 114](../../layer/114/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.sendSignalingData/](https://tl.liveproto.dev/method/phone.sendSignalingData/)
* Telegram docs : [core.telegram.org/method/phone.sendSignalingData](https://core.telegram.org/method/phone.sendSignalingData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | Phone call |
| `data` | `bytes` | Required | Signaling payload |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_NOT_ACTIVE` | The specified call is not active |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Layer history

* [Layer 114](../../layer/114/README.md) : Added
