[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / replyKeyboardHide

# replyKeyboardHide

Hide sent reply keyboard

```tl
replyKeyboardHide#a03e5b85 flags:# selective:flags.2?true = ReplyMarkup;
```

* ID : `#a03e5b85`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/replyKeyboardHide/](https://tl.liveproto.dev/constructor/replyKeyboardHide/)
* Telegram docs : [core.telegram.org/constructor/replyKeyboardHide](https://core.telegram.org/constructor/replyKeyboardHide)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `selective` | `true` | Flag `flags.2` | Use this flag if you want to remove the keyboard for specific users only. Targets: 1) users that are @mentioned in the text of the Message object; 2) if the bot's message is a reply (has reply\_to\_message\_id), sender of the original message.Example: A user votes in a poll, bot returns confirmation message in reply to the vote and removes the keyboard for that user, while still showing the keyboard with poll options to users who haven't voted yet |

## Type

[`ReplyMarkup`](../../type/ReplyMarkup/README.md)

Other constructors of this type : [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md)

## Related

[`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`keyboardButton`](../../constructor/keyboardButton/README.md) , [`quickReply`](../../constructor/quickReply/README.md) , [`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md) , [`keyboardButtonStyle`](../../constructor/keyboardButtonStyle/README.md) , [`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md)

## Layer history

* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
