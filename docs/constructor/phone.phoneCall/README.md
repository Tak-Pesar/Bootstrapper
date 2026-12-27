[Overview](../../README.md) / [Constructors](../../constructors.md) / [phone](../../constructors.md#phone) / phoneCall

# phone.phoneCall

A VoIP phone call

```tl
phone.phoneCall#ec82e140 phone_call:PhoneCall users:Vector<User> = phone.PhoneCall;
```

* ID : `#ec82e140`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phone.phoneCall/](https://tl.liveproto.dev/constructor/phone.phoneCall/)
* Telegram docs : [core.telegram.org/constructor/phone.phoneCall](https://core.telegram.org/constructor/phone.phoneCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_call` | [`PhoneCall`](../../type/PhoneCall/README.md) | Required | The VoIP phone call |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | VoIP phone call participants |

## Type

[`phone.PhoneCall`](../../type/phone.PhoneCall/README.md)

## Related

[`phone.groupCall`](../../constructor/phone.groupCall/README.md) , [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) , [`phone.exportedGroupCallInvite`](../../constructor/phone.exportedGroupCallInvite/README.md) , [`phone.groupCallStreamChannels`](../../constructor/phone.groupCallStreamChannels/README.md) , [`phone.groupCallStreamRtmpUrl`](../../constructor/phone.groupCallStreamRtmpUrl/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Added
