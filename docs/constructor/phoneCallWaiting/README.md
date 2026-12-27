[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCallWaiting

# phoneCallWaiting

Incoming phone call, see here for more info on the full flow

```tl
phoneCallWaiting#c5226f17 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
```

* ID : `#c5226f17`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCallWaiting/](https://tl.liveproto.dev/constructor/phoneCallWaiting/)
* Telegram docs : [core.telegram.org/constructor/phoneCallWaiting](https://core.telegram.org/constructor/phoneCallWaiting)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.6` | Is this a video call |
| `id` | `long` | Required | Call ID |
| `access_hash` | `long` | Required | Access hash |
| `date` | `int` | Required | Date |
| `admin_id` | `long` | Required | Admin ID |
| `participant_id` | `long` | Required | Participant ID |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Phone call protocol info |
| `receive_date` | `int` | Optional `flags.0` | When was the phone call received |

## Type

[`PhoneCall`](../../type/PhoneCall/README.md)

Other constructors of this type : [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md)

## Related

[`phoneCall`](../../constructor/phoneCall/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
