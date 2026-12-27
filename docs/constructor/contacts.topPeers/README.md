[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / topPeers

# contacts.topPeers

Top peers

```tl
contacts.topPeers#70b772a8 categories:Vector<TopPeerCategoryPeers> chats:Vector<Chat> users:Vector<User> = contacts.TopPeers;
```

* ID : `#70b772a8`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.topPeers/](https://tl.liveproto.dev/constructor/contacts.topPeers/)
* Telegram docs : [core.telegram.org/constructor/contacts.topPeers](https://core.telegram.org/constructor/contacts.topPeers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `categories` | `Vector<`[`TopPeerCategoryPeers`](../../type/TopPeerCategoryPeers/README.md)`>` | Required | Top peers by top peer category |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`contacts.TopPeers`](../../type/contacts.TopPeers/README.md)

Other constructors of this type : [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md) , [`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md)

## Related

[`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md) , [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md) , [`contacts.resolvedPeer`](../../constructor/contacts.resolvedPeer/README.md) , [`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md) , [`contacts.sponsoredPeersEmpty`](../../constructor/contacts.sponsoredPeersEmpty/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
