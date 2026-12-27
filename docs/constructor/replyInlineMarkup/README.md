[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / replyInlineMarkup

# replyInlineMarkup

Represents an inline keyboard

```tl
replyInlineMarkup#b2b15770 flags:# force_reply:flags.5?true rows:Vector<KeyboardInlineButtonRow> = ReplyMarkup;
```

* ID : `#b2b15770`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/replyInlineMarkup/](https://tl.liveproto.dev/constructor/replyInlineMarkup/)
* Telegram docs : [core.telegram.org/constructor/replyInlineMarkup](https://core.telegram.org/constructor/replyInlineMarkup)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `force_reply` | `true` | Flag `flags.5` |  |
| `rows` | `Vector<`[`KeyboardInlineButtonRow`](../../type/KeyboardInlineButtonRow/README.md)`>` | Required | Bot or inline keyboard rows |

## Type

[`ReplyMarkup`](../../type/ReplyMarkup/README.md)

Other constructors of this type : [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md)

## Related

[`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md) , [`quickReply`](../../constructor/quickReply/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`keyboardInlineButton`](../../constructor/keyboardInlineButton/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`replyKeyboardHide`](../../constructor/replyKeyboardHide/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Added
