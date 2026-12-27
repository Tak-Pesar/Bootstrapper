[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / editCloseFriends

# contacts.editCloseFriends

Edit the close friends list, see here for more info

```tl
contacts.editCloseFriends#ba6705f0 id:Vector<long> = Bool;
```

* ID : `#ba6705f0`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.editCloseFriends/](https://tl.liveproto.dev/method/contacts.editCloseFriends/)
* Telegram docs : [core.telegram.org/method/contacts.editCloseFriends](https://core.telegram.org/method/contacts.editCloseFriends)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<long>` | Required | Full list of user IDs of close friends, see here for more info |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Added
