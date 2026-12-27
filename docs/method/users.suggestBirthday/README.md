[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / suggestBirthday

# users.suggestBirthday

Suggest a birthday to another user, see here for more info on birthdays in the API

```tl
users.suggestBirthday#fc533372 id:InputUser birthday:Birthday = Updates;
```

* ID : `#fc533372`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.suggestBirthday/](https://tl.liveproto.dev/method/users.suggestBirthday/)
* Telegram docs : [core.telegram.org/method/users.suggestBirthday](https://core.telegram.org/method/users.suggestBirthday)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user that will receive the suggested birthday date |
| `birthday` | [`Birthday`](../../type/Birthday/README.md) | Required | The birthday to suggest |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BIRTHDAY_ALREADY` | The target user already has a birthday set |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
