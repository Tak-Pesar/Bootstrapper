[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCallRequested

# phoneCallRequested

Requested phone call, see here for more info on the full flow

```tl
phoneCallRequested#14b0ed0c flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
```

* ID : `#14b0ed0c`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCallRequested/](https://tl.liveproto.dev/constructor/phoneCallRequested/)
* Telegram docs : [core.telegram.org/constructor/phoneCallRequested](https://core.telegram.org/constructor/phoneCallRequested)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.6` | Whether this is a video call |
| `id` | `long` | Required | Phone call ID |
| `access_hash` | `long` | Required | Access hash |
| `date` | `int` | Required | When was the phone call created |
| `admin_id` | `long` | Required | ID of the creator of the phone call |
| `participant_id` | `long` | Required | ID of the other participant of the phone call |
| `g_a_hash` | `bytes` | Required | Parameter for key exchange |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Call protocol info to be passed to libtgvoip |

## Type

[`PhoneCall`](../../type/PhoneCall/README.md)

Other constructors of this type : [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md)

## Related

[`phoneCall`](../../constructor/phoneCall/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
