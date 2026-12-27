[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / ResolvedPeer

# contacts.ResolvedPeer

Peer returned after resolving a @username

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.ResolvedPeer/](https://tl.liveproto.dev/type/contacts.ResolvedPeer/)
* Telegram docs : [core.telegram.org/type/contacts.ResolvedPeer](https://core.telegram.org/type/contacts.ResolvedPeer)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.resolvedPeer`](../../constructor/contacts.resolvedPeer/README.md) | `#7f077ad9` | Resolved peer |

## Signature

```tl
contacts.resolvedPeer#7f077ad9 peer:Peer chats:Vector<Chat> users:Vector<User> = contacts.ResolvedPeer;
```

## Used by

### Returned by 2

[`contacts.resolvePhone`](../../method/contacts.resolvePhone/README.md) , [`contacts.resolveUsername`](../../method/contacts.resolveUsername/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
