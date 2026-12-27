[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendBotRequestedPeer

# messages.sendBotRequestedPeer

Send one or more chosen peers, as requested by a keyboardButtonRequestPeer button

```tl
messages.sendBotRequestedPeer#6c5cf2a7 flags:# peer:InputPeer msg_id:flags.0?int webapp_req_id:flags.1?string button_id:int requested_peers:Vector<InputPeer> = Updates;
```

* ID : `#6c5cf2a7`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendBotRequestedPeer/](https://tl.liveproto.dev/method/messages.sendBotRequestedPeer/)
* Telegram docs : [core.telegram.org/method/messages.sendBotRequestedPeer](https://core.telegram.org/method/messages.sendBotRequestedPeer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The bot that sent the keyboardButtonRequestPeer button |
| `msg_id` | `int` | Optional `flags.0` | ID of the message that contained the reply keyboard with the keyboardButtonRequestPeer button |
| `webapp_req_id` | `string` | Optional `flags.1` | If the button was prepared for a Mini App , the Mini App request ID returned by [bots.requestWebViewButton](../../method/bots.requestWebViewButton/README.md) |
| `button_id` | `int` | Required | The button\_id field from the keyboardButtonRequestPeer constructor |
| `requested_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | The chosen peers |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPeerSettings`](../../method/messages.getPeerSettings/README.md) , [`messages.togglePeerTranslations`](../../method/messages.togglePeerTranslations/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 169](../../layer/169/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Added
