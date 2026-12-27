[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCallDiscarded

# phoneCallDiscarded

Indicates a discarded phone call, see here for more info on the full flow

```tl
phoneCallDiscarded#50ca4de1 flags:# need_rating:flags.2?true need_debug:flags.3?true video:flags.6?true id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
```

* ID : `#50ca4de1`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCallDiscarded/](https://tl.liveproto.dev/constructor/phoneCallDiscarded/)
* Telegram docs : [core.telegram.org/constructor/phoneCallDiscarded](https://core.telegram.org/constructor/phoneCallDiscarded)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `need_rating` | `true` | Flag `flags.2` | Whether the server required the user to rate the call |
| `need_debug` | `true` | Flag `flags.3` | Whether the server required the client to send the libtgvoip call debug data |
| `video` | `true` | Flag `flags.6` | Whether the call was a video call |
| `id` | `long` | Required | Call ID |
| `reason` | [`PhoneCallDiscardReason`](../../type/PhoneCallDiscardReason/README.md) | Optional `flags.0` | Why was the phone call discarded |
| `duration` | `int` | Optional `flags.1` | Duration of the phone call in seconds |

## Type

[`PhoneCall`](../../type/PhoneCall/README.md)

Other constructors of this type : [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md)

## Related

[`phoneCall`](../../constructor/phoneCall/README.md) , [`groupCallDiscarded`](../../constructor/groupCallDiscarded/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
