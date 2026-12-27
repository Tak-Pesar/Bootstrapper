[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setCustomVerification

# bots.setCustomVerification

Verify a user or chat on behalf of an organization

```tl
bots.setCustomVerification#f4946757 flags:# enabled:flags.1?true bot:flags.0?InputUser peer:InputPeer custom_description:flags.2?TextWithEntities = Bool;
```

* ID : `#f4946757`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setCustomVerification/](https://tl.liveproto.dev/method/bots.setCustomVerification/)
* Telegram docs : [core.telegram.org/method/bots.setCustomVerification](https://core.telegram.org/method/bots.setCustomVerification)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `enabled` | `true` | Flag `flags.1` | If set, adds the verification; otherwise removes verification |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.0` | Must not be set if invoked by a bot, must be set to the ID of an owned bot if invoked by a user |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer to verify |
| `custom_description` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.2` | Custom description for the verification, the UTF-8 length limit for this field is contained in bot\_verification\_description\_length\_limit . If not set, Was verified by organization "organization\_name" will be used as description |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 403 | `BOT_VERIFIER_FORBIDDEN` | This bot cannot assign verification icons |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`bots.sendCustomRequest`](../../method/bots.sendCustomRequest/README.md) , [`bots.invokeWebViewCustomMethod`](../../method/bots.invokeWebViewCustomMethod/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
