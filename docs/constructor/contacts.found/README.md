[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / found

# contacts.found

Users found by name substring and auxiliary data

```tl
contacts.found#b3134d9d my_results:Vector<Peer> results:Vector<Peer> chats:Vector<Chat> users:Vector<User> = contacts.Found;
```

* ID : `#b3134d9d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.found/](https://tl.liveproto.dev/constructor/contacts.found/)
* Telegram docs : [core.telegram.org/constructor/contacts.found](https://core.telegram.org/constructor/contacts.found)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `my_results` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | Personalized results |
| `results` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | List of found user identifiers |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Found chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users |

## Type

[`contacts.Found`](../../type/contacts.Found/README.md)

## Layer history

* [Layer 74](../../layer/74/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
