[Overview](../../README.md) / [Constructors](../../constructors.md) / [users](../../constructors.md#users) / usersSlice

# users.usersSlice

Describes a partial list of users

```tl
users.usersSlice#315a4974 count:int users:Vector<User> = users.Users;
```

* ID : `#315a4974`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/users.usersSlice/](https://tl.liveproto.dev/constructor/users.usersSlice/)
* Telegram docs : [core.telegram.org/constructor/users.usersSlice](https://core.telegram.org/constructor/users.usersSlice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of users (bigger than the users specified in users) |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Subset of users |

## Type

[`users.Users`](../../type/users.Users/README.md)

Other constructors of this type : [`users.users`](../../constructor/users.users/README.md)

## Related

[`users.users`](../../constructor/users.users/README.md) , [`users.userFull`](../../constructor/users.userFull/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
