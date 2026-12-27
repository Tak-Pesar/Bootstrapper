[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportSpam

# messages.reportSpam

Report a new incoming chat for spam, if the peer settings of the chat allow us to do that

```tl
messages.reportSpam#cf1592db peer:InputPeer = Bool;
```

* ID : `#cf1592db`
* Schema : API , Layer 233
* Added : [Layer 37](../../layer/37/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportSpam/](https://tl.liveproto.dev/method/messages.reportSpam/)
* Telegram docs : [core.telegram.org/method/messages.reportSpam](https://core.telegram.org/method/messages.reportSpam)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer to report |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md)

## Layer history

* [Layer 37](../../layer/37/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
