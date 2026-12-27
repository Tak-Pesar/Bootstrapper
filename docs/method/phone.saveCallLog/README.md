[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / saveCallLog

# phone.saveCallLog

Deprecated: send libtgvoip phone call debug information

```tl
phone.saveCallLog#41248786 peer:InputPhoneCall file:InputFile = Bool;
```

* ID : `#41248786`
* Schema : API , Layer 233
* Added : [Layer 142](../../layer/142/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.saveCallLog/](https://tl.liveproto.dev/method/phone.saveCallLog/)
* Telegram docs : [core.telegram.org/method/phone.saveCallLog](https://core.telegram.org/method/phone.saveCallLog)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | Phone call |
| `file` | [`InputFile`](../../type/InputFile/README.md) | Required | Libtgvoip logs |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Related

[`phone.saveCallDebug`](../../method/phone.saveCallDebug/README.md) , [`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.saveDefaultGroupCallJoinAs`](../../method/phone.saveDefaultGroupCallJoinAs/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Added
