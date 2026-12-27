[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / phoneConnection

# phoneConnection

DEPRECATED (libtgvoip): Identifies an endpoint that can be used to connect to the other user in a phone call

```tl
phoneConnection#9cc123c7 flags:# tcp:flags.0?true id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
```

* ID : `#9cc123c7`
* Schema : API , Layer 233
* Added : [Layer 61](../../layer/61/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/phoneConnection/](https://tl.liveproto.dev/constructor/phoneConnection/)
* Telegram docs : [core.telegram.org/constructor/phoneConnection](https://core.telegram.org/constructor/phoneConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `tcp` | `true` | Flag `flags.0` | Whether TCP should be used |
| `id` | `long` | Required | Endpoint ID |
| `ip` | `string` | Required | IP address of endpoint |
| `ipv6` | `string` | Required | IPv6 address of endpoint |
| `port` | `int` | Required | Port ID |
| `peer_tag` | `bytes` | Required | Our peer tag |

## Type

[`PhoneConnection`](../../type/PhoneConnection/README.md)

Other constructors of this type : [`phoneConnectionWebrtc`](../../constructor/phoneConnectionWebrtc/README.md)

## Related

[`phoneConnectionWebrtc`](../../constructor/phoneConnectionWebrtc/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`textPhone`](../../constructor/textPhone/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`inputCollectiblePhone`](../../constructor/inputCollectiblePhone/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Added
