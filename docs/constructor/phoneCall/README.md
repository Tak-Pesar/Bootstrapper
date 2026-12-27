[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCall

# phoneCall

Phone call, see here for more info on the full flow

```tl
phoneCall#30535af5 flags:# p2p_allowed:flags.5?true video:flags.6?true conference_supported:flags.8?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connections:Vector<PhoneConnection> start_date:int custom_parameters:flags.7?DataJSON = PhoneCall;
```

* ID : `#30535af5`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCall/](https://tl.liveproto.dev/constructor/phoneCall/)
* Telegram docs : [core.telegram.org/constructor/phoneCall](https://core.telegram.org/constructor/phoneCall)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `p2p_allowed` | `true` | Flag `flags.5` | Whether P2P connection to the other peer is allowed |
| `video` | `true` | Flag `flags.6` | Whether this is a video call |
| `conference_supported` | `true` | Flag `flags.8` | If set, the other party supports migrating the call to a conference call ; clients should only offer the migrate/"Add participants" option in the call UI when this flag is set |
| `id` | `long` | Required | Call ID |
| `access_hash` | `long` | Required | Access hash |
| `date` | `int` | Required | Date of creation of the call |
| `admin_id` | `long` | Required | User ID of the creator of the call |
| `participant_id` | `long` | Required | User ID of the other participant in the call |
| `g_a_or_b` | `bytes` | Required | Parameter for key exchange |
| `key_fingerprint` | `long` | Required | Key fingerprint |
| `protocol` | [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) | Required | Call protocol info to be passed to libtgvoip |
| `connections` | `Vector<`[`PhoneConnection`](../../type/PhoneConnection/README.md)`>` | Required | List of endpoints the user can connect to exchange call data |
| `start_date` | `int` | Required | When was the call actually started |
| `custom_parameters` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.7` | Custom JSON-encoded call parameters to be passed to tgcalls |

## Type

[`PhoneCall`](../../type/PhoneCall/README.md)

Other constructors of this type : [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md)

## Related

[`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
