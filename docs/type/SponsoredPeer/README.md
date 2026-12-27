[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SponsoredPeer

# SponsoredPeer

A sponsored peer

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SponsoredPeer/](https://tl.liveproto.dev/type/SponsoredPeer/)
* Telegram docs : [core.telegram.org/type/SponsoredPeer](https://core.telegram.org/type/SponsoredPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`sponsoredPeer`](../../constructor/sponsoredPeer/README.md) | `#c69708d3` | A sponsored peer |

## Signature

```tl
sponsoredPeer#c69708d3 flags:# random_id:bytes peer:Peer sponsor_info:flags.0?string additional_info:flags.1?string = SponsoredPeer;
```

## Used by

### Contained in 1

[`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
