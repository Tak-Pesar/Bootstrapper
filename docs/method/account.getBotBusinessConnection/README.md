[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / getBotBusinessConnection

# account.getBotBusinessConnection

```tl
account.getBotBusinessConnection#76a86270 connection_id:string = Updates;
```

* ID : `#76a86270`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.getBotBusinessConnection/](https://tl.liveproto.dev/method/account.getBotBusinessConnection/)
* Telegram docs : [core.telegram.org/method/account.getBotBusinessConnection](https://core.telegram.org/method/account.getBotBusinessConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `connection_id` | `string` | Required | Business connection ID |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONNECTION_ID_INVALID` | The specified connection ID is invalid |

## Related

[`account.confirmBotConnection`](../../method/account.confirmBotConnection/README.md) , [`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.getBusinessChatLinks`](../../method/account.getBusinessChatLinks/README.md) , [`account.updateBusinessIntro`](../../method/account.updateBusinessIntro/README.md) , [`account.updateBusinessLocation`](../../method/account.updateBusinessLocation/README.md) , [`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`account.createBusinessChatLink`](../../method/account.createBusinessChatLink/README.md) , [`account.deleteBusinessChatLink`](../../method/account.deleteBusinessChatLink/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
