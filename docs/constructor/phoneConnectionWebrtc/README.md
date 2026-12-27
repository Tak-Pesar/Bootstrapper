[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneConnectionWebrtc

# phoneConnectionWebrtc

WebRTC connection parameters for a phone call

```tl
phoneConnectionWebrtc#635fe375 flags:# turn:flags.0?true stun:flags.1?true id:long ip:string ipv6:string port:int username:string password:string = PhoneConnection;
```

* ID : `#635fe375`
* Schema : API , Layer 233
* Added : [Layer 117](../../layer/117/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneConnectionWebrtc/](https://tl.liveproto.dev/constructor/phoneConnectionWebrtc/)
* Telegram docs : [core.telegram.org/constructor/phoneConnectionWebrtc](https://core.telegram.org/constructor/phoneConnectionWebrtc)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `turn` | `true` | Flag `flags.0` | Whether this is a TURN endpoint |
| `stun` | `true` | Flag `flags.1` | Whether this is a STUN endpoint |
| `id` | `long` | Required | Endpoint ID |
| `ip` | `string` | Required | IP address |
| `ipv6` | `string` | Required | IPv6 address |
| `port` | `int` | Required | Port |
| `username` | `string` | Required | Username |
| `password` | `string` | Required | Password |

## Type

[`PhoneConnection`](../../type/PhoneConnection/README.md)

Other constructors of this type : [`phoneConnection`](../../constructor/phoneConnection/README.md)

## Related

[`phoneConnection`](../../constructor/phoneConnection/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`textPhone`](../../constructor/textPhone/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`inputCollectiblePhone`](../../constructor/inputCollectiblePhone/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md)

## Layer history

* [Layer 117](../../layer/117/README.md) : Added
