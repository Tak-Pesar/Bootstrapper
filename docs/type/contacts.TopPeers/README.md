[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / TopPeers

# contacts.TopPeers

Top peers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.TopPeers/](https://tl.liveproto.dev/type/contacts.TopPeers/)
* Telegram docs : [core.telegram.org/type/contacts.TopPeers](https://core.telegram.org/type/contacts.TopPeers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md) | `#de266ef5` | Top peer info hasn't changed |
| [`contacts.topPeers`](../../constructor/contacts.topPeers/README.md) | `#70b772a8` | Top peers |
| [`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md) | `#b52c939d` | Top peers disabled |

## Signature

```tl
contacts.topPeersNotModified#de266ef5 = contacts.TopPeers;
contacts.topPeers#70b772a8 categories:Vector<TopPeerCategoryPeers> chats:Vector<Chat> users:Vector<User> = contacts.TopPeers;
contacts.topPeersDisabled#b52c939d = contacts.TopPeers;
```

## Used by

### Returned by 1

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
