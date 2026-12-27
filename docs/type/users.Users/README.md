[Overview](../../README.md) / [Types](../../types.md) / [users](../../types.md#users) / Users

# users.Users

Describes a list of users (or bots)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/users.Users/](https://tl.liveproto.dev/type/users.Users/)
* Telegram docs : [core.telegram.org/type/users.Users](https://core.telegram.org/type/users.Users)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`users.users`](../../constructor/users.users/README.md) | `#62d706b8` | Describes a list of users (or bots) |
| [`users.usersSlice`](../../constructor/users.usersSlice/README.md) | `#315a4974` | Describes a partial list of users |

## Signature

```tl
users.users#62d706b8 users:Vector<User> = users.Users;
users.usersSlice#315a4974 count:int users:Vector<User> = users.Users;
```

## Used by

### Returned by 1

[`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
