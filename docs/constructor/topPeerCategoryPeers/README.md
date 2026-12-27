[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / topPeerCategoryPeers

# topPeerCategoryPeers

Top peer category

```tl
topPeerCategoryPeers#fb834291 category:TopPeerCategory count:int peers:Vector<TopPeer> = TopPeerCategoryPeers;
```

* ID : `#fb834291`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/topPeerCategoryPeers/](https://tl.liveproto.dev/constructor/topPeerCategoryPeers/)
* Telegram docs : [core.telegram.org/constructor/topPeerCategoryPeers](https://core.telegram.org/constructor/topPeerCategoryPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `category` | [`TopPeerCategory`](../../type/TopPeerCategory/README.md) | Required | Top peer category of peers |
| `count` | `int` | Required | Count of peers |
| `peers` | `Vector<`[`TopPeer`](../../type/TopPeer/README.md)`>` | Required | Peers |

## Type

[`TopPeerCategoryPeers`](../../type/TopPeerCategoryPeers/README.md)

## Related

[`topPeerCategoryChannels`](../../constructor/topPeerCategoryChannels/README.md) , [`topPeerCategoryCorrespondents`](../../constructor/topPeerCategoryCorrespondents/README.md) , [`topPeerCategoryGroups`](../../constructor/topPeerCategoryGroups/README.md) , [`topPeerCategoryBotsApp`](../../constructor/topPeerCategoryBotsApp/README.md) , [`topPeerCategoryBotsInline`](../../constructor/topPeerCategoryBotsInline/README.md) , [`topPeerCategoryBotsPM`](../../constructor/topPeerCategoryBotsPM/README.md) , [`topPeerCategoryForwardChats`](../../constructor/topPeerCategoryForwardChats/README.md) , [`topPeerCategoryForwardUsers`](../../constructor/topPeerCategoryForwardUsers/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
