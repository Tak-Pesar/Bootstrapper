[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / Found

# contacts.Found

Object contains info on users found by name substring and auxiliary data

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.Found/](https://tl.liveproto.dev/type/contacts.Found/)
* Telegram docs : [core.telegram.org/type/contacts.Found](https://core.telegram.org/type/contacts.Found)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.found`](../../constructor/contacts.found/README.md) | `#b3134d9d` | Users found by name substring and auxiliary data |

## Signature

```tl
contacts.found#b3134d9d my_results:Vector<Peer> results:Vector<Peer> chats:Vector<Chat> users:Vector<User> = contacts.Found;
```

## Used by

### Returned by 1

[`contacts.search`](../../method/contacts.search/README.md)

## Layer history

* [Layer 18](../../layer/18/README.md) : Added
