[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneCallProtocol

# phoneCallProtocol

Protocol info for the VoIP library, see here for details on how to populate it

```tl
phoneCallProtocol#fc878fc8 flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int library_versions:Vector<string> = PhoneCallProtocol;
```

* ID : `#fc878fc8`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneCallProtocol/](https://tl.liveproto.dev/constructor/phoneCallProtocol/)
* Telegram docs : [core.telegram.org/constructor/phoneCallProtocol](https://core.telegram.org/constructor/phoneCallProtocol)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `udp_p2p` | `true` | Flag `flags.0` | Whether to allow P2P connection to the other participant |
| `udp_reflector` | `true` | Flag `flags.1` | Whether to allow connection to the other participants through the reflector servers |
| `min_layer` | `int` | Required | Minimum layer for remote libtgvoip |
| `max_layer` | `int` | Required | Maximum layer for remote libtgvoip |
| `library_versions` | `Vector<string>` | Required | When using [phone.requestCall](../../method/phone.requestCall/README.md) and [phone.acceptCall](../../method/phone.acceptCall/README.md), specify all library versions supported by the client. The server will merge and choose the best library version supported by both peers, returning only the best value in the result of the callee's [phone.acceptCall](../../method/phone.acceptCall/README.md) and in the [phoneCallAccepted](../../constructor/phoneCallAccepted/README.md) update received by the caller |

## Type

[`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md)

## Related

[`phoneCall`](../../constructor/phoneCall/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
