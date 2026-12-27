[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / editUserInfo

# help.editUserInfo

Internal use

```tl
help.editUserInfo#66b91b70 user_id:InputUser message:string entities:Vector<MessageEntity> = help.UserInfo;
```

* ID : `#66b91b70`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.editUserInfo/](https://tl.liveproto.dev/method/help.editUserInfo/)
* Telegram docs : [core.telegram.org/method/help.editUserInfo](https://core.telegram.org/method/help.editUserInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User |
| `message` | `string` | Required | Message |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Required | Message entities for styled text |

## Result

[`help.UserInfo`](../../type/help.UserInfo/README.md)

Constructors that can be returned : [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) , [`help.userInfo`](../../constructor/help.userInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ENTITY_BOUNDS_INVALID` | A specified entity offset or length is invalid, see here for info on how to properly compute the entity offset/length |
| 403 | `USER_INVALID` | Invalid user provided |

## Related

[`help.getUserInfo`](../../method/help.getUserInfo/README.md) , [`help.getDeepLinkInfo`](../../method/help.getDeepLinkInfo/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
