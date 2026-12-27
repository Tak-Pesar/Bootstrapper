[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / receivedCall

# phone.receivedCall

Optional: notify the server that the user is currently busy in a call: this will automatically refuse all incoming phone calls until the current phone call is ended, see here for more info on the full flow

```tl
phone.receivedCall#17d54f61 peer:InputPhoneCall = Bool;
```

* ID : `#17d54f61`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.receivedCall/](https://tl.liveproto.dev/method/phone.receivedCall/)
* Telegram docs : [core.telegram.org/method/phone.receivedCall](https://core.telegram.org/method/phone.receivedCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPhoneCall`](../../type/InputPhoneCall/README.md) | Required | The phone call we're currently in |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CALL_ALREADY_DECLINED` | The call was already declined |
| 400 | `CALL_PEER_INVALID` | The provided call peer object is invalid |

## Related

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createConferenceCall`](../../method/phone.createConferenceCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Added
