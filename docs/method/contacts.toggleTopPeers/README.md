[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / toggleTopPeers

# contacts.toggleTopPeers

Enable/disable top peers

```tl
contacts.toggleTopPeers#8514bdda enabled:Bool = Bool;
```

* ID : `#8514bdda`
* Schema : API , Layer 233
* Added : [Layer 82](../../layer/82/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.toggleTopPeers/](https://tl.liveproto.dev/method/contacts.toggleTopPeers/)
* Telegram docs : [core.telegram.org/method/contacts.toggleTopPeers](https://core.telegram.org/method/contacts.toggleTopPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable/disable |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`contacts.resetTopPeerRating`](../../method/contacts.resetTopPeerRating/README.md) , [`contacts.getSponsoredPeers`](../../method/contacts.getSponsoredPeers/README.md)

## Layer history

* [Layer 82](../../layer/82/README.md) : Added
