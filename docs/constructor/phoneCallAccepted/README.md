[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCallAccepted

# phoneCallAccepted

An accepted phone call, see here for more info on the full flow

```tl
phoneCallAccepted#3660c311 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
```

* ID : `#3660c311`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCallAccepted/](https://tl.liveproto.dev/constructor/phoneCallAccepted/)
* Telegram docs : [core.telegram.org/constructor/phoneCallAccepted](https://core.telegram.org/constructor/phoneCallAccepted)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `video` | `true` | Flag `flags.6` | Whether this is a video call |
| `id` | `long` | Required | ID of accepted phone call |
| `access_hash` | `long` | Required | Access hash of phone call |
| `date` | `int` | Required | When was the call accepted |
| `admin_id` | `long` | Required | ID of the call creator |
| `participant_id` | `long` | Required | ID of the other user in the call |
| `g_b` | `bytes` | Required | B parameter for secure E2E phone call key exchange |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Protocol to use for phone call |

## Type

[`PhoneCall`](../../type/PhoneCall/README.md)

Other constructors of this type : [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md)

## Related

[`phoneCall`](../../constructor/phoneCall/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
