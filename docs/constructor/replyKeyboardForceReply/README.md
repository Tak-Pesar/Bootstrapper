[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / replyKeyboardForceReply

# replyKeyboardForceReply

Force the user to send a reply

```tl
replyKeyboardForceReply#86b40b08 flags:# single_use:flags.1?true selective:flags.2?true placeholder:flags.3?string = ReplyMarkup;
```

* ID : `#86b40b08`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/replyKeyboardForceReply/](https://tl.liveproto.dev/constructor/replyKeyboardForceReply/)
* Telegram docs : [core.telegram.org/constructor/replyKeyboardForceReply](https://core.telegram.org/constructor/replyKeyboardForceReply)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `single_use` | `true` | Flag `flags.1` | Requests clients to hide the keyboard as soon as it's been used. The keyboard will still be available, but clients will automatically display the usual letter-keyboard in the chat – the user can press a special button in the input field to see the custom keyboard again |
| `selective` | `true` | Flag `flags.2` | Use this parameter if you want to show the keyboard to specific users only. Targets: 1) users that are @mentioned in the text of the Message object; 2) if the bot's message is a reply (has reply\_to\_message\_id), sender of the original message. Example: A user requests to change the bot's language, bot replies to the request with a keyboard to select the new language. Other users in the group don't see the keyboard |
| `placeholder` | `string` | Optional `flags.3` | The placeholder to be shown in the input field when the keyboard is active; 1-64 characters |

## Type

[`ReplyMarkup`](../../type/ReplyMarkup/README.md)

Other constructors of this type : [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md)

## Related

[`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`quickReply`](../../constructor/quickReply/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`replyInlineMarkup`](../../constructor/replyInlineMarkup/README.md) , [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputQuickReplyShortcut`](../../constructor/inputQuickReplyShortcut/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md)

## Layer history

* [Layer 130](../../layer/130/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
