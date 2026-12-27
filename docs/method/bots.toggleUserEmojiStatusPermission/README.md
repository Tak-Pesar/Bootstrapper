[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / toggleUserEmojiStatusPermission

# bots.toggleUserEmojiStatusPermission

Allow or prevent a bot from changing our emoji status

```tl
bots.toggleUserEmojiStatusPermission#6de6392 bot:InputUser enabled:Bool = Bool;
```

* ID : `#06de6392`
* Schema : API , Layer 233
* Added : [Layer 193](../../layer/193/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.toggleUserEmojiStatusPermission/](https://tl.liveproto.dev/method/bots.toggleUserEmojiStatusPermission/)
* Telegram docs : [core.telegram.org/method/bots.toggleUserEmojiStatusPermission](https://core.telegram.org/method/bots.toggleUserEmojiStatusPermission)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Whether to allow or prevent the bot from changing our emoji status |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.updateUserEmojiStatus`](../../method/bots.updateUserEmojiStatus/README.md)

## Layer history

* [Layer 193](../../layer/193/README.md) : Added
