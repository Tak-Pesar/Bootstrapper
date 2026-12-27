[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / UserStatus

# UserStatus

User online status

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/UserStatus/](https://tl.liveproto.dev/type/UserStatus/)
* Telegram docs : [core.telegram.org/type/UserStatus](https://core.telegram.org/type/UserStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`userStatusEmpty`](../../constructor/userStatusEmpty/README.md) | `#09d05049` | User status has not been set yet |
| [`userStatusOnline`](../../constructor/userStatusOnline/README.md) | `#edb93949` | Online status of the user |
| [`userStatusOffline`](../../constructor/userStatusOffline/README.md) | `#008c703f` | The user's offline status |
| [`userStatusRecently`](../../constructor/userStatusRecently/README.md) | `#7b197dc8` | Online status: last seen recently |
| [`userStatusLastWeek`](../../constructor/userStatusLastWeek/README.md) | `#541a1d1a` | Online status: last seen last week |
| [`userStatusLastMonth`](../../constructor/userStatusLastMonth/README.md) | `#65899777` | Online status: last seen last month |

## Signature

```tl
userStatusEmpty#9d05049 = UserStatus;
userStatusOnline#edb93949 expires:int = UserStatus;
userStatusOffline#8c703f was_online:int = UserStatus;
userStatusRecently#7b197dc8 flags:# by_me:flags.0?true = UserStatus;
userStatusLastWeek#541a1d1a flags:# by_me:flags.0?true = UserStatus;
userStatusLastMonth#65899777 flags:# by_me:flags.0?true = UserStatus;
```

## Used by

### Contained in 3

[`contactStatus`](../../constructor/contactStatus/README.md) , [`updateUserStatus`](../../constructor/updateUserStatus/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
