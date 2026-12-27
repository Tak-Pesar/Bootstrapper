[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PhoneConnection

# PhoneConnection

Phone call connection

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PhoneConnection/](https://tl.liveproto.dev/type/PhoneConnection/)
* Telegram docs : [core.telegram.org/type/PhoneConnection](https://core.telegram.org/type/PhoneConnection)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phoneConnection`](../../constructor/phoneConnection/README.md) | `#9cc123c7` | DEPRECATED (libtgvoip): Identifies an endpoint that can be used to connect to the other user in a phone call |
| [`phoneConnectionWebrtc`](../../constructor/phoneConnectionWebrtc/README.md) | `#635fe375` | WebRTC connection parameters for a phone call |

## Signature

```tl
phoneConnection#9cc123c7 flags:# tcp:flags.0?true id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
phoneConnectionWebrtc#635fe375 flags:# turn:flags.0?true stun:flags.1?true id:long ip:string ipv6:string port:int username:string password:string = PhoneConnection;
```

## Used by

### Contained in 1

[`phoneCall`](../../constructor/phoneCall/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
