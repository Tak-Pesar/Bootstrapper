[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / replyKeyboardMarkup

# replyKeyboardMarkup

Represents a reply keyboard

```tl
replyKeyboardMarkup#85dd99d1 flags:# resize:flags.0?true single_use:flags.1?true selective:flags.2?true persistent:flags.4?true force_reply:flags.5?true rows:Vector<KeyboardButtonRow> placeholder:flags.3?string = ReplyMarkup;
```

* ID : `#85dd99d1`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/replyKeyboardMarkup/](https://tl.liveproto.dev/constructor/replyKeyboardMarkup/)
* Telegram docs : [core.telegram.org/constructor/replyKeyboardMarkup](https://core.telegram.org/constructor/replyKeyboardMarkup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `resize` | `true` | Flag `flags.0` | Requests clients to resize the keyboard vertically for optimal fit (e.g., make the keyboard smaller if there are just two rows of buttons). If not set, the custom keyboard is always of the same height as the app's standard keyboard |
| `single_use` | `true` | Flag `flags.1` | Requests clients to hide the keyboard as soon as it's been used. The keyboard will still be available, but clients will automatically display the usual letter-keyboard in the chat – the user can press a special button in the input field to see the custom keyboard again |
| `selective` | `true` | Flag `flags.2` | Use this parameter if you want to show the keyboard to specific users only. Targets: 1) users that are @mentioned in the text of the Message object; 2) if the bot's message is a reply (has reply\_to\_message\_id), sender of the original message.Example: A user requests to change the bot's language, bot replies to the request with a keyboard to select the new language. Other users in the group don't see the keyboard |
| `persistent` | `true` | Flag `flags.4` | Requests clients to always show the keyboard when the regular keyboard is hidden |
| `force_reply` | `true` | Flag `flags.5` |  |
| `rows` | `Vector<`[`KeyboardButtonRow`](../../type/KeyboardButtonRow/README.md)`>` | Required | Button row |
| `placeholder` | `string` | Optional `flags.3` | The placeholder to be shown in the input field when the keyboard is active; 1-64 characters |

## Type

[`ReplyMarkup`](../../type/ReplyMarkup/README.md)

Other constructors of this type : [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md)

## Related

[`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md) , [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`keyboardButton`](../../constructor/keyboardButton/README.md) , [`quickReply`](../../constructor/quickReply/README.md) , [`keyboardButtonRow`](../../constructor/keyboardButtonRow/README.md) , [`keyboardButtonStyle`](../../constructor/keyboardButtonStyle/README.md) , [`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 130](../../layer/130/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
