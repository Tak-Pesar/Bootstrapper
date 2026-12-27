[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / resolvedPeer

# contacts.resolvedPeer

Resolved peer

```tl
contacts.resolvedPeer#7f077ad9 peer:Peer chats:Vector<Chat> users:Vector<User> = contacts.ResolvedPeer;
```

* ID : `#7f077ad9`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.resolvedPeer/](https://tl.liveproto.dev/constructor/contacts.resolvedPeer/)
* Telegram docs : [core.telegram.org/constructor/contacts.resolvedPeer](https://core.telegram.org/constructor/contacts.resolvedPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The peer |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`contacts.ResolvedPeer`](../../type/contacts.ResolvedPeer/README.md)

## Related

[`contacts.sponsoredPeers`](../../constructor/contacts.sponsoredPeers/README.md) , [`contacts.topPeers`](../../constructor/contacts.topPeers/README.md) , [`contacts.sponsoredPeersEmpty`](../../constructor/contacts.sponsoredPeersEmpty/README.md) , [`contacts.topPeersDisabled`](../../constructor/contacts.topPeersDisabled/README.md) , [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
