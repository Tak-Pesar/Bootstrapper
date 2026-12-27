[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / startBot

# messages.startBot

Start a conversation with a bot using a deep linking parameter

```tl
messages.startBot#e6df7378 bot:InputUser peer:InputPeer random_id:long start_param:string = Updates;
```

* ID : `#e6df7378`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.startBot/](https://tl.liveproto.dev/method/messages.startBot/)
* Telegram docs : [core.telegram.org/method/messages.startBot](https://core.telegram.org/method/messages.startBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where to start the bot, can be the bot's private chat or a group |
| `random_id` | `long` | Required | Random ID to avoid resending the same message. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `start_param` | `string` | Required | Deep linking parameter |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 500 | `RANDOM_ID_DUPLICATE` | You provided a random ID that was already used |
| 400 | `START_PARAM_EMPTY` | The start parameter is empty |
| 400 | `START_PARAM_INVALID` | Start parameter invalid |
| 400 | `START_PARAM_TOO_LONG` | Start parameter is too long |

## Related

[`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md) , [`messages.sendInlineBotResult`](../../method/messages.sendInlineBotResult/README.md)

## Layer history

* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
