[Overview](../../README.md) / [Types](../../types.md) / [users](../../types.md#users) / UserFull

# users.UserFull

Full user information, with attached context peers for reactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/users.UserFull/](https://tl.liveproto.dev/type/users.UserFull/)
* Telegram docs : [core.telegram.org/type/users.UserFull](https://core.telegram.org/type/users.UserFull)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`users.userFull`](../../constructor/users.userFull/README.md) | `#3b6d152e` | Full user information |

## Signature

```tl
users.userFull#3b6d152e full_user:UserFull chats:Vector<Chat> users:Vector<User> = users.UserFull;
```

## Used by

### Returned by 1

[`users.getFullUser`](../../method/users.getFullUser/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
