[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getBotCallbackAnswer

# messages.getBotCallbackAnswer

Press an inline callback button and get a callback answer from the bot

```tl
messages.getBotCallbackAnswer#9342ca07 flags:# game:flags.1?true peer:InputPeer msg_id:int data:flags.0?bytes password:flags.2?InputCheckPasswordSRP = messages.BotCallbackAnswer;
```

* ID : `#9342ca07`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getBotCallbackAnswer/](https://tl.liveproto.dev/method/messages.getBotCallbackAnswer/)
* Telegram docs : [core.telegram.org/method/messages.getBotCallbackAnswer](https://core.telegram.org/method/messages.getBotCallbackAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `game` | `true` | Flag `flags.1` | Whether this is a "play game" button |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Where was the inline keyboard sent |
| `msg_id` | `int` | Required | ID of the Message with the inline keyboard |
| `data` | `bytes` | Optional `flags.0` | Callback data |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Optional `flags.2` | For buttons requiring you to verify your identity with your 2FA password, the SRP payload generated using SRP |

## Result

[`messages.BotCallbackAnswer`](../../type/messages.BotCallbackAnswer/README.md)

Constructors that can be returned : [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_RESPONSE_TIMEOUT` | A timeout occurred while fetching data from the bot |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `DATA_INVALID` | Encrypted data invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PASSWORD_MISSING` | You must enable 2FA before executing this operation |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| -503 | `Timeout` | Timeout while fetching data |

## Related

[`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md) , [`messages.setBotWidgetQueryAnswer`](../../method/messages.setBotWidgetQueryAnswer/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Changed
* [Layer 57](../../layer/57/README.md) : Changed
* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
