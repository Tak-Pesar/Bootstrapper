[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / getUsers

# users.getUsers

Returns basic user info according to their identifiers

```tl
users.getUsers#d91a548 id:Vector<InputUser> = Vector<User>;
```

* ID : `#0d91a548`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.getUsers/](https://tl.liveproto.dev/method/users.getUsers/)
* Telegram docs : [core.telegram.org/method/users.getUsers](https://core.telegram.org/method/users.getUsers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | List of user identifiers |

## Result

`Vector<`[`User`](../../type/User/README.md)`>`

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `FROM_MESSAGE_BOT_DISABLED` | Bots can't use fromMessage min constructors |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`users.getFullUser`](../../method/users.getFullUser/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
