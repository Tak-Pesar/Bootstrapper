[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PeerLocated

# PeerLocated

Geolocated peer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PeerLocated/](https://tl.liveproto.dev/type/PeerLocated/)
* Telegram docs : [core.telegram.org/type/PeerLocated](https://core.telegram.org/type/PeerLocated)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`peerLocated`](../../constructor/peerLocated/README.md) | `#ca461b5d` | Peer geolocated nearby |
| [`peerSelfLocated`](../../constructor/peerSelfLocated/README.md) | `#f8ec284b` | Current peer |

## Signature

```tl
peerLocated#ca461b5d peer:Peer expires:int distance:int = PeerLocated;
peerSelfLocated#f8ec284b expires:int = PeerLocated;
```

## Used by

### Contained in 1

[`updatePeerLocated`](../../constructor/updatePeerLocated/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
