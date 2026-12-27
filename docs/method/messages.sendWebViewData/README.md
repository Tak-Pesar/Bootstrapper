[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendWebViewData

# messages.sendWebViewData

Used by the user to relay data from an opened reply keyboard bot mini app to the bot that owns it

```tl
messages.sendWebViewData#dc0242c8 bot:InputUser random_id:long button_text:string data:string = Updates;
```

* ID : `#dc0242c8`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendWebViewData/](https://tl.liveproto.dev/method/messages.sendWebViewData/)
* Telegram docs : [core.telegram.org/method/messages.sendWebViewData](https://core.telegram.org/method/messages.sendWebViewData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot that owns the web app |
| `random_id` | `long` | Required | Unique client message ID to prevent duplicate sending of the same event. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `button_text` | `string` | Required | Text of the keyboardButtonSimpleWebView that was pressed to open the web app |
| `data` | `string` | Required | Data to relay to the bot, obtained from a web\_app\_data\_send JS event |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.prolongWebView`](../../method/messages.prolongWebView/README.md) , [`messages.requestWebView`](../../method/messages.requestWebView/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.requestChatJoinWebView`](../../method/messages.requestChatJoinWebView/README.md) , [`messages.editWidgetData`](../../method/messages.editWidgetData/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
