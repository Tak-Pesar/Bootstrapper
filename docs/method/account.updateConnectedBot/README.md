[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / updateConnectedBot

# account.updateConnectedBot

Connect a business bot to the current account, or to change the current connection settings

```tl
account.updateConnectedBot#66a08c7e flags:# deleted:flags.1?true rights:flags.0?BusinessBotRights bot:InputUser recipients:InputBusinessBotRecipients = Updates;
```

* ID : `#66a08c7e`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.updateConnectedBot/](https://tl.liveproto.dev/method/account.updateConnectedBot/)
* Telegram docs : [core.telegram.org/method/account.updateConnectedBot](https://core.telegram.org/method/account.updateConnectedBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `deleted` | `true` | Flag `flags.1` | Whether to fully disconnect the bot from the current account |
| `rights` | [`BusinessBotRights`](../../type/BusinessBotRights/README.md) | Optional `flags.0` | Business bot rights |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot to connect or disconnect |
| `recipients` | [`InputBusinessBotRecipients`](../../type/InputBusinessBotRecipients/README.md) | Required | Configuration for the business connection |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_BUSINESS_MISSING` | The specified bot is not a business bot (the user.bot\_business flag is not set) |
| 400 | `BUSINESS_RECIPIENTS_EMPTY` | You didn't set any flag in [inputBusinessBotRecipients](../../constructor/inputBusinessBotRecipients/README.md), thus the bot cannot work with any peer |

## Related

[`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.disablePeerConnectedBot`](../../method/account.disablePeerConnectedBot/README.md) , [`account.toggleConnectedBotPaused`](../../method/account.toggleConnectedBotPaused/README.md) , [`account.confirmBotConnection`](../../method/account.confirmBotConnection/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Added
