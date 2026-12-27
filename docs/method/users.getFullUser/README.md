[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / getFullUser

# users.getFullUser

Returns extended user info by ID

```tl
users.getFullUser#b60f5918 id:InputUser = users.UserFull;
```

* ID : `#b60f5918`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.getFullUser/](https://tl.liveproto.dev/method/users.getFullUser/)
* Telegram docs : [core.telegram.org/method/users.getFullUser](https://core.telegram.org/method/users.getFullUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |

## Result

[`users.UserFull`](../../type/users.UserFull/README.md)

Constructors that can be returned : [`users.userFull`](../../constructor/users.userFull/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `USERNAME_OCCUPIED` | The provided username is already occupied |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`users.getUsers`](../../method/users.getUsers/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
