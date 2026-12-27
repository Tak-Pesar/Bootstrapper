[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / UserInfo

# help.UserInfo

User info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.UserInfo/](https://tl.liveproto.dev/type/help.UserInfo/)
* Telegram docs : [core.telegram.org/type/help.UserInfo](https://core.telegram.org/type/help.UserInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) | `#f3ae2eed` | Internal use |
| [`help.userInfo`](../../constructor/help.userInfo/README.md) | `#01eb3758` | Internal use |

## Signature

```tl
help.userInfoEmpty#f3ae2eed = help.UserInfo;
help.userInfo#1eb3758 message:string entities:Vector<MessageEntity> author:string date:int = help.UserInfo;
```

## Used by

### Returned by 2

[`help.editUserInfo`](../../method/help.editUserInfo/README.md) , [`help.getUserInfo`](../../method/help.getUserInfo/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
