[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / SponsoredPeers

# contacts.SponsoredPeers

A list of sponsored peers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.SponsoredPeers/](https://tl.liveproto.dev/type/contacts.SponsoredPeers/)
* Telegram docs : [core.telegram.org/type/contacts.SponsoredPeers](https://core.telegram.org/type/contacts.SponsoredPeers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.sponsoredPeersEmpty`](../../constructor/contacts.sponsoredPeersEmpty/README.md) | `#ea32b4b1` | There are no sponsored peers for this query |
| [`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md) | `#eb032884` | Sponsored peers |

## Signature

```tl
contacts.sponsoredPeersEmpty#ea32b4b1 = contacts.SponsoredPeers;
contacts.sponsoredPeers#eb032884 peers:Vector<SponsoredPeer> chats:Vector<Chat> users:Vector<User> = contacts.SponsoredPeers;
```

## Used by

### Returned by 1

[`contacts.getSponsoredPeers`](../../method/contacts.getSponsoredPeers/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
