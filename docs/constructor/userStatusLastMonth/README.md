[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / userStatusLastMonth

# userStatusLastMonth

Online status: last seen last month

```tl
userStatusLastMonth#65899777 flags:# by_me:flags.0?true = UserStatus;
```

* ID : `#65899777`
* Schema : API , Layer 233
* Added : [Layer 19](../../layer/19/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/userStatusLastMonth/](https://tl.liveproto.dev/constructor/userStatusLastMonth/)
* Telegram docs : [core.telegram.org/constructor/userStatusLastMonth](https://core.telegram.org/constructor/userStatusLastMonth)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `by_me` | `true` | Flag `flags.0` | If set, the exact user status of this user is actually available to us, but to view it we must first purchase a Premium subscription, or allow this user to see our exact last online status. See here for more info |

## Type

[`UserStatus`](../../type/UserStatus/README.md)

Other constructors of this type : [`userStatusEmpty`](../../constructor/userStatusEmpty/README.md) , [`userStatusOnline`](../../constructor/userStatusOnline/README.md) , [`userStatusOffline`](../../constructor/userStatusOffline/README.md) , [`userStatusRecently`](../../constructor/userStatusRecently/README.md) , [`userStatusLastWeek`](../../constructor/userStatusLastWeek/README.md)

## Related

[`userStatusLastWeek`](../../constructor/userStatusLastWeek/README.md) , [`updateUserStatus`](../../constructor/updateUserStatus/README.md) , [`userStatusEmpty`](../../constructor/userStatusEmpty/README.md) , [`userStatusOffline`](../../constructor/userStatusOffline/README.md) , [`userStatusOnline`](../../constructor/userStatusOnline/README.md) , [`userStatusRecently`](../../constructor/userStatusRecently/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 172](../../layer/172/README.md) : Changed
* [Layer 19](../../layer/19/README.md) : Added
