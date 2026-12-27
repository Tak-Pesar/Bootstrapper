[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessRecipients

# inputBusinessRecipients

Specifies the chats that can receive Telegram Business away and greeting messages

```tl
inputBusinessRecipients#6f8b32aa flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<InputUser> = InputBusinessRecipients;
```

* ID : `#6f8b32aa`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessRecipients/](https://tl.liveproto.dev/constructor/inputBusinessRecipients/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessRecipients](https://core.telegram.org/constructor/inputBusinessRecipients)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `existing_chats` | `true` | Flag `flags.0` | All existing private chats |
| `new_chats` | `true` | Flag `flags.1` | All new private chats |
| `contacts` | `true` | Flag `flags.2` | All private chats with contacts |
| `non_contacts` | `true` | Flag `flags.3` | All private chats with non-contacts |
| `exclude_selected` | `true` | Flag `flags.5` | If set, inverts the selection |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.4` | Only private chats with the specified users |

## Type

[`InputBusinessRecipients`](../../type/InputBusinessRecipients/README.md)

## Related

[`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`inputBusinessChatLink`](../../constructor/inputBusinessChatLink/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
