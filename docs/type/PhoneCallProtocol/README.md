[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PhoneCallProtocol

# PhoneCallProtocol

Phone call protocol

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PhoneCallProtocol/](https://tl.liveproto.dev/type/PhoneCallProtocol/)
* Telegram docs : [core.telegram.org/type/PhoneCallProtocol](https://core.telegram.org/type/PhoneCallProtocol)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) | `#fc878fc8` | Protocol info for the VoIP library, see here for details on how to populate it |

## Signature

```tl
phoneCallProtocol#fc878fc8 flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int library_versions:Vector<string> = PhoneCallProtocol;
```

## Used by

### Accepted by 3

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md)

### Contained in 4

[`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md)

## Layer history

* [Layer 61](../../layer/61/README.md) : Added
