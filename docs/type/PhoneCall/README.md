[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PhoneCall

# PhoneCall

Phone call

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PhoneCall/](https://tl.liveproto.dev/type/PhoneCall/)
* Telegram docs : [core.telegram.org/type/PhoneCall](https://core.telegram.org/type/PhoneCall)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) | `#5366c915` | Empty constructor |
| [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) | `#c5226f17` | Incoming phone call, see here for more info on the full flow |
| [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) | `#14b0ed0c` | Requested phone call, see here for more info on the full flow |
| [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) | `#3660c311` | An accepted phone call, see here for more info on the full flow |
| [`phoneCall`](../../constructor/phoneCall/README.md) | `#30535af5` | Phone call, see here for more info on the full flow |
| [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) | `#50ca4de1` | Indicates a discarded phone call, see here for more info on the full flow |

## Signature

```tl
phoneCallEmpty#5366c915 id:long = PhoneCall;
phoneCallWaiting#c5226f17 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
phoneCallRequested#14b0ed0c flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
phoneCallAccepted#3660c311 flags:# video:flags.6?true id:long access_hash:long date:int admin_id:long participant_id:long g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
phoneCall#30535af5 flags:# p2p_allowed:flags.5?true video:flags.6?true conference_supported:flags.8?true id:long access_hash:long date:int admin_id:long participant_id:long g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connections:Vector<PhoneConnection> start_date:int custom_parameters:flags.7?DataJSON = PhoneCall;
phoneCallDiscarded#50ca4de1 flags:# need_rating:flags.2?true need_debug:flags.3?true video:flags.6?true id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
```

## Used by

### Contained in 2

[`phone.phoneCall`](../../constructor/phone.phoneCall/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
