[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / canSendMessage

# bots.canSendMessage

Check whether the specified bot can send us messages

```tl
bots.canSendMessage#1359f4e6 bot:InputUser = Bool;
```

* ID : `#1359f4e6`
* Schema : API , Layer 233
* Added : [Layer 162](../../layer/162/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.canSendMessage/](https://tl.liveproto.dev/method/bots.canSendMessage/)
* Telegram docs : [core.telegram.org/method/bots.canSendMessage](https://core.telegram.org/method/bots.canSendMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.allowSendMessage`](../../method/bots.allowSendMessage/README.md)

## Layer history

* [Layer 162](../../layer/162/README.md) : Added
