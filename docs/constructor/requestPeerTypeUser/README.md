[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / requestPeerTypeUser

# requestPeerTypeUser

Choose a user

```tl
requestPeerTypeUser#5f3b8a00 flags:# bot:flags.0?Bool premium:flags.1?Bool = RequestPeerType;
```

* ID : `#5f3b8a00`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/requestPeerTypeUser/](https://tl.liveproto.dev/constructor/requestPeerTypeUser/)
* Telegram docs : [core.telegram.org/constructor/requestPeerTypeUser](https://core.telegram.org/constructor/requestPeerTypeUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | Whether to allow choosing only bots |
| `premium` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | Whether to allow choosing only Premium users |

## Type

[`RequestPeerType`](../../type/RequestPeerType/README.md)

Other constructors of this type : [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md)

## Related

[`buttonTypeRequestPeer`](../../constructor/buttonTypeRequestPeer/README.md) , [`requestPeerTypeBroadcast`](../../constructor/requestPeerTypeBroadcast/README.md) , [`requestPeerTypeChat`](../../constructor/requestPeerTypeChat/README.md) , [`inputButtonTypeRequestPeer`](../../constructor/inputButtonTypeRequestPeer/README.md) , [`requestPeerTypeCreateBot`](../../constructor/requestPeerTypeCreateBot/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`requestedPeerUser`](../../constructor/requestedPeerUser/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
