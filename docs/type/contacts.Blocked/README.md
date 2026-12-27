[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / Blocked

# contacts.Blocked

Info on users from the current user's black list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.Blocked/](https://tl.liveproto.dev/type/contacts.Blocked/)
* Telegram docs : [core.telegram.org/type/contacts.Blocked](https://core.telegram.org/type/contacts.Blocked)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.blocked`](../../constructor/contacts.blocked/README.md) | `#0ade1591` | Full list of blocked users |
| [`contacts.blockedSlice`](../../constructor/contacts.blockedSlice/README.md) | `#e1664194` | Incomplete list of blocked users |

## Signature

```tl
contacts.blocked#ade1591 blocked:Vector<PeerBlocked> chats:Vector<Chat> users:Vector<User> = contacts.Blocked;
contacts.blockedSlice#e1664194 count:int blocked:Vector<PeerBlocked> chats:Vector<Chat> users:Vector<User> = contacts.Blocked;
```

## Used by

### Returned by 1

[`contacts.getBlocked`](../../method/contacts.getBlocked/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
