[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / updateUserEmojiStatus

# bots.updateUserEmojiStatus

Change the emoji status of a user (invoked by bots, see here for more info on the full flow)

```tl
bots.updateUserEmojiStatus#ed9f30c5 user_id:InputUser emoji_status:EmojiStatus = Bool;
```

* ID : `#ed9f30c5`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.updateUserEmojiStatus/](https://tl.liveproto.dev/method/bots.updateUserEmojiStatus/)
* Telegram docs : [core.telegram.org/method/bots.updateUserEmojiStatus](https://core.telegram.org/method/bots.updateUserEmojiStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user whose emoji status should be changed |
| `emoji_status` | [`EmojiStatus`](../../type/EmojiStatus/README.md) | Required | The emoji status |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 403 | `USER_PERMISSION_DENIED` | The user hasn't granted or has revoked the bot's access to change their emoji status using [bots.toggleUserEmojiStatusPermission](../../method/bots.toggleUserEmojiStatusPermission/README.md) |

## Related

[`bots.toggleUserEmojiStatusPermission`](../../method/bots.toggleUserEmojiStatusPermission/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
