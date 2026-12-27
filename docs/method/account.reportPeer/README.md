[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / reportPeer

# account.reportPeer

Report a peer for violation of telegram's Terms of Service

```tl
account.reportPeer#c5ba3d86 peer:InputPeer reason:ReportReason message:string = Bool;
```

* ID : `#c5ba3d86`
* Schema : API , Layer 233
* Added : [Layer 43](../../layer/43/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.reportPeer/](https://tl.liveproto.dev/method/account.reportPeer/)
* Telegram docs : [core.telegram.org/method/account.reportPeer](https://core.telegram.org/method/account.reportPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer to report |
| `reason` | [`ReportReason`](../../type/ReportReason/README.md) | Required | The reason why this peer is being reported |
| `message` | `string` | Required | Comment for report moderation |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.disablePeerConnectedBot`](../../method/account.disablePeerConnectedBot/README.md)

## Layer history

* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 43](../../layer/43/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
