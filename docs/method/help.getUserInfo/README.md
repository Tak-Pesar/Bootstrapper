[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getUserInfo

# help.getUserInfo

Can only be used by TSF members to obtain internal information

```tl
help.getUserInfo#38a08d3 user_id:InputUser = help.UserInfo;
```

* ID : `#038a08d3`
* Schema : API , Layer 233
* Added : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getUserInfo/](https://tl.liveproto.dev/method/help.getUserInfo/)
* Telegram docs : [core.telegram.org/method/help.getUserInfo](https://core.telegram.org/method/help.getUserInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |

## Result

[`help.UserInfo`](../../type/help.UserInfo/README.md)

Constructors that can be returned : [`help.userInfoEmpty`](../../constructor/help.userInfoEmpty/README.md) , [`help.userInfo`](../../constructor/help.userInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `USER_INVALID` | Invalid user provided |

## Related

[`help.editUserInfo`](../../method/help.editUserInfo/README.md) , [`help.getDeepLinkInfo`](../../method/help.getDeepLinkInfo/README.md)

## Layer history

* [Layer 89](../../layer/89/README.md) : Added
