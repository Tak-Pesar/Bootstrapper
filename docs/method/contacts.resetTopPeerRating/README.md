[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / resetTopPeerRating

# contacts.resetTopPeerRating

Reset rating of top peer

```tl
contacts.resetTopPeerRating#1ae373ac category:TopPeerCategory peer:InputPeer = Bool;
```

* ID : `#1ae373ac`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.resetTopPeerRating/](https://tl.liveproto.dev/method/contacts.resetTopPeerRating/)
* Telegram docs : [core.telegram.org/method/contacts.resetTopPeerRating](https://core.telegram.org/method/contacts.resetTopPeerRating)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `category` | [`TopPeerCategory`](../../type/TopPeerCategory/README.md) | Required | Top peer category |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer whose rating should be reset |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`contacts.toggleTopPeers`](../../method/contacts.toggleTopPeers/README.md) , [`contacts.getSponsoredPeers`](../../method/contacts.getSponsoredPeers/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
