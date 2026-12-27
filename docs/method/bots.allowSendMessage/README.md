[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / allowSendMessage

# bots.allowSendMessage

Allow the specified bot to send us messages

```tl
bots.allowSendMessage#f132e3ef bot:InputUser = Updates;
```

* ID : `#f132e3ef`
* Schema : API , Layer 233
* Added : [Layer 162](../../layer/162/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.allowSendMessage/](https://tl.liveproto.dev/method/bots.allowSendMessage/)
* Telegram docs : [core.telegram.org/method/bots.allowSendMessage](https://core.telegram.org/method/bots.allowSendMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.canSendMessage`](../../method/bots.canSendMessage/README.md)

## Layer history

* [Layer 162](../../layer/162/README.md) : Added
