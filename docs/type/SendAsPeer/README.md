[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SendAsPeer

# SendAsPeer

Indicates a peer that can be used to send messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SendAsPeer/](https://tl.liveproto.dev/type/SendAsPeer/)
* Telegram docs : [core.telegram.org/type/SendAsPeer](https://core.telegram.org/type/SendAsPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`sendAsPeer`](../../constructor/sendAsPeer/README.md) | `#b81c7034` | Indicates a peer that can be used to send messages |

## Signature

```tl
sendAsPeer#b81c7034 flags:# premium_required:flags.0?true peer:Peer = SendAsPeer;
```

## Used by

### Contained in 1

[`channels.sendAsPeers`](../../constructor/channels.sendAsPeers/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
