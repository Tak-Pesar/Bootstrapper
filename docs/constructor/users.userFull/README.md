[Overview](../../README.md) / [Constructors](../../constructors.md) / [users](../../constructors.md#users) / userFull

# users.userFull

Full user information

```tl
users.userFull#3b6d152e full_user:UserFull chats:Vector<Chat> users:Vector<User> = users.UserFull;
```

* ID : `#3b6d152e`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/users.userFull/](https://tl.liveproto.dev/constructor/users.userFull/)
* Telegram docs : [core.telegram.org/constructor/users.userFull](https://core.telegram.org/constructor/users.userFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `full_user` | [`UserFull`](../../type/UserFull/README.md) | Required | Full user information |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`users.UserFull`](../../type/users.UserFull/README.md)

## Related

[`users.users`](../../constructor/users.users/README.md) , [`users.usersSlice`](../../constructor/users.usersSlice/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
