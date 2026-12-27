[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / blocked

# contacts.blocked

Full list of blocked users

```tl
contacts.blocked#ade1591 blocked:Vector<PeerBlocked> chats:Vector<Chat> users:Vector<User> = contacts.Blocked;
```

* ID : `#0ade1591`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.blocked/](https://tl.liveproto.dev/constructor/contacts.blocked/)
* Telegram docs : [core.telegram.org/constructor/contacts.blocked](https://core.telegram.org/constructor/contacts.blocked)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `blocked` | `Vector<`[`PeerBlocked`](../../type/PeerBlocked/README.md)`>` | Required | List of blocked users |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Blocked chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users |

## Type

[`contacts.Blocked`](../../type/contacts.Blocked/README.md)

Other constructors of this type : [`contacts.blockedSlice`](../../constructor/contacts.blockedSlice/README.md)

## Related

[`contacts.blockedSlice`](../../constructor/contacts.blockedSlice/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
