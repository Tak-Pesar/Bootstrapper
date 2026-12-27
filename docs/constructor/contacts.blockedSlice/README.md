[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / blockedSlice

# contacts.blockedSlice

Incomplete list of blocked users

```tl
contacts.blockedSlice#e1664194 count:int blocked:Vector<PeerBlocked> chats:Vector<Chat> users:Vector<User> = contacts.Blocked;
```

* ID : `#e1664194`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.blockedSlice/](https://tl.liveproto.dev/constructor/contacts.blockedSlice/)
* Telegram docs : [core.telegram.org/constructor/contacts.blockedSlice](https://core.telegram.org/constructor/contacts.blockedSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of elements in the list |
| `blocked` | `Vector<`[`PeerBlocked`](../../type/PeerBlocked/README.md)`>` | Required | List of blocked users |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Blocked chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users |

## Type

[`contacts.Blocked`](../../type/contacts.Blocked/README.md)

Other constructors of this type : [`contacts.blocked`](../../constructor/contacts.blocked/README.md)

## Related

[`contacts.blocked`](../../constructor/contacts.blocked/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
